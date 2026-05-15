<?php
/**
 * ============================================================
 * backend/update_password.php
 * ------------------------------------------------------------
 * Permet a l'utilisateur connecte de changer son mot de passe.
 * Verifications :
 *   - Session active
 *   - CSRF
 *   - Ancien mot de passe correct
 *   - Nouveau mot de passe valide et identique a la confirmation
 * ============================================================
 */

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/config.php';

// 1. Authentification
if (!is_logged_in()) {
    header('Location: ' . APP_URL . '/auth/login.php');
    exit;
}

// 2. Methode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . APP_URL . '/pages/profile.php');
    exit;
}

// 3. CSRF
verify_csrf_or_die($_POST['csrf_token'] ?? '');

// 4. Recuperation
$currentPassword = $_POST['current_password'] ?? '';
$newPassword     = $_POST['new_password']     ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

function redirect_with_error(string $msg): void {
    header('Location: ' . APP_URL . '/pages/profile.php?error=' . urlencode($msg));
    exit;
}

// 5. Validation
if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
    redirect_with_error('Tous les champs sont obligatoires.');
}

if (mb_strlen($newPassword) < PASSWORD_MIN_LENGTH) {
    redirect_with_error('Le nouveau mot de passe doit faire au moins ' . PASSWORD_MIN_LENGTH . ' caracteres.');
}

if ($newPassword !== $confirmPassword) {
    redirect_with_error('Les mots de passe ne correspondent pas.');
}

if ($newPassword === $currentPassword) {
    redirect_with_error('Le nouveau mot de passe doit etre different de l\'ancien.');
}

// 6. Connexion BDD
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
if ($conn->connect_error) {
    redirect_with_error('Erreur de connexion a la base de donnees.');
}
$conn->set_charset('utf8mb4');

// 7. Recuperer le hash actuel
$stmt = $conn->prepare('SELECT password_hash FROM users WHERE id_user = ?');
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    $conn->close();
    redirect_with_error('Utilisateur introuvable.');
}

// 8. Verifier l'ancien mot de passe
if (!password_verify($currentPassword, $user['password_hash'])) {
    $conn->close();
    // Petit delai pour limiter le brute force
    usleep(random_int(200000, 500000));
    redirect_with_error('Le mot de passe actuel est incorrect.');
}

// 9. Hash + mise a jour
$newHash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 10]);

$stmt = $conn->prepare('UPDATE users SET password_hash = ?, updated_at = NOW() WHERE id_user = ?');
$stmt->bind_param('si', $newHash, $_SESSION['user_id']);
$ok = $stmt->execute();
$stmt->close();
$conn->close();

if (!$ok) {
    redirect_with_error('Erreur lors de la mise a jour.');
}

// 10. Succes
header('Location: ' . APP_URL . '/pages/profile.php?success=password');
exit;
