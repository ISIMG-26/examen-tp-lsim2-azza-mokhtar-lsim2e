<?php
// ============================================
// diagnostic.php — Questionnaire dermatologique
// 6 questions medicales professionnelles
// Resultat et filtrage via AJAX (fetch)
// ============================================
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: auth.php"); exit; }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnostic — Adermio</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Styles spécifiques à la page diagnostic */
        .diag-header {
            background: linear-gradient(180deg, var(--blanc) 0%, var(--beige) 100%);
            padding: 50px 40px 30px;
            text-align: center;
        }
        .diag-header .hero-badge { margin-bottom: 16px; }
        .diag-header h1 {
            font-size: 2.2rem;
            color: var(--vert-fonce);
            margin-bottom: 10px;
        }
        .diag-header p {
            font-family: Georgia, serif;
            color: var(--texte-gris);
            max-width: 520px;
            margin: 0 auto;
            line-height: 1.8;
        }

        /* Barre de progression */
        .progress-bar-wrap {
            max-width: 700px;
            margin: 20px auto 0;
            padding: 0 20px;
        }
        .progress-labels {
            display: flex;
            justify-content: space-between;
            font-family: Georgia, serif;
            font-size: 0.78rem;
            color: var(--texte-gris);
            margin-bottom: 6px;
        }
        .progress-track {
            height: 4px;
            background: var(--bordure);
            border-radius: 4px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background: var(--vert-clair);
            border-radius: 4px;
            transition: width 0.4s ease;
            width: 0%;
        }

        /* Contenu formulaire */
        .diag-body {
            max-width: 700px;
            margin: 0 auto;
            padding: 30px 20px 60px;
        }

        /* Numéro de question */
        .q-numero {
            font-family: Georgia, serif;
            font-size: 0.78rem;
            color: var(--vert-clair);
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        /* Carte de question */
        .question-groupe {
            background: var(--blanc);
            border: 1px solid var(--bordure);
            border-radius: 14px;
            padding: 28px;
            margin-bottom: 20px;
            transition: box-shadow 0.2s;
        }
        .question-groupe:focus-within {
            box-shadow: 0 4px 20px rgba(15,61,54,0.1);
            border-color: var(--vert-clair);
        }
        .question-groupe p.q-texte {
            font-size: 1rem;
            color: var(--vert-fonce);
            margin-bottom: 18px;
            line-height: 1.5;
            font-weight: bold;
        }

        /* Options radio sous forme de tuiles */
        .choix-radio { display: flex; flex-direction: column; gap: 8px; }
        .choix-radio label {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-family: Georgia, serif;
            font-size: 0.88rem;
            color: var(--texte);
            cursor: pointer;
            padding: 11px 14px;
            border: 1.5px solid var(--bordure);
            border-radius: 9px;
            transition: all 0.18s;
            line-height: 1.5;
        }
        .choix-radio label:hover {
            border-color: var(--vert-clair);
            background: var(--vert-pale);
        }
        /* Quand la radio est cochée, mettre la tuile en vert */
        .choix-radio input[type="radio"] {
            accent-color: var(--vert-fonce);
            margin-top: 2px;
            flex-shrink: 0;
        }
        .choix-radio label.choisie {
            border-color: var(--vert-fonce);
            background: var(--vert-pale);
            color: var(--vert-fonce);
            font-weight: bold;
        }

        /* Bloc résultat */
        #resultat-zone {
            display: none;
            margin-top: 30px;
        }
        #resultat-zone.visible { display: block; }

        .resultat-card {
            background: var(--vert-fonce);
            color: white;
            border-radius: 16px;
            padding: 35px;
            text-align: center;
            margin-bottom: 30px;
        }
        .resultat-card .res-label {
            font-family: Georgia, serif;
            font-size: 0.78rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.6);
            margin-bottom: 10px;
        }
        .resultat-card h2 {
            font-size: 2rem;
            margin-bottom: 16px;
        }
        .resultat-card p {
            font-family: Georgia, serif;
            font-size: 0.95rem;
            color: rgba(255,255,255,0.85);
            line-height: 1.8;
            max-width: 480px;
            margin: 0 auto 24px;
        }
        .resultat-card .res-conseils {
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 18px;
            font-family: Georgia, serif;
            font-size: 0.88rem;
            color: rgba(255,255,255,0.9);
            text-align: left;
            margin-bottom: 24px;
            line-height: 1.8;
        }

        /* Grille produits recommandés */
        .reco-titre {
            font-size: 1.3rem;
            color: var(--vert-fonce);
            margin-bottom: 20px;
            font-family: Georgia, serif;
        }
        .reco-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 18px;
        }
        .reco-card {
            background: var(--blanc);
            border: 1px solid var(--bordure);
            border-radius: 12px;
            overflow: hidden;
            text-align: center;
            padding-bottom: 16px;
        }
        .reco-card .reco-img {
            height: 120px;
            background: var(--vert-pale);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            font-family: Georgia;
            color: var(--vert-clair);
            margin-bottom: 12px;
        }
        .reco-card h4 {
            font-size: 0.88rem;
            color: var(--vert-fonce);
            padding: 0 12px;
            margin-bottom: 5px;
        }
        .reco-card .reco-prix {
            font-size: 0.9rem;
            font-weight: bold;
            color: var(--vert-clair);
        }

        /* Chargement */
        #chargement-diag {
            text-align: center;
            padding: 30px;
            font-family: Georgia, serif;
            color: var(--texte-gris);
            display: none;
        }
        #chargement-diag.visible { display: block; }

        /* Spinner CSS */
        .spinner {
            width: 36px;
            height: 36px;
            border: 3px solid var(--bordure);
            border-top-color: var(--vert-clair);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin: 0 auto 12px;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
</head>
<body>

<nav>
    <a href="index.php" class="nav-logo"><span>A</span> Adermio</a>
    <ul class="nav-links">
        <li><a href="index.php">Accueil</a></li>
        <li><a href="products.php">Produits</a></li>
        <li><a href="diagnostic.php" class="active">Diagnostic</a></li>
        <li><a href="panier.php">Panier</a></li>
        
       <li>
  <a href="logout.php" class="btn-nav">
    Deconnexion
  </a>
</li>
    </ul>
</nav>

<!-- EN-TETE -->
<div class="diag-header">
    <p class="hero-badge">Evaluation dermatologique</p>
    <h1>Diagnostic cutane</h1>
    <p>
        Repondez aux 6 questions suivantes aussi precisement que possible.
        Ces questions sont basees sur les criteres cliniques utilises en dermatologie.
    </p>
</div>

<!-- BARRE DE PROGRESSION -->
<div class="progress-bar-wrap">
    <div class="progress-labels">
        <span>Question <span id="q-actuelle">0</span> / 6</span>
        <span id="pct-label">0%</span>
    </div>
    <div class="progress-track">
        <div class="progress-fill" id="progress-fill"></div>
    </div>
</div>

<!-- CORPS DU FORMULAIRE -->
<div class="diag-body">
<form id="form-diagnostic">

    <!-- ============================================================
         QUESTION 1 — Sensation generale
         ============================================================ -->
    <div class="question-groupe">
        <p class="q-numero">Question 1 — Seborrhee</p>
        <p class="q-texte">
            Comment decririez-vous la production de sebum de votre peau
            en milieu de journee (sans application de produit) ?
        </p>
        <div class="choix-radio">
            <label>
                <input type="radio" name="q1" value="seche">
                Sensation de tiraillement, peau terne et inconfortable — aucun brillant visible
            </label>
            <label>
                <input type="radio" name="q1" value="grasse">
                Brillance uniforme sur l'ensemble du visage, pores dilates, texture epaisse
            </label>
            <label>
                <input type="radio" name="q1" value="mixte">
                Brillance localisee sur la zone T (front, nez, menton), joues normales ou seches
            </label>
            <label>
                <input type="radio" name="q1" value="sensible">
                Rougeurs diffuses, chaleur, reaction apres exposition au vent ou temperature
            </label>
            <label>
                <input type="radio" name="q1" value="normale">
                Peau confortable, equilibree, sans inconfort ni exces de sebum
            </label>
        </div>
    </div>

    <!-- ============================================================
         QUESTION 2 — Reaction apres nettoyage
         ============================================================ -->
    <div class="question-groupe">
        <p class="q-numero">Question 2 — Tolerance au nettoyage</p>
        <p class="q-texte">
            Apres un nettoyage du visage au gel ou a l'eau, votre peau presente :
        </p>
        <div class="choix-radio">
            <label>
                <input type="radio" name="q2" value="seche">
                Des tiraillements persistants, une desquamation legere, une sensation de "carton"
            </label>
            <label>
                <input type="radio" name="q2" value="grasse">
                Un retour rapide du sebum (moins de 2h), une texture grasse au toucher
            </label>
            <label>
                <input type="radio" name="q2" value="mixte">
                Seche sur les joues, mais le nez et le front redeviennent rapidement brillants
            </label>
            <label>
                <input type="radio" name="q2" value="sensible">
                Des picotements, rougeurs ou echauffements immediatement apres le nettoyage
            </label>
            <label>
                <input type="radio" name="q2" value="normale">
                Une peau douce, apaisee, sans reaction particuliere
            </label>
        </div>
    </div>

    <!-- ============================================================
         QUESTION 3 — Problematiques dermatologiques
         ============================================================ -->
    <div class="question-groupe">
        <p class="q-numero">Question 3 — Problematiques principales</p>
        <p class="q-texte">
            Quelle(s) manifestation(s) cutanee(s) rencontrez-vous le plus frequemment ?
        </p>
        <div class="choix-radio">
            <label>
                <input type="radio" name="q3" value="seche">
                Peau rugueuse, squames, micro-craquelures, sensibilite au froid
            </label>
            <label>
                <input type="radio" name="q3" value="grasse">
                Comedons ouverts (points noirs), papules inflammatoires, hyperkeratose folliculaire
            </label>
            <label>
                <input type="radio" name="q3" value="mixte">
                Zones seches coexistant avec des zones a comedons, desequilibre visible
            </label>
            <label>
                <input type="radio" name="q3" value="sensible">
                Erytheme (rougeurs), prurit (demangeaisons), reactions allergiques frequentes
            </label>
            <label>
                <input type="radio" name="q3" value="normale">
                Peu de problemes — teint uniforme, texture reguliere, pores peu visibles
            </label>
        </div>
    </div>

    <!-- ============================================================
         QUESTION 4 — Reaction aux cosmetiques
         ============================================================ -->
    <div class="question-groupe">
        <p class="q-numero">Question 4 — Tolerance aux cosmetiques</p>
        <p class="q-texte">
            Comment votre peau reagit-elle habituellement lors de l'introduction
            d'un nouveau produit cosmetique (creme, serum, fond de teint) ?
        </p>
        <div class="choix-radio">
            <label>
                <input type="radio" name="q4" value="seche">
                Elle absorbe rapidement les produits, souvent insuffisamment hydratee meme apres application
            </label>
            <label>
                <input type="radio" name="q4" value="grasse">
                Les produits "glissent" ou provoquent une brillance supplementaire — preference pour le gel
            </label>
            <label>
                <input type="radio" name="q4" value="mixte">
                Reaction differente selon les zones — necessite souvent deux produits differents
            </label>
            <label>
                <input type="radio" name="q4" value="sensible">
                Rougeurs, picotements ou eruption cutanee frequente — peau tres reactive aux ingredients
            </label>
            <label>
                <input type="radio" name="q4" value="normale">
                Bonne tolerance, s'adapte facilement a la plupart des formulations
            </label>
        </div>
    </div>

    <!-- ============================================================
         QUESTION 5 — Hydratation et elasticite
         ============================================================ -->
    <div class="question-groupe">
        <p class="q-numero">Question 5 — Hydratation et elasticite</p>
        <p class="q-texte">
            Evaluez le niveau d'hydratation et l'elasticite de votre peau.
            Quand vous pincez doucement la peau de votre joue, que constatez-vous ?
        </p>
        <div class="choix-radio">
            <label>
                <input type="radio" name="q5" value="seche">
                La peau met du temps a reprendre sa forme initiale — manque d'elasticite evident
            </label>
            <label>
                <input type="radio" name="q5" value="grasse">
                La peau revient rapidement, elle est epaisse et peu sensible au toucher
            </label>
            <label>
                <input type="radio" name="q5" value="mixte">
                Bonne elasticite au centre mais peau fine et moins reactive sur les joues
            </label>
            <label>
                <input type="radio" name="q5" value="sensible">
                La peau revient bien mais laisse une trace rouge ou irritee apres le pince
            </label>
            <label>
                <input type="radio" name="q5" value="normale">
                Retour immediat, peau souple, elastique et reguliere
            </label>
        </div>
    </div>

    <!-- ============================================================
         QUESTION 6 — Facteurs declenchants
         ============================================================ -->
    <div class="question-groupe">
        <p class="q-numero">Question 6 — Facteurs environnementaux</p>
        <p class="q-texte">
            Quels facteurs externes aggravent le plus vos problemes cutanes ?
        </p>
        <div class="choix-radio">
            <label>
                <input type="radio" name="q6" value="seche">
                Le froid, le chauffage, l'air climatise, les douches chaudes
            </label>
            <label>
                <input type="radio" name="q6" value="grasse">
                La chaleur, l'humidite, le stress, l'alimentation grasse
            </label>
            <label>
                <input type="radio" name="q6" value="mixte">
                Les changements de saison, les variations de temperature importantes
            </label>
            <label>
                <input type="radio" name="q6" value="sensible">
                Le soleil, le vent, certains tissus, les produits parfumes, le stress
            </label>
            <label>
                <input type="radio" name="q6" value="normale">
                Ma peau s'adapte bien a la plupart des conditions environnementales
            </label>
        </div>
    </div>

    <!-- Message d'erreur si formulaire incomplet -->
    <p id="err-diagnostic" style="color:var(--erreur);font-family:Georgia,serif;font-size:0.9rem;display:none;margin-bottom:14px;padding:12px;background:#fee2e2;border-radius:8px;">
        Veuillez repondre a toutes les questions avant de continuer.
    </p>

    <button type="submit" class="btn-primary" style="font-size:1rem;padding:15px 40px;">
        Analyser mon profil cutane &rarr;
    </button>

</form>

<!-- INDICATEUR DE CHARGEMENT (AJAX) -->
<div id="chargement-diag">
    <div class="spinner"></div>
    Analyse en cours...
</div>

<!-- ============================================================
     ZONE DE RESULTAT (remplie dynamiquement par JavaScript)
     ============================================================ -->
<div id="resultat-zone">

    <!-- Carte résultat principal -->
    <div class="resultat-card">
        <p class="res-label">Votre diagnostic</p>
        <h2 id="res-titre">—</h2>
        <p id="res-description">—</p>
        <div class="res-conseils" id="res-conseils">—</div>
        <a href="products.php" id="res-lien" class="btn-primary" style="display:inline-block;">
            Voir tous les produits adaptes
        </a>
    </div>

    <!-- Produits recommandés -->
    <h3 class="reco-titre">Produits recommandes pour vous</h3>
    <div class="reco-grid" id="reco-grid">
        <!-- Rempli par JavaScript -->
    </div>

    <!-- Recommencer -->
    <div style="text-align:center;margin-top:30px;">
        <button onclick="recommencer()" class="btn-secondary">
            Refaire le diagnostic
        </button>
    </div>
</div>

</div><!-- fin .diag-body -->

<footer>
    <p>&copy; 2025 Adermio — Tous droits reserves.</p>
</footer>
<script src="script.js"></script>
</body>
</html>