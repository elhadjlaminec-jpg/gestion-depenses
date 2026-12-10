# Gestionnaire de dépenses

Une petite appli en PHP et MySQL pour noter ses dépenses et voir où part l'argent chaque mois.

![Capture d'écran](capture.png)

On peut ajouter, modifier et supprimer une dépense, choisir le mois à afficher, et voir le total du mois et le total par catégorie (calculés en SQL avec SUM et GROUP BY).

J'ai utilisé des requêtes préparées avec PDO pour éviter les injections SQL, et htmlspecialchars pour l'affichage.

## Installation

1. Lancer XAMPP ou MAMP (Apache + MySQL)
2. Mettre le dossier dans htdocs
3. Importer database.sql dans phpMyAdmin
4. Vérifier l'utilisateur et le mot de passe dans config.php (sur MAMP c'est root / root)
5. Ouvrir http://localhost/gestion-depenses/ (ou le nom de votre dossier)

## Ce que j'ai appris

C'est mon premier projet avec une base de données. J'ai appris à faire un CRUD en PHP, à écrire des requêtes avec PDO et à faire des totaux directement en SQL.
