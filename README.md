# Adermio - Plateforme E-commerce Dermatologique

## Réalisée par AZZA MOKHTAR LSIM2 E

## Présentation du projet

Adermio est une application web e-commerce développée en PHP et MySQL.  
Elle permet aux utilisateurs de :

- Créer un compte et se connecter
- Réaliser un diagnostic de type de peau
- Consulter des produits adaptés
- Ajouter des produits au panier
- Passer une commande avec informations de livraison

L’objectif du projet est de simuler un site e-commerce spécialisé en dermatologie avec recommandation intelligente de produits selon le type de peau.

---
## ARCHITECTURE 
PROJET/
│
├── index.php
├── auth.php
├── logout.php
├── panier.php
├── products.php
├── diagnostic.php
├── commande.php
├── README.md
│
├── db.php
├── script.js
├── style.css
│
├── adermio.sql
│
├
│── diagnostic_result.php
│──check_email.php
│
├── images/
│   ├── anthelios.jpg
│   ├── antipigment.jpg
│   ├── aquagel.jpg
│   ├── atoderm.jpg
│   ├── brume.jpg
│   ├── cicaplast.jpg
│   ├── cleanance.jpg
│   ├── coldcream.jpg
│   ├── daycream.jpg
│   ├── dermonettoyant.jpg
│   ├── dermopure.jpg
│   ├── eauthermale.jpg
│   ├── effaclar.jpg
│   ├── hyaluron.jpg
│   ├── hydrance.jpg
│   ├── lipikar.jpg
│   ├── mineral89.jpg
│   ├── sensibio.jpg
│   ├── toleriane.jpg
│   └── urearepair.jpg
│

## Objectifs

- Comprendre le développement web full-stack (PHP/MySQL)
- Gérer une base de données relationnelle
- Manipuler les sessions PHP (panier utilisateur)
- Implémenter un système de diagnostic logique
- Créer une interface dynamique et interactive

---

## Technologies utilisées

### Backend :
- PHP (logique serveur)
- MySQL (base de données)
- PDO (connexion sécurisée)

### Frontend :
- HTML5
- CSS3
- JavaScript (AJAX / interactions dynamiques)

### Environnement :
- XAMPP (Apache + MySQL)

---

## Base de données

### Nom : `adermio`

---

### Table : users

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    type_peau VARCHAR(50),
    prix DECIMAL(10,2),
    image VARCHAR(255)
);
CREATE TABLE commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    nom VARCHAR(150),
    adresse VARCHAR(255),
    ville VARCHAR(100),
    telephone VARCHAR(30),
    total DECIMAL(10,2),
    date_commande TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);