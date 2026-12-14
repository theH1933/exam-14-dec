<?php ob_start(); ?>
<h1>Coopérative de livraison à moto</h1>
<p><?= htmlspecialchars($dbStatus) ?></p>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
