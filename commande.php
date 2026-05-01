<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['panier']) || empty($_SESSION['panier'])) {
    $_SESSION['error'] = "Panier vide";
    header("Location: panier.php");
    exit;
}

$nom = $_POST['nom'] ?? '';
$adresse = $_POST['adresse'] ?? '';
$ville = $_POST['ville'] ?? '';
$telephone = $_POST['telephone'] ?? '';

$total = 0;

foreach ($_SESSION['panier'] as $p) {
    $total += $p['prix'] * $p['quantite'];
}

// INSÉRER COMMANDE
$stmt = $pdo->prepare("
    INSERT INTO commandes (user_id, nom, adresse, ville, telephone, total)
    VALUES (?, ?, ?, ?, ?, ?)
");

$stmt->execute([
    $_SESSION['user_id'],
    $nom,
    $adresse,
    $ville,
    $telephone,
    $total
]);

// vider panier
$_SESSION['panier'] = [];

// message succès
$_SESSION['success'] = "Commande enregistrée avec succès !";

// redirection
header("Location: panier.php");
exit;
?>