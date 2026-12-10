<?php
require 'config.php';
require 'fonctions.php';

// 1. Le mois affiché : celui de l'URL (?mois=2026-12) ou le mois en cours
$mois = $_GET['mois'] ?? date('Y-m');
if (!preg_match('/^\d{4}-\d{2}$/', $mois)) {
    $mois = date('Y-m');
}
$debut = $mois . '-01';
$fin = date('Y-m-t', strtotime($debut)); // dernier jour du mois

// 2. READ : les dépenses du mois (requête préparée = protection contre l'injection SQL)
$requete = $pdo->prepare(
    'SELECT * FROM depenses WHERE date_depense BETWEEN :debut AND :fin ORDER BY date_depense DESC, id DESC'
);
$requete->execute(['debut' => $debut, 'fin' => $fin]);
$depenses = $requete->fetchAll();

// 3. Le total par catégorie, calculé par MySQL avec SUM et GROUP BY
$requete = $pdo->prepare(
    'SELECT categorie, SUM(montant) AS total FROM depenses
     WHERE date_depense BETWEEN :debut AND :fin
     GROUP BY categorie ORDER BY total DESC'
);
$requete->execute(['debut' => $debut, 'fin' => $fin]);
$totauxParCategorie = $requete->fetchAll();

$totalDuMois = array_sum(array_column($totauxParCategorie, 'total'));

// Message de confirmation après un ajout, une modification ou une suppression
$messages = [
    'ajout' => 'Dépense ajoutée.',
    'modif' => 'Dépense modifiée.',
    'suppr' => 'Dépense supprimée.',
];
$message = $messages[$_GET['message'] ?? ''] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mes dépenses</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="entete">
    <h1>💶 Mes dépenses</h1>
    <form method="get" class="choix-mois">
      <label for="mois">Mois</label>
      <input type="month" id="mois" name="mois" value="<?= e($mois) ?>" onchange="this.form.submit()">
    </form>
  </header>

  <main>
    <?php if ($message): ?>
      <p class="alerte succes"><?= e($message) ?></p>
    <?php endif; ?>

    <!-- Résumé du mois -->
    <section class="carte">
      <h2>Total du mois : <span class="montant"><?= euros($totalDuMois) ?></span></h2>
      <?php if ($totauxParCategorie): ?>
        <ul class="categories">
          <?php foreach ($totauxParCategorie as $ligne): ?>
            <?php $pourcentage = $totalDuMois > 0 ? round($ligne['total'] / $totalDuMois * 100) : 0; ?>
            <li>
              <span><?= e($ligne['categorie']) ?></span>
              <span class="barre"><span style="width: <?= $pourcentage ?>%"></span></span>
              <strong><?= euros($ligne['total']) ?></strong>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>

    <!-- CREATE : formulaire d'ajout -->
    <section class="carte">
      <h2>Ajouter une dépense</h2>
      <form method="post" action="ajouter.php" class="formulaire">
        <input type="text" name="libelle" placeholder="Libellé (ex : courses)" maxlength="100" required>
        <input type="number" name="montant" placeholder="Montant €" step="0.01" min="0.01" required>
        <select name="categorie" required>
          <?php foreach ($categories as $categorie): ?>
            <option><?= e($categorie) ?></option>
          <?php endforeach; ?>
        </select>
        <input type="date" name="date_depense" value="<?= date('Y-m-d') ?>" required>
        <button type="submit">Ajouter</button>
      </form>
    </section>

    <!-- Liste des dépenses du mois -->
    <section class="carte">
      <h2>Détail</h2>
      <?php if (!$depenses): ?>
        <p class="vide">Aucune dépense ce mois-ci.</p>
      <?php else: ?>
        <table>
          <thead>
            <tr><th>Date</th><th>Libellé</th><th>Catégorie</th><th>Montant</th><th></th></tr>
          </thead>
          <tbody>
            <?php foreach ($depenses as $depense): ?>
              <tr>
                <td><?= date('d/m/Y', strtotime($depense['date_depense'])) ?></td>
                <td><?= e($depense['libelle']) ?></td>
                <td><span class="etiquette"><?= e($depense['categorie']) ?></span></td>
                <td class="montant"><?= euros($depense['montant']) ?></td>
                <td>
                  <div class="actions">
                  <a href="modifier.php?id=<?= $depense['id'] ?>">Modifier</a>
                  <!-- DELETE : on supprime avec un formulaire POST, jamais avec un simple lien -->
                  <form method="post" action="supprimer.php" onsubmit="return confirm('Supprimer cette dépense ?')">
                    <input type="hidden" name="id" value="<?= $depense['id'] ?>">
                    <button type="submit" class="lien-danger">Supprimer</button>
                  </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </section>
  </main>

  <footer class="pied">Projet réalisé par El Hadji Lamine Camara · PHP &amp; MySQL</footer>
</body>
</html>
