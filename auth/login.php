<?php
/**
 * ============================================================
 * auth/login.php - Page de connexion
 * ============================================================
 */

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/csrf.php';

// Si deja connecte, rediriger
if (is_logged_in()) {
    header('Location: ' . APP_URL . '/dashboard.php');
    exit;
}

// Messages flash
$error   = $_GET['error']   ?? '';
$timeout = isset($_GET['timeout']);
$logout  = isset($_GET['logout']);
$redirect = $_GET['redirect'] ?? APP_URL . '/dashboard.php';

$errorMessages = [
    'invalid'   => 'Identifiant ou mot de passe incorrect.',
    'locked'    => 'Compte bloque temporairement suite a trop de tentatives. Reessayez plus tard.',
    'inactive'  => 'Ce compte est desactive. Contactez l\'administrateur.',
    'csrf'      => 'Erreur de securite. Veuillez recharger la page.',
    'empty'     => 'Tous les champs sont obligatoires.',
];
$errorMsg = $errorMessages[$error] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - <?= APP_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f4c414 0%, #f58220 50%, #e85d04 100%);
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Bulles decoratives en arriere-plan */
        body::before, body::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            animation: float 8s ease-in-out infinite;
        }
        body::before { width: 400px; height: 400px; top: -100px; left: -100px; }
        body::after  { width: 300px; height: 300px; bottom: -80px; right: -80px; animation-delay: 4s; }

        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50%      { transform: translateY(-30px) scale(1.05); }
        }

        .login-container {
            background: white;
            border-radius: 24px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.25);
            width: 100%;
            max-width: 440px;
            padding: 45px 40px;
            position: relative;
            z-index: 10;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #f4c414, #f58220);
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin-bottom: 15px;
            box-shadow: 0 8px 25px rgba(245, 130, 32, 0.4);
        }

        h1 {
            font-size: 26px;
            font-weight: 800;
            color: #1f2937;
            margin-bottom: 6px;
        }

        .subtitle {
            color: #6b7280;
            font-size: 14px;
            font-weight: 400;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            opacity: 0.6;
        }

        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 14px 14px 14px 46px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s;
            background: #f9fafb;
        }

        input[type="text"]:focus, input[type="password"]:focus {
            outline: none;
            border-color: #f58220;
            background: white;
            box-shadow: 0 0 0 4px rgba(245, 130, 32, 0.1);
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #f4c414, #f58220);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.2s;
            box-shadow: 0 8px 20px rgba(245, 130, 32, 0.3);
            margin-top: 10px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(245, 130, 32, 0.4);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #dc2626;
        }

        .alert-info {
            background: #dbeafe;
            color: #1e40af;
            border-left: 4px solid #2563eb;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #059669;
        }

        .footer-text {
            text-align: center;
            margin-top: 25px;
            font-size: 13px;
            color: #9ca3af;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: -5px 0 15px 0;
            font-size: 13px;
        }

        .checkbox-group label {
            text-transform: none;
            letter-spacing: 0;
            font-weight: 400;
            color: #6b7280;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <div class="logo-icon">📊</div>
            <h1>Helios Insights</h1>
            <div class="subtitle">Plateforme d'analyse e-commerce</div>
        </div>

        <?php if ($logout): ?>
            <div class="alert alert-success">✓ Vous avez ete deconnecte avec succes.</div>
        <?php endif; ?>

        <?php if ($timeout): ?>
            <div class="alert alert-info">⏱ Session expiree par inactivite. Veuillez vous reconnecter.</div>
        <?php endif; ?>

        <?php if ($errorMsg): ?>
            <div class="alert alert-error">⚠ <?= htmlspecialchars($errorMsg) ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= APP_URL ?>/auth/process_login.php" autocomplete="off">
            <?= csrf_field() ?>
            <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">

            <div class="form-group">
                <label for="username">Identifiant</label>
                <div class="input-wrapper">
                    <span class="input-icon">👤</span>
                    <input type="text" id="username" name="username" required autofocus
                           placeholder="Votre nom d'utilisateur" maxlength="50">
                </div>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <div class="input-wrapper">
                    <span class="input-icon">🔒</span>
                    <input type="password" id="password" name="password" required
                           placeholder="••••••••" maxlength="100">
                </div>
            </div>

            <button type="submit" class="btn-login">Se connecter</button>
        </form>

        <div class="footer-text">
            <?= APP_NAME ?> &copy; <?= date('Y') ?> · v<?= APP_VERSION ?>
        </div>
    </div>
</body>
</html>
