-- TP Calculateur d'IMC — Sprint 1
-- Importer ce fichier dans phpMyAdmin ou avec le client MySQL.

CREATE DATABASE IF NOT EXISTS imc_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE imc_db;

CREATE TABLE IF NOT EXISTS personnes (
    id INT NOT NULL AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS mesures (
    id INT NOT NULL AUTO_INCREMENT,
    personne_id INT NOT NULL,
    poids DECIMAL(5,1) NOT NULL,
    taille DECIMAL(3,2) NOT NULL,
    imc DECIMAL(4,1) NOT NULL,
    categorie VARCHAR(20) NOT NULL,
    date_mesure DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_mesures_personne_id (personne_id),
    CONSTRAINT fk_mesures_personnes
        FOREIGN KEY (personne_id) REFERENCES personnes(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Données de démonstration : éviter de dupliquer les personnes à chaque import.
INSERT INTO personnes (nom, prenom)
SELECT donnees.nom, donnees.prenom
FROM (
    SELECT 'Ben Salah' AS nom, 'Amine' AS prenom
    UNION ALL SELECT 'Trabelsi', 'Sana'
    UNION ALL SELECT 'Gharbi', 'Youssef'
) AS donnees
WHERE NOT EXISTS (
    SELECT 1 FROM personnes p
    WHERE p.nom = donnees.nom AND p.prenom = donnees.prenom
);

-- Les mesures d'exemple sont ajoutées uniquement si la table est vide.
INSERT INTO mesures (personne_id, poids, taille, imc, categorie)
SELECT p.id, d.poids, d.taille, d.imc, d.categorie
FROM (
    SELECT 'Ben Salah' AS nom, 'Amine' AS prenom, 72.5 AS poids, 1.75 AS taille, 23.7 AS imc, 'Normal' AS categorie
    UNION ALL SELECT 'Ben Salah', 'Amine', 80.0, 1.75, 26.1, 'Surpoids'
    UNION ALL SELECT 'Trabelsi', 'Sana', 52.0, 1.68, 18.4, 'Sous-poids'
    UNION ALL SELECT 'Trabelsi', 'Sana', 58.0, 1.68, 20.5, 'Normal'
    UNION ALL SELECT 'Gharbi', 'Youssef', 95.0, 1.72, 32.1, 'Obésité'
) AS d
INNER JOIN personnes p ON p.nom = d.nom AND p.prenom = d.prenom
WHERE NOT EXISTS (SELECT 1 FROM mesures);
