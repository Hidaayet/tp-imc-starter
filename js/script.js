function categorieIMC(imc) {
    if (imc < 18.5) return 'Sous-poids';
    if (imc < 25) return 'Normal';
    if (imc < 30) return 'Surpoids';
    return 'Obésité';
}

function calculerIMC() {
    const poids = Number.parseFloat(document.querySelector('#imc-poids').value);
    const taille = Number.parseFloat(document.querySelector('#imc-taille').value);
    const valeur = document.querySelector('#imc-valeur');
    const categorie = document.querySelector('#imc-categorie');

    if (!Number.isFinite(poids) || !Number.isFinite(taille)
        || poids < 20 || poids > 300 || taille < 0.5 || taille > 2.5) {
        valeur.textContent = '-';
        categorie.textContent = 'Veuillez saisir un poids (20–300 kg) et une taille (0,5–2,5 m) valides.';
        return;
    }

    const imc = poids / (taille * taille);
    valeur.textContent = imc.toFixed(1);
    categorie.textContent = categorieIMC(imc);
}

document.querySelector('#imc-calculer')?.addEventListener('click', calculerIMC);
