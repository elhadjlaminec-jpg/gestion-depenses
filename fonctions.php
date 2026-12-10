<?php

// contre les failles XSS
function e($texte)
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

// format en euros
function euros($montant)
{
    return number_format((float) $montant, 2, ',', ' ') . ' €';
}

// renvoie la liste des erreurs du formulaire
function verifierDepense($donnees, $categories)
{
    $erreurs = [];
    if (trim($donnees['libelle'] ?? '') === '') {
        $erreurs[] = 'Le libellé est obligatoire.';
    }
    $montant = str_replace(',', '.', $donnees['montant'] ?? '');
    if (!is_numeric($montant) || $montant <= 0) {
        $erreurs[] = 'Le montant doit être un nombre positif.';
    }
    if (!in_array($donnees['categorie'] ?? '', $categories, true)) {
        $erreurs[] = 'Choisis une catégorie dans la liste.';
    }
    $date = DateTime::createFromFormat('Y-m-d', $donnees['date_depense'] ?? '');
    if (!$date || $date->format('Y-m-d') !== $donnees['date_depense']) {
        $erreurs[] = 'La date n\'est pas valide.';
    }
    return $erreurs;
}
