<?php
session_start();


if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

require_once 'db.php';

if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

/* ===============================
   GESTION ACTIONS PANIER
================================ */

if (isset($_POST['action'])) {

    $action = $_POST['action'];
    $id = intval($_POST['produit_id'] ?? 0);

    /* =========================
       AJOUT PRODUIT
    ========================= */
    if ($action === 'ajouter') {

        $stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
        $stmt->execute([$id]);
        $produit = $stmt->fetch();

        if ($produit) {

            if (isset($_SESSION['panier'][$id])) {
                $_SESSION['panier'][$id]['quantite']++;
            } else {
                $_SESSION['panier'][$id] = [
                    'id' => $produit['id'],
                    'name' => $produit['name'],
                    'prix' => $produit['prix'],
                    'image' => $produit['image'],
                    'quantite' => 1
                ];
            }
        }
    }

    /* =========================
       SUPPRIMER PRODUIT
    ========================= */
    if ($action === 'supprimer') {
        unset($_SESSION['panier'][$id]);
    }

    /* =========================
       + QUANTITÉ
    ========================= */
    if ($action === 'plus') {

        if (isset($_SESSION['panier'][$id])) {
            $_SESSION['panier'][$id]['quantite']++;
        }
    }

    /* =========================
       - QUANTITÉ
    ========================= */
    if ($action === 'minus') {

        if (isset($_SESSION['panier'][$id])) {
            $_SESSION['panier'][$id]['quantite']--;

            if ($_SESSION['panier'][$id]['quantite'] <= 0) {
                unset($_SESSION['panier'][$id]);
            }
        }
    }

    header("Location: panier.php");
    exit;
}

/* ===============================
   CALCUL TOTAL
================================ */

$panier = $_SESSION['panier'];
$total = 0;

foreach ($panier as $p) {

    if (isset($p['prix'], $p['quantite'])) {
        $total += $p['prix'] * $p['quantite'];
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Panier — Adermio</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<nav class="navbar">
<a href="index.php" class="nav-logo"><span>A</span> Adermio</a>

<ul class="nav-links">
<li><a href="index.php">Accueil</a></li>
<li><a href="products.php">Produits</a></li>
<li><a href="diagnostic.php">Diagnostic</a></li>
<li><a href="panier.php" class="active">Panier</a></li>
<li><a href="logout.php" class="btn-nav">Déconnexion</a></li>
</ul>
</nav>

<section class="panier-section">

<h1 class="panier-title">Mon panier</h1>
<?php if (isset($_SESSION['success'])) : ?>
    <div class="notif-success">
        <?= $_SESSION['success']; ?>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (empty($panier)) : ?>

<div class="panier-vide">
    <p>Votre panier est vide.</p>
    <a href="products.php" class="btn-primary">Voir les produits</a>
</div>

<?php else : ?>

<div class="panier-layout">

    <!-- ARTICLES -->
    <div class="panier-articles">

        <?php foreach ($panier as $p) : ?>

        <div class="article-carte">

            <!-- IMAGE -->
            <div class="article-img">
                <img src="images/<?= htmlspecialchars($p['image']) ?>" alt="">
            </div>

            <!-- INFOS -->
            <div class="article-info">
<h3 class="article-nom">
    <?= htmlspecialchars($p['name'] ?? 'Produit inconnu') ?>
</h3>

                <!-- QUANTITÉ -->
                <form method="POST" class="article-quantite">

                    <input type="hidden" name="produit_id" value="<?= $p['id'] ?>">

                    <button type="submit" name="action" value="minus" class="btn-qte">-</button>

                    <input class="qte-valeur"
                           type="number"
                           value="<?= $p['quantite'] ?>"
                           readonly>

                    <button type="submit" name="action" value="plus" class="btn-qte">+</button>

                </form>

            </div>

            <!-- PRIX -->
            <div class="article-prix-zone">
                <span class="article-prix-total">
                    <?= number_format($p['prix'] * $p['quantite'],2) ?> €
                </span>
            </div>

            <!-- SUPPRIMER -->
            <form method="POST">
                <input type="hidden" name="action" value="supprimer">
                <input type="hidden" name="produit_id" value="<?= $p['id'] ?>">
                <button class="btn-supprimer">✕</button>
            </form>

        </div>

        <?php endforeach; ?>

    </div>

    <!-- RESUME -->
    <div class="panier-resume-box">

        <h3 class="resume-titre">Résumé commande</h3>

        <div class="resume-ligne">
            <span>Produits</span>
            <span><?= count($panier) ?></span>
        </div>

        <div class="resume-separateur"></div>

        <div class="resume-total">
            Total : <?= number_format($total,2) ?> €
        </div>

        <div class="msg-livraison">
            Livraison gratuite à partir de 100 €
        </div>

        <button type="button" class="btn-commander" onclick="ouvrirModal()">
    Commander
</button>

        <a href="products.php" class="lien-continuer">
            Continuer mes achats
        </a>

    </div>

</div>

<?php endif; ?>

</section>
<!-- MODAL COMMANDE -->
<div id="checkoutModal" class="modal-cache">

    <div class="modal-content">

        <h2>Finaliser la commande</h2>

        <form method="POST" action="commande.php">

            <label>Nom complet</label>
            <input type="text" name="nom" required>

            <label>Adresse</label>
            <input type="text" name="adresse" required>

            <label>Ville</label>
            <input type="text" name="ville" required>

            <label>Téléphone</label>
            <input type="text" name="telephone" required>

            <button type="submit" class="btn-commander">
                Confirmer la commande
            </button>

        </form>

        <button onclick="fermerModal()" class="btn-close">
            Fermer
        </button>

    </div>

</div>

<footer>
<p>&copy; 2025 Adermio — Tous droits réservés.</p>
</footer>
<script>
function ouvrirModal() {
    document.getElementById("checkoutModal").style.display = "flex";
}

function fermerModal() {
    document.getElementById("checkoutModal").style.display = "none";
}

// option : fermer si clic dehors
document.addEventListener("click", function(e) {
    let modal = document.getElementById("checkoutModal");

    if (e.target === modal) {
        modal.style.display = "none";
    }
});
</script>

</body>
</html>