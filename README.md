# Gestionnaire de dépenses (PHP + MySQL)

Petite application web pour suivre ses dépenses : on ajoute, modifie et supprime des dépenses, et l'appli calcule le total du mois et le total par catégorie.

![Capture d'écran de l'application](capture.png)

## Fonctionnalités

- **CRUD complet** : ajouter (Create), afficher (Read), modifier (Update) et supprimer (Delete) une dépense
- Choix du mois à afficher
- Total du mois et **total par catégorie** calculés en SQL (`SUM` et `GROUP BY`), avec une barre de proportion
- Vérification des formulaires côté serveur (montant positif, date valide, catégorie connue)
- Sécurité de base : requêtes préparées PDO (contre l'injection SQL), `htmlspecialchars` (contre la faille XSS), suppression en POST

## Technologies

PHP 8 (PDO) · MySQL · HTML5 · CSS3

## Lancer le projet

1. Installer **XAMPP** (Windows) ou **MAMP** (Mac) et démarrer Apache et MySQL.
2. Copier le dossier du projet dans `htdocs` (XAMPP) ou dans le dossier `htdocs` de MAMP.
3. Ouvrir **phpMyAdmin** (http://localhost/phpmyadmin), onglet **Importer**, et importer `database.sql`.
4. Si besoin, adapter l'utilisateur et le mot de passe MySQL dans `config.php` (MAMP : `root` / `root`).
5. Ouvrir http://localhost/gestion-depenses/ (le nom de ton dossier).

## Structure

| Fichier | Rôle |
|---|---|
| `database.sql` | Création de la base, de la table et de quelques données d'exemple |
| `config.php` | Connexion à MySQL et liste des catégories |
| `fonctions.php` | Fonctions utiles (affichage sécurisé, format en euros, vérification) |
| `index.php` | Page principale : totaux, formulaire d'ajout, liste des dépenses |
| `ajouter.php` / `modifier.php` / `supprimer.php` | Les actions du CRUD |
| `style.css` | Le design |
| `capture.png` | Capture d'écran de l'application |

## Ce que j'ai appris

- Me connecter à une base MySQL avec PDO et écrire des requêtes préparées
- Faire un CRUD complet en PHP
- Calculer des totaux avec `SUM` et `GROUP BY`
- Protéger une appli contre les failles les plus courantes

## Auteur

El Hadji Lamine Camara – étudiant en Bachelor Informatique et Développement à l'IPSSI
