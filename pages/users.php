<?php
/**
 * ============================================================
 * pages/users.php - Gestion des utilisateurs (admin only)
 * ------------------------------------------------------------
 * Liste de tous les utilisateurs + actions :
 *   - Activer / Desactiver
 *   - Changer le role
 *   - Reinitialiser le mot de passe
 *   - Supprimer (avec confirmation)
 *   - Voir les logs de connexion globaux
 * ============================================================
 */

require_once __DIR__ . '/../auth/auth_guard.php';
require_role('admin');

$pageTitle    = 'Gestion des Utilisateurs';
$pageSubtitle = 'Administration des comptes et audit de securite';
$activePage   = 'users';
$pageScripts  = ['assets/js/users.js'];

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
$conn->set_charset('utf8mb4');

// Liste de tous les utilisateurs
$result = $conn->query('SELECT id_user, username, email, full_name, role, is_active, failed_attempts, locked_until, last_login, created_at FROM users ORDER BY created_at DESC');
$users = $result->fetch_all(MYSQLI_ASSOC);

// Statistiques globales
$statsRes = $conn->query("
    SELECT
        COUNT(*) AS total,
        SUM(role = 'admin') AS admins,
        SUM(role = 'manager') AS managers,
        SUM(role = 'viewer') AS viewers,
        SUM(is_active = 1) AS actives,
        SUM(is_active = 0) AS inactives,
        SUM(locked_until IS NOT NULL AND locked_until > NOW()) AS locked
    FROM users
");
$globalStats = $statsRes->fetch_assoc();

// Logs recents (50 derniers)
$logsRes = $conn->query('SELECT username, ip_address, user_agent, success, attempt_at FROM login_logs ORDER BY attempt_at DESC LIMIT 50');
$recentLogs = $logsRes->fetch_all(MYSQLI_ASSOC);

$conn->close();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/csrf.php';

$success = $_GET['success'] ?? '';
$error   = $_GET['error']   ?? '';
?>

<div class="container">

    <?php if ($success): ?>
        <div class="profile-alert profile-alert-ok">
            ✓ <?= htmlspecialchars(urldecode($success)) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="profile-alert profile-alert-error">
            ⚠ <?= htmlspecialchars(urldecode($error)) ?>
        </div>
    <?php endif; ?>

    <!-- Bandeau de stats -->
    <div class="users-stats">
        <div class="users-stat-card users-stat-total">
            <div class="users-stat-icon">👥</div>
            <div class="users-stat-value"><?= (int)$globalStats['total'] ?></div>
            <div class="users-stat-label">Utilisateurs</div>
        </div>
        <div class="users-stat-card users-stat-admin">
            <div class="users-stat-icon">👑</div>
            <div class="users-stat-value"><?= (int)$globalStats['admins'] ?></div>
            <div class="users-stat-label">Admins</div>
        </div>
        <div class="users-stat-card users-stat-manager">
            <div class="users-stat-icon">💼</div>
            <div class="users-stat-value"><?= (int)$globalStats['managers'] ?></div>
            <div class="users-stat-label">Managers</div>
        </div>
        <div class="users-stat-card users-stat-viewer">
            <div class="users-stat-icon">👀</div>
            <div class="users-stat-value"><?= (int)$globalStats['viewers'] ?></div>
            <div class="users-stat-label">Viewers</div>
        </div>
        <div class="users-stat-card users-stat-active">
            <div class="users-stat-icon">✓</div>
            <div class="users-stat-value"><?= (int)$globalStats['actives'] ?></div>
            <div class="users-stat-label">Actifs</div>
        </div>
        <div class="users-stat-card users-stat-locked">
            <div class="users-stat-icon">🔒</div>
            <div class="users-stat-value"><?= (int)$globalStats['locked'] ?></div>
            <div class="users-stat-label">Bloques</div>
        </div>
    </div>

    <!-- Toolbar -->
    <div class="users-toolbar">
        <div class="users-search">
            <input type="text" id="usersSearch" placeholder="🔍 Rechercher (nom, email, role)..." autocomplete="off">
        </div>
        <a href="<?= APP_URL ?>/auth/register.php" class="profile-btn profile-btn-primary">
            + Nouvel utilisateur
        </a>
    </div>

    <!-- Tableau des utilisateurs -->
    <div class="profile-card">
        <div class="profile-section-title">
            📋 Liste des utilisateurs
        </div>
        <div class="users-table-wrapper">
            <table class="users-table" id="usersTable">
                <thead>
                    <tr>
                        <th>Utilisateur</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Statut</th>
                        <th>Cree le</th>
                        <th>Derniere connexion</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <?php $isMe = ((int)$u['id_user'] === (int)$_SESSION['user_id']); ?>
                        <tr data-search="<?= htmlspecialchars(strtolower($u['username'] . ' ' . $u['email'] . ' ' . $u['full_name'] . ' ' . $u['role'])) ?>">
                            <td>
                                <div class="user-cell">
                                    <div class="user-cell-avatar">
                                        <?= htmlspecialchars(strtoupper(substr($u['full_name'] ?: $u['username'], 0, 1))) ?>
                                    </div>
                                    <div>
                                        <div class="user-cell-name"><?= htmlspecialchars($u['full_name']) ?></div>
                                        <div class="user-cell-username">@<?= htmlspecialchars($u['username']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td><span class="profile-badge profile-badge-<?= htmlspecialchars($u['role']) ?>"><?= htmlspecialchars(strtoupper($u['role'])) ?></span></td>
                            <td>
                                <?php if ($u['is_active']): ?>
                                    <?php if (!empty($u['locked_until']) && strtotime($u['locked_until']) > time()): ?>
                                        <span class="profile-badge profile-badge-locked">🔒 Bloque</span>
                                    <?php else: ?>
                                        <span class="profile-badge profile-badge-active">● Actif</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="profile-badge profile-badge-inactive">● Inactif</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars(date('d/m/Y', strtotime($u['created_at']))) ?></td>
                            <td><?= $u['last_login'] ? htmlspecialchars(date('d/m/Y H:i', strtotime($u['last_login']))) : '<span style="color:#9ca3af;">Jamais</span>' ?></td>
                            <td>
                                <?php if ($isMe): ?>
                                    <span class="users-self-marker">(vous)</span>
                                <?php else: ?>
                                    <div class="users-actions">
                                        <!-- Activer/Desactiver -->
                                        <form method="POST" action="<?= APP_URL ?>/backend/manage_users.php" class="users-action-form">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="toggle_active">
                                            <input type="hidden" name="user_id" value="<?= (int)$u['id_user'] ?>">
                                            <button type="submit" class="users-btn users-btn-<?= $u['is_active'] ? 'warning' : 'success' ?>" title="<?= $u['is_active'] ? 'Desactiver' : 'Activer' ?>">
                                                <?= $u['is_active'] ? '🚫' : '✓' ?>
                                            </button>
                                        </form>

                                        <!-- Changer role -->
                                        <form method="POST" action="<?= APP_URL ?>/backend/manage_users.php" class="users-action-form">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="change_role">
                                            <input type="hidden" name="user_id" value="<?= (int)$u['id_user'] ?>">
                                            <select name="new_role" onchange="this.form.submit()" class="users-role-select" title="Changer le role">
                                                <option value="">↻ Role</option>
                                                <option value="viewer"  <?= $u['role'] === 'viewer'  ? 'disabled' : '' ?>>Viewer</option>
                                                <option value="manager" <?= $u['role'] === 'manager' ? 'disabled' : '' ?>>Manager</option>
                                                <option value="admin"   <?= $u['role'] === 'admin'   ? 'disabled' : '' ?>>Admin</option>
                                            </select>
                                        </form>

                                        <!-- Reset mot de passe -->
                                        <form method="POST" action="<?= APP_URL ?>/backend/manage_users.php" class="users-action-form" onsubmit="return confirm('Reinitialiser le mot de passe de cet utilisateur ?');">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="reset_password">
                                            <input type="hidden" name="user_id" value="<?= (int)$u['id_user'] ?>">
                                            <button type="submit" class="users-btn users-btn-info" title="Reinitialiser le mot de passe">🔑</button>
                                        </form>

                                        <!-- Debloquer -->
                                        <?php if (!empty($u['locked_until']) && strtotime($u['locked_until']) > time()): ?>
                                            <form method="POST" action="<?= APP_URL ?>/backend/manage_users.php" class="users-action-form">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="action" value="unlock">
                                                <input type="hidden" name="user_id" value="<?= (int)$u['id_user'] ?>">
                                                <button type="submit" class="users-btn users-btn-warning" title="Debloquer le compte">🔓</button>
                                            </form>
                                        <?php endif; ?>

                                        <!-- Supprimer -->
                                        <form method="POST" action="<?= APP_URL ?>/backend/manage_users.php" class="users-action-form" onsubmit="return confirm('SUPPRIMER cet utilisateur ? Cette action est irreversible.');">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="user_id" value="<?= (int)$u['id_user'] ?>">
                                            <button type="submit" class="users-btn users-btn-danger" title="Supprimer">🗑️</button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="small-note" style="padding: 12px;">Total : <?= count($users) ?> utilisateur(s). Note : votre propre compte ne peut etre modifie qu'en passant par "Mon Profil".</div>
    </div>

    <!-- Logs de connexion -->
    <div class="profile-card" style="margin-top: 24px;">
        <div class="profile-section-title">
            📜 Logs de connexion recents (50 derniers)
        </div>
        <div class="users-table-wrapper">
            <table class="profile-logs-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Utilisateur</th>
                        <th>IP</th>
                        <th>Navigateur</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentLogs)): ?>
                        <tr><td colspan="5" style="text-align:center;padding:20px;color:#9ca3af;">Aucun log.</td></tr>
                    <?php else: ?>
                        <?php foreach ($recentLogs as $log): ?>
                            <tr>
                                <td><?= htmlspecialchars(date('d/m/Y H:i:s', strtotime($log['attempt_at']))) ?></td>
                                <td><strong><?= htmlspecialchars($log['username']) ?></strong></td>
                                <td><code><?= htmlspecialchars($log['ip_address']) ?></code></td>
                                <td>
                                    <?php
                                    $ua = $log['user_agent'] ?? '';
                                    if (stripos($ua, 'Chrome') !== false)      echo 'Chrome';
                                    elseif (stripos($ua, 'Firefox') !== false) echo 'Firefox';
                                    elseif (stripos($ua, 'Safari') !== false)  echo 'Safari';
                                    elseif (stripos($ua, 'Edge') !== false)    echo 'Edge';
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

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
