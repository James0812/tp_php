<?php
require __DIR__ . '/config.php';
require __DIR__ . '/fonctions.php';

$resultat = appelerApi('GET', API_URL);
$notes = [];
$erreur = '';

if ($resultat['erreur'] !== null) {
    $erreur = 'API injoignable : ' . $resultat['erreur'];
} elseif ($resultat['code'] !== 200) {
    $erreur = $resultat['donnees']['message'] ?? 'Erreur HTTP ' . $resultat['code'];
} else {
    $notes = $resultat['donnees'] ?? [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des notes</title>
</head>
<body>
    <p>
  <a href="index.php">Toutes les notes</a> |
  <a href="ajouter-note.php">Ajouter une note</a> |
  <a href="rechercher.php">Rechercher</a> |
  <a href="modifier-note.php">Modifier une note</a>
    </p>

    <h1>Liste des notes</h1>

<?php if ($erreur !== ''): ?>
        <p><?= e($erreur) ?></p>
<?php elseif (empty($notes)): ?>
        <p>Aucune note.</p>
<?php else: ?>
        <table border="1">
      <tr>
    <th>ID</th>
    <th>N° étudiant</th>
    <th>Nom</th>
    <th>Matière</th>
     <th>Note</th>
       </tr>
    <?php foreach ($notes as $n): ?>
  <tr>
   <td><?= e((string) ($n['id'] ?? '')) ?></td>
   <td><?= e((string) ($n['etudiant_id'] ?? '')) ?></td>
   <td><?= e((string) ($n['etudiant_nom'] ?? '')) ?></td>
   <td><?= e((string) ($n['matiere'] ?? '')) ?></td>
   <td><?= e((string) ($n['note'] ?? '')) ?></td>
  </tr>

<?php endforeach; ?>
</table>
<?php endif; ?>
</body>
</html>
