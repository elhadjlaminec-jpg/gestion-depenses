<?php
// connexion BDD (XAMPP : root sans mdp, MAMP : root/root)
$hote = 'localhost';
$base = 'gestion_depenses';
$utilisateur = 'root';
$motDePasse = '';

try {
    $pdo = new PDO("mysql:host=$hote;dbname=$base;charset=utf8mb4", $utilisateur, $motDePasse);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Connexion à la base impossible : ' . $e->getMessage());
}

// catégories
$categories = ['Alimentation', 'Transport', 'Logement', 'Loisirs', 'Santé', 'Études', 'Autre'];
