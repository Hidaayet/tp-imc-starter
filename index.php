<?php
require_once __DIR__ . '/connexion.php';

$personnes = $pdo->query('SELECT id, nom, prenom FROM personnes ORDER BY nom, prenom')->fetchAll();

$sqlMesures = 'SELECT m.id, p.nom, p.prenom, m.poids, m.taille, m.imc,
                      m.categorie, m.date_mesure
               FROM mesures AS m
               INNER JOIN personnes AS p ON p.id = m.personne_id
               ORDER BY m.date_mesure DESC, m.id DESC';
$mesures = $pdo->query($sqlMesures)->fetchAll();

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$message = $_GET['message'] ?? '';
$messagesAutorises = [
    'added' => 'La mesure a été enregistrée avec succès.',
    'deleted' => 'La mesure a été supprimée.',
    'invalid' => 'Les données saisies sont invalides. Vérifiez le patient, le poids et la taille.',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculateur d'IMC</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js" defer></script>
</head>
<body>
    <header>
        <h1>Calculateur d'IMC</h1>
        <p>Centre de nutrition — ISTMT</p>
    </header>

    <main>
        <?php if (isset($messagesAutorises[$message])): ?>
            <p class="notice" role="status"><?= e($messagesAutorises[$message]) ?></p>
        <?php endif; ?>

        <section aria-labelledby="saisie-title">
            <h2 id="saisie-title">Saisie d'une mesure</h2>
            <form class="imc" action="ajouter.php" method="POST">
                <label for="personne-id">Personne</label>
                <select id="personne-id" name="personne_id" required>
                    <option value="">-- Choisir --</option>
                    <?php foreach ($personnes as $personne): ?>
                        <option value="<?= e($personne['id']) ?>"><?= e($personne['prenom'] . ' ' . $personne['nom']) ?></option>
                    <?php endforeach; ?>
                </select>

                <label for="imc-poids">Poids (kg)</label>
                <input id="imc-poids" name="poids" type="number" step="0.1" min="20" max="300" required>

                <label for="imc-taille">Taille (m)</label>
                <input id="imc-taille" name="taille" type="number" step="0.01" min="0.5" max="2.5" required>

                <div class="actions">
                    <button id="imc-calculer" type="button">Calculer</button>
                    <button type="submit">Enregistrer la mesure</button>
                </div>
            </form>
        </section>

        <section aria-labelledby="resultat-title">
            <h2 id="resultat-title">Résultat indicatif</h2>
            <p>Votre IMC : <strong id="imc-valeur">-</strong></p>
            <p>Catégorie : <strong id="imc-categorie">-</strong></p>
            <p class="help">L'IMC est un indicateur général et ne constitue pas un diagnostic médical.</p>
        </section>

        <section aria-labelledby="historique-title">
            <h2 id="historique-title">Historique des mesures</h2>
            <?php if ($mesures): ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Personne</th>
                                <th>Poids (kg)</th>
                                <th>Taille (m)</th>
                                <th>IMC</th>
                                <th>Catégorie</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($mesures as $mesure): ?>
                                <tr>
                                    <td><?= e($mesure['prenom'] . ' ' . $mesure['nom']) ?></td>
                                    <td><?= e(number_format((float) $mesure['poids'], 1, ',', ' ')) ?></td>
                                    <td><?= e(number_format((float) $mesure['taille'], 2, ',', ' ')) ?></td>
                                    <td><?= e(number_format((float) $mesure['imc'], 1, ',', ' ')) ?></td>
                                    <td><?= e($mesure['categorie']) ?></td>
                                    <td><?= e(date('d/m/Y H:i', strtotime($mesure['date_mesure']))) ?></td>
                                    <td>
                                        <form action="supprimer.php" method="POST" onsubmit="return confirm('Supprimer cette mesure ?');">
                                            <input type="hidden" name="id" value="<?= e($mesure['id']) ?>">
                                            <button class="delete-button" type="submit">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>Aucune mesure enregistrée pour le moment.</p>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <p>TP Calculateur d'IMC — ISTMT · Université de Tunis El Manar</p>
    </footer>
</body>
</html>
