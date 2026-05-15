<?php
/**
 * ============================================================
 * auth/register.php
 * ------------------------------------------------------------
 * Creation d'un nouvel utilisateur.
 * Accessible UNIQUEMENT aux admins (auth_guard + require_role).
 * ============================================================
 */

require_once __DIR__ . '/auth_guard.php';
require_role('admin');
require_once __DIR__ . '/../includes/csrf.php';

$success = $_GET['success'] ?? '';
$error   = $_GET['error']   ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Creer un utilisateur - <?= APP_NAME ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #f4c414 0%, #f58220 100%);
            padding: 40px 20px;
        }
        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 520px;
            margin: auto;
            padding: 40px;
        }
        h1 { color: #1f2937; margin-bottom: 8px; font-size: 24px; }
        .subtitle { color: #6b7280; margin-bottom: 30px; font-size: 14px; }
        .form-group { margin-bottom: 18px; }
        label {
            display: block; font-size: 13px; font-weight: 600;
            color: #374151; margin-bottom: 6px; text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        input, select {
            width: 100%; padding: 12px; border: 2px solid #e5e7eb;
            border-radius: 10px; font-size: 14px; font-family: 'Inter', sans-serif;
            background: #f9fafb;
        }
        input:focus, select:focus {
            outline: none; border-color: #f58220; background: white;
        }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .btn {
            width: 100%; padding: 13px;
            background: linear-gradient(135deg, #f4c414, #f58220);
            color: white; border: none; border-radius: 10px;
            font-weight: 700; cursor: pointer; font-size: 14px;
            text-transform: uppercase; letter-spacing: 1px;
        }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(245,130,32,0.4); }
        .back-link {
            display: inline-block; margin-bottom: 20px;
            color: #f58220; text-decoration: none; font-weight: 600;
        }
        .alert { padding: 12px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; }
        .alert-ok { background: #d1fae5; color: #065f46; }
        .alert-err { background: #fee2e2; color: #991b1b; }
        .hint { font-size: 12px; color: #9ca3af; margin-top: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <a href="<?= APP_URL ?>/dashboard.php" class="back-link">← Retour au dashboard</a>
        <h1>Creer un utilisateur</h1>
        <div class="subtitle">Reserve aux administrateurs</div>

        <?php if ($success): ?>
            <div class="alert alert-ok">✓ Utilisateur cree avec succes.</div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-err">⚠ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= APP_URL ?>/auth/process_register.php" autocomplete="off">
            <?= csrf_field() ?>

            <div class="row">
                <div class="form-group">
                    <label>Nom d'utilisateur</label>
                    <input type="text" name="username" required maxlength="50" pattern="[a-zA-Z0-9_.-]+">
                    <div class="hint">Lettres, chiffres, . _ -</div>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required maxlength="150">
                </div>
            </div>

            <div class="form-group">
                <label>Nom complet</label>
                <input type="text" name="full_name" required maxlength="150">
            </div>

            <div class="form-group">
                <label>Role</label>
                <select name="role" required>
                    <option value="viewer">Viewer (lecture seule)</option>
                    <option value="manager" selected>Manager (gestion business)</option>
                    <option value="admin">Admin (acces total)</option>
                </select>
            </div>

            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" required minlength="<?= PASSWORD_MIN_LENGTH ?>" maxlength="100">
                <div class="hint">Minimum <?= PASSWORD_MIN_LENGTH ?> caracteres, idealement avec majuscules, chiffres et symboles.</div>
            </div>

            <div class="form-group">
                <label>Confirmation</label>
                <input type="password" name="password_confirm" required minlength="<?= PASSWORD_MIN_LENGTH ?>" maxlength="100">
            </div>

            <button type="submit" class="btn">Creer le compte</button>
        </form>
    </div>
</body>
</html>
