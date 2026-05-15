<?php
/**
 * ============================================================
 * pages/profile.php - Profil de l'utilisateur connecte
 * ------------------------------------------------------------
 * Permet a l'utilisateur de :
 *   - Voir ses informations
 *   - Changer son mot de passe
 *   - Consulter ses dernieres connexions
 * ============================================================
 */

require_once __DIR__ . '/../auth/auth_guard.php';

$pageTitle    = 'Mon Profil';
$pageSubtitle = 'Gerez vos informations personnelles et votre securite';
$activePage   = 'profile';
$pageScripts  = ['assets/js/profile.js'];

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
$conn->set_charset('utf8mb4');

// Recuperer les details de l'utilisateur
$stmt = $conn->prepare('SELECT id_user, username, email, full_name, role, is_active, created_at, last_login FROM users WHERE id_user = ?');
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$userData = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Statistiques de connexion
$stmt = $conn->prepare('SELECT COUNT(*) AS total, SUM(success = 1) AS success_count, SUM(success = 0) AS fail_count FROM login_logs WHERE id_user = ?');
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$loginStats = $stmt->get_result()->fetch_assoc();
$stmt->close();

// 10 dernieres connexions
$stmt = $conn->prepare('SELECT ip_address, user_agent, success, attempt_at FROM login_logs WHERE id_user = ? ORDER BY attempt_at DESC LIMIT 10');
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$recentLogins = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$conn->close();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/csrf.php';

$success = $_GET['success'] ?? '';
$error   = $_GET['error']   ?? '';
?>

<div class="container">

    <?php if ($success === 'password'): ?>
        <div class="profile-alert profile-alert-ok">
            ✓ Votre mot de passe a ete change avec succes.
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="profile-alert profile-alert-error">
            ⚠ <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="profile-grid">

        <!-- Carte informations utilisateur -->
        <div class="profile-card profile-card-main">
            <div class="profile-card-header">
                <div class="profile-avatar-large">
                    <?= htmlspecialchars(strtoupper(substr($userData['full_name'] ?: $userData['username'], 0, 1))) ?>
                </div>
                <div>
                    <div class="profile-name"><?= htmlspecialchars($userData['full_name']) ?></div>
                    <div class="profile-username">@<?= htmlspecialchars($userData['username']) ?></div>
                    <div class="profile-badges">
                        <span class="profile-badge profile-badge-<?= htmlspecialchars($userData['role']) ?>">
                            <?= htmlspecialchars(strtoupper($userData['role'])) ?>
                        </span>
                        <?php if ($userData['is_active']): ?>
                            <span class="profile-badge profile-badge-active">● Actif</span>
                        <?php else: ?>
                            <span class="profile-badge profile-badge-inactive">● Inactif</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="profile-info-list">
                <div class="profile-info-row">
                    <span class="profile-info-label">📧 Email</span>
                    <span class="profile-info-value"><?= htmlspecialchars($userData['email']) ?></span>
                </div>
                <div class="profile-info-row">
                    <span class="profile-info-label">🆔 ID Utilisateur</span>
                    <span class="profile-info-value">#<?= htmlspecialchars($userData['id_user']) ?></span>
                </div>
                <div class="profile-info-row">
                    <span class="profile-info-label">📅 Compte cree le</span>
                    <span class="profile-info-value"><?= htmlspecialchars(date('d/m/Y a H:i', strtotime($userData['created_at']))) ?></span>
                </div>
                <div class="profile-info-row">
                    <span class="profile-info-label">🕐 Derniere connexion</span>
                    <span class="profile-info-value">
                        <?= $userData['last_login'] ? htmlspecialchars(date('d/m/Y a H:i', strtotime($userData['last_login']))) : 'Jamais' ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Carte stats -->
        <div class="profile-card profile-card-stats">
            <div class="profile-section-title">Statistiques</div>
            <div class="profile-stat-block">
                <div class="profile-stat-value"><?= (int)$loginStats['total'] ?></div>
                <div class="profile-stat-label">Total tentatives</div>
            </div>
            <div class="profile-stat-block stat-success">
                <div class="profile-stat-value"><?= (int)$loginStats['success_count'] ?></div>
                <div class="profile-stat-label">Connexions reussies</div>
            </div>
            <div class="profile-stat-block stat-error">
                <div class="profile-stat-value"><?= (int)$loginStats['fail_count'] ?></div>
                <div class="profile-stat-label">Echecs</div>
            </div>
        </div>

        <!-- Changement de mot de passe -->
        <div class="profile-card profile-card-password">
            <div class="profile-section-title">
                🔐 Changer mon mot de passe
            </div>
            <form method="POST" action="<?= APP_URL ?>/backend/update_password.php" autocomplete="off" id="passwordForm">
                <?= csrf_field() ?>

                <div class="profile-form-group">
                    <label>Mot de passe actuel</label>
                    <input type="password" name="current_password" required minlength="1">
                </div>

                <div class="profile-form-group">
                    <label>Nouveau mot de passe</label>
                    <input type="password" name="new_password" required minlength="<?= PASSWORD_MIN_LENGTH ?>" id="newPassword">
                    <div class="profile-hint">Minimum <?= PASSWORD_MIN_LENGTH ?> caracteres, idealement avec majuscules + chiffres + symboles.</div>
                </div>

                <div class="profile-form-group">
                    <label>Confirmation du nouveau mot de passe</label>
                    <input type="password" name="confirm_password" required minlength="<?= PASSWORD_MIN_LENGTH ?>" id="confirmPassword">
                    <div class="profile-hint" id="passwordMatch"></div>
                </div>

                <button type="submit" class="profile-btn profile-btn-primary">
                    Mettre a jour le mot de passe
                </button>
            </form>
        </div>

        <!-- Historique des connexions -->
        <div class="profile-card profile-card-history">
            <div class="profile-section-title">
                📜 Mes 10 dernieres connexions
            </div>
            <div class="profile-logs-wrapper">
                <table class="profile-logs-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>IP</th>
                            <th>Navigateur</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentLogins)): ?>
                            <tr><td colspan="4" style="text-align:center;padding:20px;color:#9ca3af;">Aucune connexion enregistree.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recentLogins as $log): ?>
                                <tr>
                                    <td><?= htmlspecialchars(date('d/m/Y H:i:s', strtotime($log['attempt_at']))) ?></td>
                                    <td><code><?= htmlspecialchars($log['ip_address']) ?></code></td>
                                    <td title="<?= htmlspecialchars($log['user_agent']) ?>">
                                        <?php
                                        $ua = $log['user_agent'] ?? '';
                                        if (stripos($ua, 'Chrome') !== false)       echo 'Chrome';
                                        elseif (stripos($ua, 'Firefox') !== false)  echo 'Firefox';
                                        elseif (stripos($ua, 'Safari') !== false)   echo 'Safari';
                                        elseif (stripos($ua, 'Edge') !== false)     echo 'Edge';
                                        else echo 'Autre';
                                        ?>
                                    </td>
                                    <td>
                                        <?php if ($log['success']): ?>
                                            <span class="profile-status-ok">✓ Reussie</span>
                                        <?php else: ?>
                                            <span class="profile-status-fail">✗ Echec</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
