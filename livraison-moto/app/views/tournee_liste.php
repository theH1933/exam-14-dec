<?php ob_start(); ?>
<h1>Liste des tournées</h1>
<a href="/tournees/add">Ajouter une tournée</a>
<table>
<tr><th>#</th><th>Début</th><th>Fin</th><th>Moto</th><th>Livreur</th><th>Dépôt → Zone</th><th>Recette</th><th>Carburant</th></tr>
<?php foreach ($tournees as $t): ?>
<tr>
  <td><?= $t['ID'] ?></td>
  <td><?= htmlspecialchars($t['DATE_HEURE_DEBUT']) ?></td>
  <td><?= htmlspecialchars($t['DATE_HEURE_FIN']) ?></td>
  <td><?= htmlspecialchars($t['IMMATRICULATION']) ?></td>
  <td><?= htmlspecialchars($t['PRENOM'] . ' ' . $t['NOM']) ?></td>
  <td><?= htmlspecialchars($t['LIEU'] . ' → ' . $t['ZONE']) ?></td>
  <td><?= number_format($t['RECETTE'], 0, ',', ' ') ?> Ar</td>
  <td><?= number_format($t['CARBURANT'], 0, ',', ' ') ?> Ar</td>
</tr>
<?php endforeach; ?>
</table>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
