<?php
// ============================================
// auth.php — PAGE D'ENTREE DU SITE
// Si deja connecte → rediriger vers index.php
// ============================================
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

require_once 'db.php';

$msg_connexion   = "";
$msg_inscription = "";
$type_msg_conn   = "";
$type_msg_inscr  = "";
$onglet_actif    = "connexion";

// ===== INSCRIPTION =====
if (isset($_POST['action']) && $_POST['action'] === 'inscription') {
    $onglet_actif = "inscription";
    $nom   = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email_inscr'] ?? '');
    $mdp   = $_POST['mdp_inscr'] ?? '';

    if (empty($nom) || empty($email) || empty($mdp)) {
        $msg_inscription = "Tous les champs sont obligatoires.";
        $type_msg_inscr  = "erreur";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg_inscription = "L'adresse email n'est pas valide.";
        $type_msg_inscr  = "erreur";
    } elseif (strlen($mdp) < 6) {
        $msg_inscription = "Le mot de passe doit contenir au moins 6 caracteres.";
        $type_msg_inscr  = "erreur";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $msg_inscription = "Cet email est deja associe a un compte.";
            $type_msg_inscr  = "erreur";
        } else {
            $mdp_chiffre = password_hash($mdp, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$nom, $email, $mdp_chiffre]);
            $msg_inscription = "Compte cree avec succes ! Connectez-vous.";
            $type_msg_inscr  = "succes";
            $onglet_actif    = "connexion";
        }
    }
}

// ===== CONNEXION =====
if (isset($_POST['action']) && $_POST['action'] === 'connexion') {
    $email = trim($_POST['email_conn'] ?? '');
    $mdp   = $_POST['mdp_conn'] ?? '';

    if (empty($email) || empty($mdp)) {
        $msg_connexion = "Veuillez remplir tous les champs.";
        $type_msg_conn = "erreur";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($mdp, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: index.php");
            exit;
        } else {
            $msg_connexion = "Email ou mot de passe incorrect.";
            $type_msg_conn = "erreur";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adermio — Connexion</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { margin: 0; }
        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }
        /* Panneau gauche : marque */
        .login-brand {
            flex: 1;
            background: linear-gradient(155deg, #0a2e28 0%, #0f3d36 50%, #1a5c52 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 70px 60px;
            color: white;
            position: relative;
            overflow: hidden;
        }
        /* Cercle décoratif en fond */
        .login-brand::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 50%;
            bottom: -100px;
            right: -100px;
        }
        .login-brand::after {
            content: '';
            position: absolute;
            width: 250px;
            height: 250px;
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 50%;
            bottom: -30px;
            right: -30px;
        }
        .brand-logo {
            font-size: 1.5rem;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 70px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-family: Georgia, serif;
        }
        .brand-logo-icon {
            width: 40px;
            height: 40px;
            border: 1.5px solid rgba(255,255,255,0.4);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }
        .login-brand h1 {
            font-size: 2.6rem;
            line-height: 1.25;
            margin-bottom: 22px;
            max-width: 360px;
            font-family: Georgia, serif;
        }
        .login-brand h1 em {
            font-style: italic;
            color: rgba(255,255,255,0.6);
        }
        .login-brand > p {
            font-family: Georgia, serif;
            font-size: 0.95rem;
            color: rgba(255,255,255,0.7);
            line-height: 1.8;
            max-width: 320px;
            margin-bottom: 50px;
        }
        .login-points { display: flex; flex-direction: column; gap: 16px; }
        .login-point {
            display: flex;
            align-items: center;
            gap: 14px;
            font-family: Georgia, serif;
            font-size: 0.88rem;
            color: rgba(255,255,255,0.8);
        }
        .login-point-dot {
            width: 7px; height: 7px;
            background: rgba(255,255,255,0.4);
            border-radius: 50%;
            flex-shrink: 0;
        }
        /* Panneau droit : formulaire */
        .login-form-panel {
            width: 480px;
            background: var(--beige);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px 45px;
        }
        .login-form-box { width: 100%; }
        @media (max-width: 800px) {
            .login-page { flex-direction: column; }
            .login-brand { padding: 40px 30px; flex: none; min-height: 280px; }
            .login-brand h1 { font-size: 1.8rem; }
            .login-form-panel { width: 100%; padding: 35px 25px; }
        }
    </style>
</head>
<body>
<div class="login-page">

    <!-- PANNEAU GAUCHE -->
    <div class="login-brand">
        <div class="brand-logo">
            <div class="brand-logo-icon">A</div>
            Adermio
        </div>
        <h1>Votre peau merite une attention <em>experte.</em></h1>
        <p>
            Diagnostic cutane professionnel fonde sur des criteres
            dermatologiques. Recommandations precises et personnalisees,
            disponibles en quelques minutes.
        </p>
        <div class="login-points">
            <div class="login-point">
                <div class="login-point-dot"></div>
                Questions medicales certifiees
            </div>
            <div class="login-point">
                <div class="login-point-dot"></div>
                Produits selectionnes par type de peau
            </div>
            <div class="login-point">
                <div class="login-point-dot"></div>
                Resultats instantanes et confidentiels
            </div>
        </div>
    </div>

    <!-- PANNEAU DROIT -->
    <div class="login-form-panel">
        <div class="login-form-box">

            <div class="auth-tabs">
                <div class="auth-tab <?= $onglet_actif === 'connexion' ? 'active' : '' ?>"
                     id="tab-conn" onclick="afficherOnglet('connexion')">Connexion</div>
                <div class="auth-tab <?= $onglet_actif === 'inscription' ? 'active' : '' ?>"
                     id="tab-inscr" onclick="afficherOnglet('inscription')">Inscription</div>
            </div>

            <!-- CONNEXION -->
            <div id="form-connexion" <?= $onglet_actif === 'inscription' ? 'class="cache"' : '' ?>>
                <h2 style="font-size:1.5rem;color:var(--vert-fonce);margin-bottom:5px;">Bon retour</h2>
                <p style="font-size:0.85rem;color:var(--texte-gris);font-family:Georgia,serif;margin-bottom:22px;">
                    Connectez-vous pour acceder a votre espace.
                </p>

                <?php if ($msg_connexion): ?>
                    <div class="msg-general <?= $type_msg_conn ?>"><?= htmlspecialchars($msg_connexion) ?></div>
                <?php endif; ?>
                <?php if ($type_msg_inscr === 'succes'): ?>
                    <div class="msg-general succes"><?= htmlspecialchars($msg_inscription) ?></div>
                <?php endif; ?>

                <form method="POST" action="auth.php" id="form-conn" novalidate>
                    <input type="hidden" name="action" value="connexion">
                    <div class="form-group">
                        <label for="email_conn">Adresse email</label>
                        <input type="email" id="email_conn" name="email_conn" placeholder="vous@exemple.com"
                               value="<?= htmlspecialchars($_POST['email_conn'] ?? '') ?>">
                        <span class="msg-erreur" id="err-email-conn">Entrez un email valide.</span>
                    </div>
                    <div class="form-group">
                        <label for="mdp_conn">Mot de passe</label>
                        <input type="password" id="mdp_conn" name="mdp_conn" placeholder="Votre mot de passe">
                        <span class="msg-erreur" id="err-mdp-conn">Le mot de passe est requis.</span>
                    </div>
                    <button type="submit" class="btn-form">Se connecter &rarr;</button>
                </form>

                <!-- Compte de test mis en evidence -->
                <div style="margin-top:20px;padding:14px;background:#f0faf8;border:1px dashed var(--vert-clair);border-radius:8px;">
                    <p style="font-family:Georgia,serif;font-size:0.8rem;color:var(--vert-fonce);margin-bottom:4px;font-weight:bold;">
                        Compte de test :
                    </p>
                    <p style="font-family:Georgia,serif;font-size:0.8rem;color:var(--texte-gris);">
                        Email : <strong>test@adermio.com</strong><br>
                        Mot de passe : <strong>test123</strong>
                    </p>
                </div>
            </div>

            <!-- INSCRIPTION -->
            <div id="form-inscription" <?= $onglet_actif === 'connexion' ? 'class="cache"' : '' ?>>
                <h2 style="font-size:1.5rem;color:var(--vert-fonce);margin-bottom:5px;">Creer un compte</h2>
                <p style="font-size:0.85rem;color:var(--texte-gris);font-family:Georgia,serif;margin-bottom:22px;">
                    Gratuit, sans engagement.
                </p>

                <?php if ($msg_inscription && $type_msg_inscr === 'erreur'): ?>
                    <div class="msg-general erreur"><?= htmlspecialchars($msg_inscription) ?></div>
                <?php endif; ?>

                <form method="POST" action="auth.php" id="form-inscr" novalidate>
                    <input type="hidden" name="action" value="inscription">
                    <div class="form-group">
                        <label for="nom">Nom complet</label>
                        <input type="text" id="nom" name="nom" placeholder="Votre nom"
                               value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
                        <span class="msg-erreur" id="err-nom">Le nom est requis.</span>
                    </div>
                    <div class="form-group">
                        <label for="email_inscr">Adresse email</label>
                        <input type="email" id="email_inscr" name="email_inscr" placeholder="vous@exemple.com"
                               value="<?= htmlspecialchars($_POST['email_inscr'] ?? '') ?>">
                        <span class="msg-erreur" id="err-email-inscr">Entrez un email valide.</span>
                        <span class="msg-erreur" id="err-email-existe"></span>
                    </div>
                    <div class="form-group">
                        <label for="mdp_inscr">Mot de passe</label>
                        <input type="password" id="mdp_inscr" name="mdp_inscr" placeholder="Minimum 6 caracteres">
                        <span class="msg-erreur" id="err-mdp-inscr">Minimum 6 caracteres requis.</span>
                    </div>
                    <button type="submit" class="btn-form">Creer mon compte &rarr;</button>
                </form>
            </div>

        </div>
    </div>
</div>
<script src="script.js"></script>
</body>
</html>