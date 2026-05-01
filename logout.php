<?php
// logout.php — Deconnexion
session_start();
session_destroy(); // Supprimer toutes les variables de session
header("Location: auth.php");
exit;
?>