<?php
// Connexion à la base de données MySQL avec PDO
// Avec XAMPP : utilisateur "root" et mot de passe vide.
// Avec MAMP (Mac) : utilisateur "root" et mot de passe "root".
$hote = 'localhost';
$base = 'gestion_depenses';
$utilisateur = 'root';
$motDePasse = '';

try {
    $pdo = new PDO("mysql:host=$hote;dbname=$base;charset=utf8mb4", $utilisateur, $motDePasse);
    // En cas d'erreur SQL, PDO lance une exception (plus facile à déboguer)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Les résultats sont renvoyés sous forme de tableaux associatifs : $ligne['montant']
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Connexion à la base impossible : ' . $e->getMessage());
}

// Les catégories proposées dans les formulaires
$categories = ['Alimentation', 'Transport', 'Logement', 'Loisirs', 'Santé', 'Études', 'Autre'];
