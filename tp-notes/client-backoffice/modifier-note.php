<?php
require __DIR__ . '/config.php';
require __DIR__ . '/fonctions.php';

$id = '';
$nouvelleNote = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id'] ?? '');
    $nouvelleNote = trim($_POST['nouvelle_note'] ?? '');

    $data = [
        'id' => (int) $id,
        'nouvelle_note' => (float) $nouvelleNote,
    ];

    $resultat = appelerApi('PUT', API_URL, $data, ['X-Token: ' . API_TOKEN]);

    if ($resultat['erreur'] !== null) {
        $message = 'API injoignable : ' . $resultat['erreur'];
    } else {
        $message = $resultat['donnees']['message'] ?? 'Erreur HTTP ' . $resultat['code'];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une note</title>
</head>
<body>
 <p>
   <a href="index.php">Toutes les notes</a> |
   <a href="ajouter-note.php">Ajouter une note</a> |
   <a href="rechercher.php">Rechercher</a> |
   <a href="modifier-note.php">Modifier une note</a>
 </p>

<h1>Modifier une note</h1>

<?php if ($message !== ''): ?>
<p><?= e($message) ?></p>
<?php endif; ?>

<form method="POST">
    <p>
    <label>ID de la note : <input type="number" name="id" value="<?= e($id) ?>"></label>
     </p>
    <p>
 <label>Nouvelle note : <input type="number" name="nouvelle_note" step="0.5" min="0" max="20" value="<?= e($nouvelleNote) ?>"></label>
 </p>
<p>
 <button type="submit">Modifier</button>
</p>
</form>
</body>
</html>
