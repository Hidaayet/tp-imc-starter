<?php
// Connexion MySQL avec PDO.
$host = 'localhost';
$dbname = 'imc_db';
$username = 'root';
$password = ''; // Configuration XAMPP par défaut.

$dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    // Ne pas afficher les identifiants ou détails techniques aux visiteurs.
    error_log('Erreur de connexion à imc_db : ' . $e->getMessage());
    http_response_code(500);
    exit('Impossible de se connecter à la base de données. Vérifiez la configuration MySQL et importez imc_db.sql.');
}
