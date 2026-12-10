<?php
// UPDATE : affiche le formulaire pré-rempli, puis enregistre les changements
require 'config.php';
require 'fonctions.php';

$id = (int) ($_GET['id'] ?? 0);
$erreurs = [];

// 1. Le formulaire a été envoyé : on vérifie puis on met à jour
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $erreurs = verifierDepense($_POST, $categories);
    if (!$erreurs) {
        $requete = $pdo->prepare(
            'UPDATE depenses
             SET libelle = :libelle, montant = :montant, categorie = :categorie, date_depense = :date_depense
             WHERE id = :id'
        );
        $requete->execute([
            'libelle' => trim($_POST['libelle']),
            'montant' => str_replace(',', '.', $_POST['montant']),
            'categorie' => $_POST['categorie'],
            'date_depense' => $_POST['date_depense'],
            'id' => $id,
        ]);
        header('Location: index.php?message=modif&mois=' . substr($_POST['date_depense'], 0, 7));
        exit;
    }
}

// 2. On récupère la dépense à modifier
$requete = $pdo->prepare('SELECT * FROM depenses WHERE id = :id');
$requete->execute(['id' => $id]);
$depense = $requete->fetch();

if (!$depense) {
    http_response_code(404);
    die('Dépense introuvable. <a href="index.php">Retour</a>');
}

// En cas d'erreur, on garde ce que l'utilisateur avait tapé
if ($erreurs) {
    $depense = array_merge($depense, $_POST);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Modifier une dépense</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="entete">
    <h1>✏️ Modifier une dépense</h1>
  </header>

  <main>
    <?php foreach ($erreurs as $erreur): ?>
      <p class="alerte erreur"><?= e($erreur) ?></p>
    <?php endforeach; ?>

    <section class="carte">
      <form method="post" class="formulaire colonne">
        <label>Libellé
          <input type="text" name="libelle" value="<?= e($depense['libelle']) ?>" maxlength="100" required>
        </label>
        <label>Montant (€)
          <input type="number" name="montant" value="<?= e($depense['montant']) ?>" step="0.01" min="0.01" required>
        </label>
        <label>Catégorie
          <select name="categorie">
            <?php foreach ($categories as $categorie): ?>
              <option <?= $categorie === $depense['categorie'] ? 'selected' : '' ?>><?= e($categorie) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label>Date
          <input type="date" name="date_depense" value="<?= e($depense['date_depense']) ?>" required>
        </label>
        <div class="boutons">
          <button type="submit">Enregistrer</button>
          <a href="index.php?mois=<?= e(substr($depense['date_depense'], 0, 7)) ?>">Annuler</a>
        </div>
      </form>
    </section>
  </main>
</body>
</html>
