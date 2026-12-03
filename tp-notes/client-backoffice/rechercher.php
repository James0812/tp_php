<?php
require __DIR__ . '/config.php';
require __DIR__ . '/fonctions.php';

$id = trim($_GET['etudiant_id'] ?? '');
$notes = [];
$message = '';

if ($id !== '') {
    $url = API_URL . '?' . http_build_query(['etudiant_id' => $id]);
    $resultat = appelerApi('GET', $url);

    if ($resultat['erreur'] !== null) {
        $message = 'API inconnu : ' . $resultat['erreur'];
    } elseif ($resultat['code'] === 200) {
        $notes = is_array($resultat['donnees']) ? $resultat['donnees'] : [];
        if (empty($notes)) {
            $message = 'aucune note pour cet étudiant';
        }
    } elseif ($resultat['code'] === 400) {
        $message = $resultat['donnees']['message'] ?? 'Erreur HTTP 400';
    } else {
        $message = $resultat['donnees']['message'] ?? 'Erreur HTTP ' . $resultat['code'];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rechercher des note</title>
</head>
<body>
    <p>
  <a href="index.php">Toutes les notes</a> |
  <a href="ajouter-note.php">Ajouter une note</a> |
  <a href="rechercher.php">Rechercher</a> |
  <a href="modifier-note.php">modifier une note</a>
</p>

<h1>Rechercher les notes d'un étudiant</h1>

<form method="GET">
<p>
<label>N° étudiant : <input type="text" name="etudiant_id" value="<?= e($id) ?>"></label>
<button type="submit">Rechercher</button>
</p>
</form>

 <?php if ($message !== ''): ?>
        <p><?= e($message) ?></p>
<?php endif; ?>

<?php if (!empty($notes)): ?>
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
