<?php
header('Content-Type: application/json; charset=utf-8');

const TOKEN = 'SECRET123';
const MATIERES = ['PHP', 'JavaScript', 'SQL', 'HTML/CSS'];
$fichier = __DIR__ . '/notes.json';
$notes = file_exists($fichier) ? json_decode(file_get_contents($fichier), true) ?? [] : [];

function repondre($code, $donnees){
    http_response_code($code);
    echo json_encode($donnees, JSON_UNESCAPED_UNICODE);
    exit;
}

function verifierToken(){
    if(!hash_equals(TOKEN, $_SERVER['HTTP_X_TOKEN'] ?? '')){
        repondre(401, ['status' => 'error', 'message' => 'token invalide']);
    }
}

function sauvegarder($fichier, $notes){
    file_put_contents($fichier, json_encode(array_values($notes), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

$methode = $_SERVER['REQUEST_METHOD'];

// ===== GET : lecture libre (étape 1.1) =====
if($methode === 'GET'){
    // Filtre facultatif : ?etudiant_id=3
    if(isset($_GET['etudiant_id'])){
        $etudiantId = filter_var($_GET['etudiant_id'], FILTER_VALIDATE_INT);

        if($etudiantId === false){
            repondre(400, ['status' => 'error', 'message' => 'etudiant_id doit être un entier']);
        }

        $notes = array_values(array_filter($notes, fn($n) => $n['etudiant_id'] === $etudiantId));
    }
    repondre(200, $notes);
}

// Toutes les autres methode exigent le token
verifierToken();

// Corps JSON de la requete (POST, PUT, DELETE)
$donnees = json_decode(file_get_contents('php://input'), true) ?? [];

// ===== POST (étape 1.2) =====
if($methode === 'POST'){
    $erreurs = [];

    $etudiantId = filter_var($donnees['etudiant_id'] ?? null, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);
    if($etudiantId === false){
        $erreurs[] = "etudiant_id doit être un entier positif";
    }

    $nom = trim($donnees['etudiant_nom'] ?? '');
    if($nom === ''){
        $erreurs[] = "Le nom de l'étudiant est obligatoire";
    }

    $matiere = $donnees['matiere'] ?? '';
    if(!in_array($matiere, MATIERES, true)){
        $erreurs[] = "La matière n'est pas valide";
    }

    $note = filter_var($donnees['note'] ?? null, FILTER_VALIDATE_FLOAT, [
        'options' => ['min_range' => 0, 'max_range' => 20],
    ]);
    if($note === false){
        $erreurs[] = 'La note doit être comprise entre 0 et 20';
    }

    if(count($erreurs) > 0){
        repondre(400, ['status' => 'error', 'message' => implode(' / ', $erreurs)]);
    }

    $nouvelleNote = [
        'id' => empty($notes) ? 1 : max(array_column($notes, 'id')) + 1,
        'etudiant_id' => $etudiantId,
        'etudiant_nom' => $nom,
        'matiere' => $matiere,
        'note' => $note,
    ];

    $notes[] = $nouvelleNote;
    sauvegarder($fichier, $notes);
    repondre(201, ['status' => 'success', 'message' => 'Note ajoutée', 'note' => $nouvelleNote]);
}

// ===== PUT (étape 1.3) =====
if($methode === 'PUT'){
    $id = filter_var($donnees['id'] ?? null, FILTER_VALIDATE_INT);
    if($id === false){
        repondre(400, ['status' => 'error', 'message' => 'ID manquant ou invalide']);
    }

    $nouvelleNote = filter_var($donnees['nouvelle_note'] ?? null, FILTER_VALIDATE_FLOAT, [
        'options' => ['min_range' => 0, 'max_range' => 20],
    ]);
    if($nouvelleNote === false){
        repondre(400, ['status' => 'error', 'message' => 'La note doit être comprise entre 0 et 20']);
    }

    foreach($notes as $index => $n){
        if($n['id'] === $id){
            $notes[$index]['note'] = $nouvelleNote;
            sauvegarder($fichier, $notes);
            repondre(200, ['status' => 'success', 'message' => 'Note modifiée', 'note' => $notes[$index]]);
        }
    }

    repondre(404, ['status' => 'error', 'message' => 'Note introuvable']);
}

// ===== DELETE (étape 1.4) =====
if($methode === 'DELETE'){
    $id = filter_var($donnees['id'] ?? null, FILTER_VALIDATE_INT);
    if($id === false){
        repondre(400, ['status' => 'error', 'message' => 'ID manquant ou invalide']);
    }

    $restantes = array_filter($notes, fn($n) => $n['id'] !== $id);

    if(count($restantes) === count($notes)){
        repondre(404, ['status' => 'error', 'message' => 'Note introuvable']);
    }

    sauvegarder($fichier, $restantes);
    repondre(200, ['status' => 'success', 'message' => "Note $id supprimée"]);
}

repondre(405, ['status' => 'error', 'message' => 'Méthode non autorisée']);