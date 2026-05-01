<?php
// ============================================
// db.php — Connexion à la base de données
// Ce fichier est inclus dans toutes les pages
// qui ont besoin de la base de données.
// ============================================

// Paramètres de connexion
$host     = "localhost";   // Serveur (toujours localhost avec XAMPP)
$dbname   = "adermio";     // Nom de la base de données
$username = "root";        // Utilisateur par défaut de XAMPP
$password = "";            // Mot de passe vide par défaut sur XAMPP

// Connexion avec PDO (plus sécurisé que mysqli)
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);

    // Afficher les erreurs clairement (utile pendant le développement)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // Si la connexion échoue, afficher le message d'erreur
    die("Erreur de connexion : " . $e->getMessage());
}
?>
