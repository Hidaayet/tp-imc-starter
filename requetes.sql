-- ==========================================================
-- EXERCICE 6 : REQUÊTES SQL (à tester dans phpMyAdmin)
-- ==========================================================
USE imc_db;

-- 1. INSERTION : ajouter une mesure pour le patient id = 1.
INSERT INTO mesures (personne_id, poids, taille, imc, categorie)
VALUES (1, 70.0, 1.75, 22.9, 'Normal');

-- 2. JOINTURE : afficher les mesures de la plus récente à la plus ancienne.
SELECT p.nom, p.prenom, m.poids, m.taille, m.imc, m.categorie, m.date_mesure
FROM mesures AS m
INNER JOIN personnes AS p ON p.id = m.personne_id
ORDER BY m.date_mesure DESC, m.id DESC;

-- 3. AGRÉGATION : nombre de mesures et IMC moyen par patient.
SELECT p.nom, p.prenom,
       COUNT(m.id) AS nombre_mesures,
       ROUND(AVG(m.imc), 1) AS imc_moyen
FROM personnes AS p
LEFT JOIN mesures AS m ON m.personne_id = p.id
GROUP BY p.id, p.nom, p.prenom
ORDER BY p.nom, p.prenom;
