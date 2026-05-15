<?php
/**
 * ============================================================
 * auth/process_login.php
 * ------------------------------------------------------------
 * Traite la soumission du formulaire de connexion.
 *
 * Securite :
 *   - Verification CSRF
 *   - Requete preparee (anti SQL-injection)
 *   - Hash BCrypt (password_verify)
 *   - Limitation des tentatives (brute force)
 *   - Verrouillage temporaire du compte
 *   - Journalisation de toutes les tentatives
 *   - Regeneration d'ID de session apres connexion
 * ============================================================
 */

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/config.php';

// Methode autorisee : POST uniquement
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . APP_URL . '/auth/login.php');
    exit;
}

// --- 1. CSRF ---
verify_csrf_or_die($_POST['csrf_token'] ?? '');

// --- 2. Recuperation des champs ---
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$redirect = $_POST['redirect'] ?? (APP_URL . '/dashboard.php');

if ($username === '' || $password === '') {
    header('Location: ' . APP_URL . '/auth/login.php?error=empty');
    exit;
}

// --- 3. Contexte client (pour les logs) ---
$ip        = $_SERVER['REMOTE_ADDR']     ?? '0.0.0.0';
$userAgent = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);

// --- 4. Connexion BDD ---
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
if ($conn->connect_error) {
    die('Erreur de connexion');
}
$conn->set_charset('utf8mb4');

/**
 * Fonction utilitaire pour journaliser une tentative.
 */
function log_attempt(mysqli $conn, ?int $userId, string $username, string $ip, string $ua, bool $success): void {
    $stmt = $conn->prepare(
        'INSERT INTO login_logs (id_user, username, ip_address, user_agent, success)
         VALUES (?, ?, ?, ?, ?)'
    );
    $s = $success ? 1 : 0;
    $stmt->bind_param('isssi', $userId, $username, $ip, $ua, $s);
    $stmt->execute();
    $stmt->close();
}

// --- 5. Recherche de l'utilisateur ---
$stmt = $conn->prepare(
    'SELECT id_user, username, password_hash, full_name, role, is_active,
            failed_attempts, locked_until
     FROM users
     WHERE username = ? OR email = ?
     LIMIT 1'
);
$stmt->bind_param('ss', $username, $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// --- 6. Utilisateur introuvable ---
if (!$user) {
    log_attempt($conn, null, $username, $ip, $userAgent, false);
    $conn->close();
    // Petit delai aleatoire pour ralentir le brute force
    usleep(random_int(200000, 500000));
    header('Location: ' . APP_URL . '/auth/login.php?error=invalid');
    exit;
}

// --- 7. Compte desactive ---
if ((int)$user['is_active'] !== 1) {
    log_attempt($conn, (int)$user['id_user'], $username, $ip, $userAgent, false);
    $conn->close();
    header('Location: ' . APP_URL . '/auth/login.php?error=inactive');
    exit;
}

// --- 8. Compte verrouille ---
if (!empty($user['locked_until']) && strtotime($user['locked_until']) > time()) {
    log_attempt($conn, (int)$user['id_user'], $username, $ip, $userAgent, false);
    $conn->close();
    header('Location: ' . APP_URL . '/auth/login.php?error=locked');
    exit;
}

// --- 9. Verification du mot de passe ---
if (!password_verify($password, $user['password_hash'])) {

    $newAttempts = (int)$user['failed_attempts'] + 1;
    $lockUntil   = null;

    if ($newAttempts >= MAX_LOGIN_ATTEMPTS) {
        $lockUntil   = date('Y-m-d H:i:s', time() + LOCKOUT_DURATION);
        $newAttempts = 0; // remise a zero apres verrouillage
    }

    $stmt = $conn->prepare(
        'UPDATE users SET failed_attempts = ?, locked_until = ? WHERE id_user = ?'
    );
    $stmt->bind_param('isi', $newAttempts, $lockUntil, $user['id_user']);
    $stmt->execute();
    $stmt->close();

    log_attempt($conn, (int)$user['id_user'], $username, $ip, $userAgent, false);
    $conn->close();

    usleep(random_int(200000, 500000));
    header('Location: ' . APP_URL . '/auth/login.php?error=' . ($lockUntil ? 'locked' : 'invalid'));
    exit;
}

// --- 10. SUCCES : Reinitialiser les compteurs ---
$stmt = $conn->prepare(
    'UPDATE users SET failed_attempts = 0, locked_until = NULL, last_login = NOW() WHERE id_user = ?'
);
$stmt->bind_param('i', $user['id_user']);
$stmt->execute();
$stmt->close();

log_attempt($conn, (int)$user['id_user'], $username, $ip, $userAgent, true);
$conn->close();

// --- 11. Etablir la session ---
session_regenerate_id(true);   // Anti session-fixation

$_SESSION['user_id']       = (int)$user['id_user'];
$_SESSION['username']      = $user['username'];
$_SESSION['full_name']     = $user['full_name'];
$_SESSION['role']          = $user['role'];
$_SESSION['last_activity'] = time();
$_SESSION['created']       = time();

// Validation de l'URL de redirection (pour eviter les open redirects)
$parsedRedirect = parse_url($redirect);
if (!$parsedRedirect || !empty($parsedRedirect['host'])) {
    $redirect = APP_URL . '/dashboard.php';
}

header('Location: ' . $redirect);
exit;
