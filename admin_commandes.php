<?php
session_start();
require_once 'db.php';

/* =========================
   (OPTION) sécurité admin
========================= */
// if (!isset($_SESSION['admin'])) {
//     header("Location: auth.php");
//     exit;
// }

/* =========================
   récupérer commandes
========================= */
$stmt = $pdo->query("SELECT * FROM commandes ORDER BY id DESC");
$commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Admin - Commandes</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h1 style="text-align:center;">🧾 Gestion des commandes</h1>

<div class="admin-container">

<?php foreach ($commandes as $c) : ?>

<div class="commande-card">

    <h3>Commande #<?= $c['id'] ?></h3>

    <p><b>Nom :</b> <?= htmlspecialchars($c['nom']) ?></p>
    <p><b>Adresse :</b> <?= htmlspecialchars($c['adresse']) ?></p>
    <p><b>Ville :</b> <?= htmlspecialchars($c['ville']) ?></p>
    <p><b>Téléphone :</b> <?= htmlspecialchars($c['telephone']) ?></p>
    <p><b>Total :</b> <?= number_format($c['total'],2) ?> €</p>

    <p>
        <b>Statut :</b>
        <span class="statut"><?= $c['statut'] ?></span>
    </p>

    <!-- FORM UPDATE STATUT -->
    <form method="POST" action="update_statut.php">

        <input type="hidden" name="id" value="<?= $c['id'] ?>">

        <select name="statut">
            <option value="en cours">En cours</option>
            <option value="en preparation">En préparation</option>
            <option value="expediee">Expédiée</option>
            <option value="livree">Livrée</option>
        </select>

        <button type="submit">Mettre à jour</button>
    </form>

</div>

<?php endforeach; ?>

</div>

</body>
</html>