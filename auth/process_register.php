<?php
/**
 * ============================================================
 * auth/process_register.php
 * ------------------------------------------------------------
 * Cree un nouvel utilisateur (admin only).
 * ============================================================
 */

require_once __DIR__ . '/auth_guard.php';
require_role('admin');
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . APP_URL . '/auth/register.php');
    exit;
}

verify_csrf_or_die($_POST['csrf_token'] ?? '');

// --- Validation des champs ---
$username  = trim($_POST['username']         ?? '');
$email     = trim($_POST['email']            ?? '');
$fullName  = trim($_POST['full_name']        ?? '');
$role      = $_POST['role']                  ?? 'viewer';
$password  = $_POST['password']              ?? '';
$confirm   = $_POST['password_confirm']      ?? '';

$errors = [];

if ($username === '' || !preg_match('/^[a-zA-Z0-9_.-]{3,50}$/', $username)) {
    $errors[] = "Nom d'utilisateur invalide (3-50 caracteres, alphanumeriques, . _ -).";
}
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Email invalide.';
}
if ($fullName === '' || mb_strlen($fullName) > 150) {
    $errors[] = 'Nom complet invalide.';
}
if (!in_array($role, ['admin', 'manager', 'viewer'], true)) {
    $errors[] = 'Role invalide.';
}
if (mb_strlen($password) < PASSWORD_MIN_LENGTH) {
    $errors[] = 'Mot de passe trop court (min ' . PASSWORD_MIN_LENGTH . ' caracteres).';
}
if ($password !== $confirm) {
    $errors[] = 'Les mots de passe ne correspondent pas.';
}

if ($errors) {
    header('Location: ' . APP_URL . '/auth/register.php?error=' . urlencode(implode(' ', $errors)));
    exit;
}

// --- Connexion BDD ---
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
if ($conn->connect_error) {
    die('Erreur de connexion');
}
$conn->set_charset('utf8mb4');

// --- Verifier l'unicite ---
$stmt = $conn->prepare('SELECT id_user FROM users WHERE username = ? OR email = ?');
$stmt->bind_param('ss', $username, $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->close();
    $conn->close();
    header('Location: ' . APP_URL . '/auth/register.php?error=' . urlencode("Nom d'utilisateur ou email deja utilise."));
    exit;
}
$stmt->close();

// --- Hash et insertion ---
$passwordHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);

$stmt = $conn->prepare(
    'INSERT INTO users (username, email, password_hash, full_name, role, is_active)
     VALUES (?, ?, ?, ?, ?, 1)'
);
$stmt->bind_param('sssss', $username, $email, $passwordHash, $fullName, $role);
$ok = $stmt->execute();
$stmt->close();
$conn->close();

if (!$ok) {
    header('Location: ' . APP_URL . '/auth/register.php?error=' . urlencode("Erreur lors de la creation."));
    exit;
}

header('Location: ' . APP_URL . '/auth/register.php?success=1');
exit;
