-- ============================================
-- BASE DE DONNÉES : adermio
-- Crée les tables et insère des données de test
-- ============================================

-- 1. Créer la base de données
CREATE DATABASE IF NOT EXISTS adermio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE adermio;

-- 2. Table des utilisateurs
-- Stocke les comptes créés sur le site
CREATE TABLE IF NOT EXISTS users (
    id       INT AUTO_INCREMENT PRIMARY KEY,  -- Identifiant unique
    name     VARCHAR(100) NOT NULL,           -- Prénom ou nom complet
    email    VARCHAR(150) NOT NULL UNIQUE,    -- Email (doit être unique)
    password VARCHAR(255) NOT NULL,           -- Mot de passe chiffré
    created_at DATETIME DEFAULT NOW()         -- Date d'inscription
);

-- 3. Table des produits
-- Stocke les produits de soin disponibles
CREATE TABLE IF NOT EXISTS products (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(150) NOT NULL,          -- Nom du produit
    description TEXT,                          -- Description courte
    type_peau  VARCHAR(50) NOT NULL,           -- Type de peau : seche, grasse, mixte, sensible, normale
    prix       DECIMAL(10,2) NOT NULL,         -- Prix en euros
    image      VARCHAR(200) DEFAULT 'default.jpg' -- Nom du fichier image
);

-- ============================================
-- DONNÉES DE TEST : quelques produits
-- ============================================

INSERT INTO products (name, description, type_peau, prix, image) VALUES

-- Peau sèche
('La Roche-Posay Lipikar Baume AP+M', 'Baume relipidant anti-irritations pour peau très sèche.', 'seche', 29.90, 'lipikar.jpg'),
('Avène Cold Cream Crème', 'Crème nourrissante pour peau sèche et sensible.', 'seche', 23.50, 'coldcream.jpg'),
('Eucerin UreaRepair Plus 5%', 'Hydratation intense pour peau très sèche et rugueuse.', 'seche', 18.90, 'urearepair.jpg'),

-- Peau grasse
('La Roche-Posay Effaclar Gel', 'Nettoyant purifiant pour peau grasse et acnéique.', 'grasse', 16.50, 'effaclar.jpg'),
('Eucerin DermoPure Oil Control', 'Réduit les imperfections et contrôle le sébum.', 'grasse', 21.90, 'dermopure.jpg'),
('Avène Cleanance Comedomed', 'Réduit les boutons et points noirs.', 'grasse', 19.90, 'cleanance.jpg'),

-- Peau mixte
('La Roche-Posay Toleriane Sensitive Fluide', 'Hydratation légère pour peau mixte.', 'mixte', 22.00, 'toleriane.jpg'),
('Avène Hydrance Légère', 'Hydrate sans graisser la peau.', 'mixte', 24.50, 'hydrance.jpg'),
('Eucerin Hyaluron-Filler', 'Hydrate et améliore la texture de la peau.', 'mixte', 17.50, 'hyaluron.jpg'),

-- Peau sensible
('Avène Eau Thermale Spray', 'Apaise immédiatement les irritations.', 'sensible', 26.00, 'eauthermale.jpg'),
('La Roche-Posay Cicaplast Baume B5', 'Répare les peaux fragilisées.', 'sensible', 28.00, 'cicaplast.jpg'),
('Bioderma Sensibio Gel Moussant', 'Nettoyage doux pour peau sensible.', 'sensible', 15.00, 'sensibio.jpg'),

-- Peau normale
('Eucerin Hyaluron-Filler Day Cream', 'Hydratation et prévention anti-âge.', 'normale', 17.90, 'daycream.jpg'),
('La Roche-Posay Toleriane Dermo-Nettoyant', 'Nettoyage doux sans dessécher.', 'normale', 27.50, 'dermonettoyant.jpg'),
('Avène Hydrance Aqua-Gel', 'Hydratation fraîche et légère.', 'normale', 13.90, 'aquagel.jpg'),

-- Produits universels
('La Roche-Posay Anthelios SPF50+', 'Protection solaire haute performance.', 'tous', 31.00, 'anthelios.jpg'),
('Eucerin Anti-Pigment Serum', 'Réduit les taches pigmentaires.', 'tous', 35.00, 'antipigment.jpg'),
('Avène Hydrance Brume', 'Hydratation instantanée et fraîcheur.', 'tous', 14.50, 'brume.jpg'),
('Bioderma Atoderm Crème', 'Hydratation quotidienne universelle.', 'tous', 24.00, 'atoderm.jpg'),
('Vichy Minéral 89', 'Renforce et hydrate la peau.', 'tous', 27.00, 'mineral89.jpg');
-- ============================================
-- VÉRIFICATION : afficher les données
-- ============================================
-- SELECT * FROM products;
-- SELECT * FROM users;

-- VÉRIFICATION : afficher les données
-- ============================================
-- SELECT * FROM products;
-- SELECT * FROM users;
DELETE FROM products WHERE id=?
UPDATE products SET prix=?