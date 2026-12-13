<?php
require_once __DIR__ . '/connexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$personneId = filter_input(INPUT_POST, 'personne_id', FILTER_VALIDATE_INT);
$poidsBrut = $_POST['poids'] ?? '';
$tailleBrute = $_POST['taille'] ?? '';

$poids = filter_var($poidsBrut, FILTER_VALIDATE_FLOAT);
$taille = filter_var($tailleBrute, FILTER_VALIDATE_FLOAT);

$valide = $personneId !== false && $personneId !== null && $personneId > 0
    && $poids !== false && $poids !== null && $poids >= 20 && $poids <= 300
    && $taille !== false && $taille !== null && $taille >= 0.5 && $taille <= 2.5;

if (!$valide) {
    header('Location: index.php?message=invalid');
    exit;
}

// Vérifier que le patient existe avant l'insertion.
$check = $pdo->prepare('SELECT id FROM personnes WHERE id = :id');
$check->execute(['id' => $personneId]);
if (!$check->fetch()) {
    header('Location: index.php?message=invalid');
    exit;
}

$imc = round($poids / ($taille * $taille), 1);
if ($imc < 18.5) {
    $categorie = 'Sous-poids';
} elseif ($imc < 25) {
    $categorie = 'Normal';
} elseif ($imc < 30) {
    $categorie = 'Surpoids';
} else {
    $categorie = 'Obésité';
}

$sql = 'INSERT INTO mesures (personne_id, poids, taille, imc, categorie)
        VALUES (:personne_id, :poids, :taille, :imc, :categorie)';
$stmt = $pdo->prepare($sql);
$stmt->execute([
    'personne_id' => $personneId,
    'poids' => $poids,
    'taille' => $taille,
    'imc' => $imc,
    'categorie' => $categorie,
]);

header('Location: index.php?message=added');
exit;
