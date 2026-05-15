<?php
/**
 * ============================================================
 * includes/footer.php
 * ------------------------------------------------------------
 * Ferme proprement le layout ouvert dans header.php.
 *
 * Avant l'inclusion, la page peut definir :
 *   $pageScripts : tableau de chemins JS additionnels a charger
 *                  (ex: ['assets/js/overview.js'])
 * ============================================================
 */

$pageScripts = $pageScripts ?? [];
?>

        </div><!-- /.page-content -->
    </div><!-- /.main-content -->
</div><!-- /.app-layout -->

<!-- Utilitaires JS communs (formatage, fetch, escape) -->
<script src="<?= APP_URL ?>/assets/js/common.js"></script>

<!-- Scripts specifiques a la page -->
<?php foreach ($pageScripts as $script): ?>
<script src="<?= APP_URL ?>/<?= htmlspecialchars($script) ?>"></script>
<?php endforeach; ?>

</body>
</html>
