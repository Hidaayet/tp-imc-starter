<?php
require_once __DIR__ . '/connexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id <= 0) {
    header('Location: index.php?message=invalid');
    exit;
}

$stmt = $pdo->prepare('DELETE FROM mesures WHERE id = :id');
$stmt->execute(['id' => $id]);

header('Location: index.php?message=deleted');
exit;
