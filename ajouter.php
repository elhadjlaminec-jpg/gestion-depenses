<?php
// CREATE : enregistre une nouvelle dépense envoyée par le formulaire de index.php
require 'config.php';
require 'fonctions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$erreurs = verifierDepense($_POST, $categories);
if ($erreurs) {
    die(implode('<br>', array_map('e', $erreurs)) . '<br><a href="index.php">Retour</a>');
}

$requete = $pdo->prepare(
    'INSERT INTO depenses (libelle, montant, categorie, date_depense)
     VALUES (:libelle, :montant, :categorie, :date_depense)'
);
$requete->execute([
    'libelle' => trim($_POST['libelle']),
    'montant' => str_replace(',', '.', $_POST['montant']),
    'categorie' => $_POST['categorie'],
    'date_depense' => $_POST['date_depense'],
]);

// On revient sur le mois de la dépense ajoutée
header('Location: index.php?message=ajout&mois=' . substr($_POST['date_depense'], 0, 7));
exit;
