<?php
require_once 'db.php';

if (isset($_POST['id']) && isset($_POST['statut'])) {

    $id = intval($_POST['id']);
    $statut = $_POST['statut'];

    $stmt = $pdo->prepare("
        UPDATE commandes 
        SET statut = ?
        WHERE id = ?
    ");

    $stmt->execute([$statut, $id]);
}

header("Location: admin_commandes.php");
exit;
?>