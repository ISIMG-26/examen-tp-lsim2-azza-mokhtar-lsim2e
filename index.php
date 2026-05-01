<?php
// ============================================
// index.php — Page d'accueil
// Accessible UNIQUEMENT si connecte
// ============================================
session_start();

// Si PAS connecte → rediriger vers login
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

$prenom = htmlspecialchars($_SESSION['user_name']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adermio — Accueil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="index.php" class="nav-logo">
        <span>A</span>
        Adermio
    </a>
    <ul class="nav-links">
        <li><a href="index.php" class="active">Accueil</a></li>
        <li><a href="products.php">Produits</a></li>
        <li><a href="diagnostic.php">Diagnostic</a></li>
        <li><a href="panier.php">Panier</a></li>
       
        <!-- Afficher le nom + lien deconnexion -->
        <li style="font-family:Georgia,serif;font-size:0.85rem;color:var(--texte-gris);">
            Bonjour, <?= $prenom ?>
        </li>
       <li>
  <a href="logout.php" class="btn-nav"
    >
    Deconnexion
  </a>
</li>
    </ul>
</nav>

<header class="hero">
    <p class="hero-badge">Technologie d'analyse cutanee</p>
    <h1>
        Ne doutez plus<br>
        de votre peau.<br>
        <em>Comprenez-la.</em>
    </h1>
    <p class="hero-desc">
        L'acne est complexe, son diagnostic ne devrait pas l'etre.
        Une analyse d'expert, instantanee et privee,
        propulsee par l'intelligence artificielle.
    </p>
    <div class="hero-buttons">
        <a href="diagnostic.php" class="btn-primary">Commencer l'analyse</a>
        <a href="products.php" class="btn-secondary">Voir les produits</a>
    </div>
</header>

<section class="features">
    <h2>Pourquoi choisir Adermio ?</h2>
    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon" style="font-size:1.2rem;font-family:Georgia;">Dx</div>
            <h3>Diagnostic medical</h3>
            <p>Questions dermatologiques precises pour identifier votre type de peau et vos problematiques.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="font-size:1.2rem;font-family:Georgia;">Rx</div>
            <h3>Produits adaptes</h3>
            <p>Soins selectionnes et filtres automatiquement selon votre profil cutane.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="font-size:1.2rem;font-family:Georgia;">Px</div>
            <h3>100% médicale</h3>
            <p>Formules douces, sans ingredients agressifs, pour une peau en sante durable.</p>
        </div>
    </div>
</section>

<section style="padding:60px 40px;text-align:center;background:var(--blanc);">
    <h2 style="font-size:1.8rem;color:var(--vert-fonce);margin-bottom:12px;">
        Pret(e) a decouvrir votre type de peau ?
    </h2>
    <p style="font-family:Georgia,serif;color:var(--texte-gris);margin-bottom:28px;max-width:480px;margin-left:auto;margin-right:auto;">
        Repondez a notre questionnaire dermatologique et recevez
        vos recommandations personnalisees en moins de 2 minutes.
    </p>
    <a href="diagnostic.php" class="btn-primary">Faire mon diagnostic</a>
</section>

<footer>
    <p>&copy; 2025 Adermio — Tous droits reserves.</p>
    <p style="margin-top:8px;">
        <a href="index.php">Accueil</a> &nbsp;|&nbsp;
        <a href="products.php">Produits</a> &nbsp;|&nbsp;
        <a href="diagnostic.php">Diagnostic</a>
    </p>
</footer>

<script src="script.js"></script>
</body>
</html>