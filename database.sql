-- Base de données du gestionnaire de dépenses
-- À importer une seule fois dans phpMyAdmin (onglet "Importer") ou avec : mysql -u root -p < database.sql

CREATE DATABASE IF NOT EXISTS gestion_depenses CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gestion_depenses;

CREATE TABLE IF NOT EXISTS depenses (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  libelle      VARCHAR(100)  NOT NULL,          -- ex : "Courses Carrefour"
  montant      DECIMAL(10,2) NOT NULL,          -- ex : 45.90
  categorie    VARCHAR(30)   NOT NULL,          -- ex : "Alimentation"
  date_depense DATE          NOT NULL,          -- ex : 2026-12-10
  cree_le      TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
);

-- Quelques dépenses d'exemple pour voir l'appli remplie
INSERT INTO depenses (libelle, montant, categorie, date_depense) VALUES
('Courses de la semaine', 52.30, 'Alimentation', '2026-12-02'),
('Pass Navigo',           88.80, 'Transport',    '2026-12-01'),
('Abonnement salle',      34.99, 'Loisirs',      '2026-12-05'),
('Forfait téléphone',     15.99, 'Logement',     '2026-12-07'),
('Kebab avec des amis',   11.50, 'Alimentation', '2026-12-08'),
('Courses du mois',       96.40, 'Alimentation', '2026-11-04'),
('Pass Navigo',           88.80, 'Transport',    '2026-11-01');
