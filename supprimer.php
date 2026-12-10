<?php
// suppression (en POST)
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $requete = $pdo->prepare('DELETE FROM depenses WHERE id = :id');
    $requete->execute(['id' => (int) $_POST['id']]);
}

header('Location: index.php?message=suppr');
exit;
