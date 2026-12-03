<?php
require __DIR__ . '/config.php';
require __DIR__ . '/fonctions.php';

$etudiantId = '';
$etudiantNom = '';
$matiere = '';
$note = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $etudiantId = trim($_POST['etudiant_id'] ?? '');
    $etudiantNom = trim($_POST['etudiant_nom'] ?? '');
    $matiere = $_POST['matiere'] ?? '';
    $note = trim($_POST['note'] ?? '');

    $data = [
    'etudiant_id' => (int) $etudiantId,
    'etudiant_nom' => $etudiantNom,
    'matiere' => $matiere,
    'note' => (float) $note,
    ];

    $resultat = appelerApi('POST', API_URL, $data, ['X-Token: ' . API_TOKEN]);

    if ($resultat['erreur'] !== null) {
    $message = 'API injoignable : ' . $resultat['erreur'];
    } elseif ($resultat['code'] === 201) {
    
    $message = $resultat['donnees']['message'] ?? 'Note ajouté';
    $etudiantId = '';
    $etudiantNom = '';
    $matiere = '';
    $note = '';
    
    } else {
        $message = $resultat['donnees']['message'] ?? 'Erreur HTTP ' . $resultat['code'];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ajouter une note</title>
</head>
<body>
<p>
<a href="index.php">Toutes les note</a> |
<a href="ajouter-note.php">Ajouter une note</a> |
<a href="rechercher.php">Rechercher</a> |
   <a href="modifier-note.php">Modifier une note</a>
</p>

<h1>Ajouter une note</h1>

<?php if ($message !== ''): ?>
        <p><?= e($message) ?></p>
<?php endif; ?>

<form method="POST">
<p>
<label>N° étudiant : <input type="number" name="etudiant_id" value="<?= e($etudiantId) ?>"></label>
</p>

<p>
  <label>Nom : <input type="text" name="etudiant_nom" value="<?= e($etudiantNom) ?>"></label>
</p>
  <p>
<label>Matière :
<select name="matiere">
    <option value="">-- Choisir --</option>
<?php foreach (MATIERES as $m): ?>
    <option value="<?= e($m) ?>" <?= $m === $matiere ? 'selected' : '' ?>><?= e($m) ?></option>
   <?php endforeach; ?>
      </select>
 </label>
</p>

<p>
   <label>Note : <input type="number" name="note" step="0.5" min="0" max="20" value="<?= e($note) ?>"></label>
</p>

<p>
  <button type="submit">Ajouter</button>
</p>
    </form>
</body>
</html>
