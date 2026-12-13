# TP — Calculateur d'IMC

**ISTMT · Université de Tunis El Manar**  
**Enseignante : Dr Marwa Ben Ammar**

## Présentation

Application web permettant d'enregistrer et de consulter l'historique des mesures d'IMC de patients. Le projet met en pratique MySQL, PHP avec PDO, les opérations CRUD, les jointures SQL et les protections contre les injections SQL et les attaques XSS.

## Aperçu de l'application

Les images ci-dessous sont des aperçus visuels de l'interface, présentés avec les données de démonstration du fichier `imc_db.sql`. Pour les captures de l'application réellement exécutée, lancer le projet avec XAMPP et importer la base de données.

### Page principale

![Aperçu du calculateur d'IMC](screenshots/calculateur-imc-desktop.png)

### Confirmation d'enregistrement

![Message de confirmation après enregistrement](screenshots/confirmation-enregistrement.png)

## Technologies

- HTML5, CSS3 et JavaScript
- PHP (PDO)
- MySQL / MariaDB et phpMyAdmin
- XAMPP

## Structure du projet

```text
tp-imc-starter/
├── ajouter.php       # Validation et ajout d'une mesure
├── connexion.php     # Connexion PDO à MySQL
├── css/
│   └── style.css
├── imc_db.sql        # Création du schéma et données de démonstration
├── index.php         # Formulaire et historique
├── js/
│   └── script.js     # Calcul immédiat de l'IMC côté navigateur
├── README.md
├── requetes.sql      # Exercices INSERT, JOIN et agrégation
└── supprimer.php     # Suppression sécurisée d'une mesure
```

## Installation et lancement avec XAMPP

1. Démarrer **Apache** et **MySQL** dans le panneau de contrôle XAMPP.
2. Copier/cloner le dossier du projet dans `C:\xampp\htdocs\tp-imc-starter`.
3. Ouvrir `http://localhost/phpmyadmin`.
4. Importer le fichier `imc_db.sql` (onglet **Importer**). Le script crée la base `imc_db`, les tables `personnes` et `mesures`, la clé étrangère avec `ON DELETE CASCADE` et les données de démonstration.
5. Vérifier les paramètres dans `connexion.php`. La configuration par défaut XAMPP est `localhost`, utilisateur `root`, mot de passe vide. Adapter ces valeurs si votre installation utilise un autre compte.
6. Ouvrir `http://localhost/tp-imc-starter/index.php`.

Aucun serveur de déploiement externe n'est nécessaire pour ce TP : l'application PHP/MySQL se lance localement avec XAMPP.

## Fonctionnalités réalisées

- Affichage de la liste des personnes dans le menu déroulant.
- Affichage de l'historique des mesures avec `INNER JOIN`, du plus récent au plus ancien.
- Calcul de l'IMC côté navigateur pour prévisualisation et recalcul côté serveur avant enregistrement.
- Catégories : Sous-poids (IMC < 18,5), Normal (18,5 à moins de 25), Surpoids (25 à moins de 30), Obésité (30 et plus).
- Ajout d'une mesure et suppression d'une mesure avec redirection après traitement.
- Requêtes préparées PDO pour les valeurs fournies par l'utilisateur.
- Validation serveur des champs : personne existante, poids entre 20 et 300 kg, taille entre 0,5 et 2,5 m.
- Échappement HTML des données affichées avec `htmlspecialchars()`.
- Suppression déclenchée par un formulaire POST plutôt que par un lien GET, afin d'éviter une modification d'état par simple ouverture d'URL.

## Base de données

La base contient deux tables InnoDB :

- `personnes` : `id` (clé primaire auto-incrémentée), `nom`, `prenom`.
- `mesures` : `id` (clé primaire), `personne_id` (clé étrangère), `poids`, `taille`, `imc`, `categorie`, `date_mesure`.

La relation `mesures.personne_id` référence `personnes.id` avec `ON DELETE CASCADE`. Le fichier `imc_db.sql` fournit les trois patients et les cinq mesures demandés dans l'énoncé. Il évite de réinsérer les patients déjà présents et n'ajoute les mesures d'exemple que si la table `mesures` est vide.

## Requêtes de l'exercice SQL

Le fichier `requetes.sql` contient :

1. Une insertion de mesure pour le patient `id = 1`.
2. Une jointure `INNER JOIN` entre `personnes` et `mesures`, triée par date décroissante.
3. Une agrégation avec `COUNT`, `AVG`, `ROUND` et `GROUP BY` pour obtenir le nombre de mesures et l'IMC moyen par patient.

Exécuter ces requêtes dans phpMyAdmin après avoir importé `imc_db.sql`.

## Vérifications manuelles conseillées

1. Ouvrir la page et vérifier que les trois patients et les cinq mesures de démonstration apparaissent.
2. Enregistrer une mesure avec des valeurs valides et vérifier son apparition dans l'historique.
3. Essayer un poids inférieur à 20 ou supérieur à 300, ou une taille hors de l'intervalle 0,5–2,5 : le serveur doit refuser l'enregistrement.
4. Supprimer une mesure et vérifier qu'elle disparaît de l'historique.
5. Pour le test XSS demandé, insérer temporairement dans `personnes` un nom tel que `<script>alert('Piraté !')</script>` via phpMyAdmin, puis recharger la page : le code doit être affiché comme texte et ne doit pas s'exécuter. Supprimer ensuite cette donnée de test.
6. Vérifier que les paramètres des requêtes SQL sont transmis avec `prepare()` et `execute()`.

## Remise sur GitHub

1. Créer un **Fork** du dépôt de l'enseignante sur son propre compte GitHub.
2. Travailler dans la copie locale du fork.
3. Enregistrer les modifications avec Git :

```bash
git status
git add .
git commit -m "feat: CRUD complet PHP PDO et securisation"
git push
```

4. Vérifier sur GitHub que les fichiers et le dernier commit sont bien présents.
5. Envoyer à l'enseignante le lien du dépôt personnel (fork). Le projet n'a pas besoin d'être publié sur GitHub Pages : GitHub Pages ne prend pas en charge l'exécution de PHP et MySQL.

---

**Note :** les données sont des données fictives fournies pour l'exercice. L'IMC est un indicateur pédagogique général et ne constitue pas un diagnostic médical.
