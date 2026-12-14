<?php
// Remet la valeur saisie si le formulaire est réaffiché après une erreur
$v = fn($k) => htmlspecialchars((string) ($old[$k] ?? ''));
$sel = fn($k, $id) => (string) ($old[$k] ?? '') === (string) $id ? 'selected' : '';
ob_start(); ?>
<h1>Saisie d'une tournée</h1>
<?php if (!empty($error)): ?><p style="color:#b00"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post" action="/tournees/add">
  <p><label>Moto<br><select name="id_moto" required>
    <?php foreach ($motos as $m): ?>
      <option value="<?= $m['ID'] ?>" <?= $sel('id_moto', $m['ID']) ?>><?= htmlspecialchars($m['IMMATRICULATION'] . ' (' . $m['MARQUE'] . ')') ?></option>
    <?php endforeach; ?>
  </select></label></p>
  <p><label>Livreur<br><select name="id_livreur" required>
    <?php foreach ($livreurs as $l): ?>
      <option value="<?= $l['ID'] ?>" <?= $sel('id_livreur', $l['ID']) ?>><?= htmlspecialchars($l['PRENOM'] . ' ' . $l['NOM']) ?></option>
    <?php endforeach; ?>
  </select></label></p>
  <p><label>Dépôt de départ<br><select name="id_depot" required>
    <?php foreach ($depots as $d): ?>
      <option value="<?= $d['ID'] ?>" <?= $sel('id_depot', $d['ID']) ?>><?= htmlspecialchars($d['LIEU']) ?></option>
    <?php endforeach; ?>
  </select></label></p>
  <p><label>Zone de livraison<br><select name="id_zone" required>
    <?php foreach ($zones as $z): ?>
      <option value="<?= $z['ID'] ?>" <?= $sel('id_zone', $z['ID']) ?>><?= htmlspecialchars($z['NOM']) ?></option>
    <?php endforeach; ?>
  </select></label></p>
  <p><label>Date et heure de début<br><input type="datetime-local" name="debut" value="<?= $v('debut') ?>" required></label></p>
  <p><label>Date et heure de fin<br><input type="datetime-local" name="fin" value="<?= $v('fin') ?>" required></label></p>
  <p><label>Recette (Ar)<br><input type="number" name="recette" min="0" step="0.01" value="<?= $v('recette') ?>" required></label></p>
  <p><label>Carburant (Ar)<br><input type="number" name="carburant" min="0" step="0.01" value="<?= $v('carburant') ?>" required></label></p>
  <button>Enregistrer</button>
</form>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
