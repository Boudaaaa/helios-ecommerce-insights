<?php
/**
 * ============================================================
 * backend/manage_users.php
 * ------------------------------------------------------------
 * Actions admin sur les utilisateurs :
 *   - toggle_active   : activer/desactiver un compte
 *   - change_role     : changer le role
 *   - reset_password  : reinitialiser le mot de passe
 *   - unlock          : debloquer un compte verrouille
 *   - delete          : supprimer un utilisateur
 *
 * Securite :
 *   - Authentification + role admin requis
 *   - CSRF
 *   - Requetes preparees
 *   - Interdiction de se modifier soi-meme
 *   - Au moins un admin actif doit subsister
 * ============================================================
 */

require_once __DIR__ . '/../auth/auth_guard.php';
require_role('admin');
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/config.php';

// Methode POST uniquement
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . APP_URL . '/pages/users.php');
    exit;
}

// CSRF
verify_csrf_or_die($_POST['csrf_token'] ?? '');

// Recuperation des parametres
$action  = $_POST['action']  ?? '';
$userId  = (int)($_POST['user_id'] ?? 0);
$newRole = $_POST['new_role'] ?? '';

if ($userId <= 0) {
    redirect_users('error', "Identifiant d'utilisateur invalide.");
}

// Interdiction de se modifier soi-meme via cette interface
if ($userId === (int)$_SESSION['user_id']) {
    redirect_users('error', "Vous ne pouvez pas modifier votre propre compte ici. Utilisez 'Mon Profil'.");
}

// Connexion BDD
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
if ($conn->connect_error) {
    redirect_users('error', 'Erreur de connexion a la base de donnees.');
}
$conn->set_charset('utf8mb4');

// Verifier que l'utilisateur cible existe
$stmt = $conn->prepare('SELECT id_user, username, role, is_active FROM users WHERE id_user = ?');
$stmt->bind_param('i', $userId);
$stmt->execute();
$target = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$target) {
    $conn->close();
    redirect_users('error', 'Utilisateur introuvable.');
}

/**
 * Helper : verifier qu'apres une operation, il reste au moins un admin actif.
 * Empeche de se priver de tout admin (lockout total).
 */
function will_keep_admin(mysqli $conn, int $excludeId, ?string $newRole = null, ?bool $newActive = null): bool
{
    // Compter les admins actifs hors l'utilisateur cible
    $stmt = $conn->prepare("SELECT COUNT(*) AS c FROM users WHERE role = 'admin' AND is_active = 1 AND id_user != ?");
    $stmt->bind_param('i', $excludeId);
    $stmt->execute();
    $remaining = (int)$stmt->get_result()->fetch_assoc()['c'];
    $stmt->close();

    // Ajouter l'utilisateur cible s'il sera encore admin et actif apres l'operation
    $willBeAdmin  = ($newRole   === null) ? null : ($newRole   === 'admin');
    $willBeActive = ($newActive === null) ? null : $newActive;

    if (($willBeAdmin === true || $willBeAdmin === null) && ($willBeActive === true || $willBeActive === null)) {
        $remaining += 1;
    }

    return $remaining >= 1;
}

// === Dispatcher d'actions ===

switch ($action) {

    case 'toggle_active':
        $newStatus = $target['is_active'] ? 0 : 1;

        // Verification : si on desactive, il faut qu'il reste un admin actif
        if ($target['role'] === 'admin' && $newStatus === 0) {
            if (!will_keep_admin($conn, $userId, null, false)) {
                $conn->close();
                redirect_users('error', "Impossible : il doit rester au moins un administrateur actif.");
            }
        }

        $stmt = $conn->prepare('UPDATE users SET is_active = ?, updated_at = NOW() WHERE id_user = ?');
        $stmt->bind_param('ii', $newStatus, $userId);
        $stmt->execute();
        $stmt->close();
        $conn->close();

        $verb = $newStatus ? 'active' : 'desactive';
        redirect_users('success', "Le compte " . $target['username'] . " a ete $verb.");
        break;


    case 'change_role':
        if (!in_array($newRole, ['admin', 'manager', 'viewer'], true)) {
            $conn->close();
            redirect_users('error', 'Role invalide.');
        }

        if ($newRole === $target['role']) {
            $conn->close();
            redirect_users('error', "L'utilisateur a deja ce role.");
        }

        // Si on retire le role admin a un admin, verifier qu'il reste au moins un autre admin actif
        if ($target['role'] === 'admin' && $newRole !== 'admin') {
            if (!will_keep_admin($conn, $userId, $newRole, null)) {
                $conn->close();
                redirect_users('error', "Impossible : il doit rester au moins un administrateur actif.");
            }
        }

        $stmt = $conn->prepare('UPDATE users SET role = ?, updated_at = NOW() WHERE id_user = ?');
        $stmt->bind_param('si', $newRole, $userId);
        $stmt->execute();
        $stmt->close();
        $conn->close();

        redirect_users('success', "Le role de " . $target['username'] . " a ete change en $newRole.");
        break;


    case 'reset_password':
        // Generer un nouveau mot de passe aleatoire de 12 caracteres
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789@#!';
        $newPassword = '';
        for ($i = 0; $i < 12; $i++) {
            $newPassword .= $chars[random_int(0, strlen($chars) - 1)];
        }

        $hash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 10]);

        $stmt = $conn->prepare('UPDATE users SET password_hash = ?, failed_attempts = 0, locked_until = NULL, updated_at = NOW() WHERE id_user = ?');
        $stmt->bind_param('si', $hash, $userId);
        $stmt->execute();
        $stmt->close();
        $conn->close();

        // Le nouveau mot de passe est affiche dans le message flash (a transmettre a l'utilisateur)
        redirect_users('success', "Mot de passe reinitialise pour " . $target['username'] . ". Nouveau mot de passe (a transmettre) : " . $newPassword);
        break;


    case 'unlock':
        $stmt = $conn->prepare('UPDATE users SET failed_attempts = 0, locked_until = NULL, updated_at = NOW() WHERE id_user = ?');
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $stmt->close();
        $conn->close();

        redirect_users('success', "Le compte " . $target['username'] . " a ete debloque.");
        break;


    case 'delete':
        // Verifier qu'on ne supprime pas le dernier admin
        if ($target['role'] === 'admin') {
            if (!will_keep_admin($conn, $userId, null, false)) {
                $conn->close();
                redirect_users('error', "Impossible : il doit rester au moins un administrateur actif.");
            }
        }

        // Suppression (les logs sont conserves grace au FK ON DELETE SET NULL)
        $stmt = $conn->prepare('DELETE FROM users WHERE id_user = ?');
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $stmt->close();
        $conn->close();

        redirect_users('success', "L'utilisateur " . $target['username'] . " a ete supprime.");
        break;


    default:
        $conn->close();
        redirect_users('error', 'Action inconnue.');
}


/**
 * Redirection helper.
 */
function redirect_users(string $type, string $message): void
{
    header('Location: ' . APP_URL . '/pages/users.php?' . $type . '=' . urlencode($message));
    exit;
}
