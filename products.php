<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: auth.php"); exit; }
require_once 'db.php';

// Récupérer tous les produits (SELECT)
$produits = $pdo->query("SELECT * FROM products ORDER BY type_peau, name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits — Adermio</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="index.php" class="nav-logo"><span>A</span> Adermio</a>
    <ul class="nav-links">
        <li><a href="index.php">Accueil</a></li>
        <li><a href="products.php" class="active">Produits</a></li>
        <li><a href="diagnostic.php">Diagnostic</a></li>
        <li><a href="panier.php">Panier</a></li>
        <li>
  <a href="logout.php" class="btn-nav">
    Deconnexion
  </a>
</li>
    </ul>
</nav>

<section class="products-section">
    <div class="products-header">
        <h1>Nos produits</h1>
        <div class="filter-bar">
            <button class="filter-btn actif" data-filtre="tous">Tous</button>
            <button class="filter-btn" data-filtre="seche">Peau seche</button>
            <button class="filter-btn" data-filtre="grasse">Peau grasse</button>
            <button class="filter-btn" data-filtre="mixte">Peau mixte</button>
            <button class="filter-btn" data-filtre="sensible">Peau sensible</button>
            <button class="filter-btn" data-filtre="normale">Peau normale</button>
        </div>
    </div>

    <div class="products-grid" id="grille-produits">
        <?php foreach ($produits as $p):
            $icones = ['seche'=>'H','grasse'=>'M','mixte'=>'E','sensible'=>'S','normale'=>'N'];
            $icone  = $icones[$p['type_peau']] ?? '?';
        ?>
        <div class="product-card" data-type="<?= htmlspecialchars($p['type_peau']) ?>">
            <div class="product-img">
                <?php if (file_exists('images/' . $p['image'])): ?>
                    <img src="images/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                <?php else: ?>
                    <span style="font-size:2rem;font-family:Georgia;color:var(--vert-clair);font-weight:bold;"><?= $icone ?></span>
                <?php endif; ?>
            </div>
            <div class="product-info">
                <span class="badge-peau">Peau <?= htmlspecialchars($p['type_peau']) ?></span>
                <h3><?= htmlspecialchars($p['name']) ?></h3>
                <p><?= htmlspecialchars($p['description']) ?></p>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span class="product-prix"><?= number_format($p['prix'], 2) ?> EUR</span>
                    <form method="POST" action="panier.php">
    <input type="hidden" name="action" value="ajouter">
    <input type="hidden" name="produit_id" value="<?= $p['id'] ?>">
    <button class="btn-primary" style="padding:8px 16px;font-size:0.8rem;">
        Ajouter
    </button>
</form>
                    
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <p id="msg-vide" class="cache" style="text-align:center;color:var(--texte-gris);font-family:Georgia,serif;margin-top:40px;">
        Aucun produit trouve pour ce type de peau.
    </p>
    
</section>

<footer>
    <p>&copy; 2025 Adermio — Tous droits reserves.</p>
</footer>
<script src="script.js"></script>
</body>
</html>