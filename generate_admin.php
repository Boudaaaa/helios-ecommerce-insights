<?php
/**
 * generate_admin.php - Script a executer UNE SEULE FOIS pour creer
 * (ou reinitialiser) le compte admin. A SUPPRIMER apres usage.
 */
require_once __DIR__ . '/includes/config.php';

$admin_username = 'admin';
$admin_email    = 'admin@helios-it.com';
$admin_password = 'Admin@2026';
$admin_fullname = 'Administrateur Helios';

$password_hash = password_hash($admin_password, PASSWORD_BCRYPT, ['cost' => 10]);

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
if ($conn->connect_error) die('Erreur de connexion : ' . $conn->connect_error);
$conn->set_charset('utf8mb4');

$stmt = $conn->prepare('SELECT id_user FROM users WHERE username = ?');
$stmt->bind_param('s', $admin_username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->close();
    $stmt = $conn->prepare('UPDATE users SET password_hash = ?, email = ?, full_name = ?, role = "admin", is_active = 1 WHERE username = ?');
    $stmt->bind_param('ssss', $password_hash, $admin_email, $admin_fullname, $admin_username);
    $stmt->execute();
    $msg = "Mot de passe admin mis a jour.";
} else {
    $stmt->close();
    $stmt = $conn->prepare('INSERT INTO users (username, email, password_hash, full_name, role, is_active) VALUES (?, ?, ?, ?, "admin", 1)');
    $stmt->bind_param('ssss', $admin_username, $admin_email, $password_hash, $admin_fullname);
    $stmt->execute();
    $msg = "Compte admin cree.";
}
$stmt->close();
$conn->close();
?>
<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Admin</title>
<style>body{font-family:sans-serif;background:#f5f6fa;padding:40px}.box{max-width:600px;margin:auto;background:white;padding:30px;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,0.08)}h1{color:#f58220}.ok{background:#d4edda;color:#155724;padding:15px;border-radius:8px}.warn{background:#fff3cd;color:#856404;padding:15px;border-radius:8px;margin-top:15px}.info{background:#f8f9fa;padding:15px;border-radius:8px;margin-top:15px;font-family:monospace}code{background:#eee;padding:2px 6px;border-radius:4px}</style>
</head><body><div class="box"><h1>Helios - Admin</h1>
<div class="ok"><?= htmlspecialchars($msg) ?></div>
<div class="info">Username : <code><?= htmlspecialchars($admin_username) ?></code><br>Password : <code><?= htmlspecialchars($admin_password) ?></code></div>
<div class="warn"><strong>IMPORTANT</strong> : SUPPRIME ce fichier apres usage !</div>
<p><a href="auth/login.php" style="color:#f58220;font-weight:bold;">Se connecter</a></p>
</div></body></html>
