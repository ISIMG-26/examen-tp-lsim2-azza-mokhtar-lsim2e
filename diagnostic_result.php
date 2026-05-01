<?php
// ============================================
// ajax/diagnostic_result.php
// Reçoit les 6 réponses, détermine le type
// de peau par majorité, retourne JSON avec :
//   - type de peau
//   - description médicale
//   - conseils
//   - produits recommandés depuis la BDD
// ============================================

header('Content-Type: application/json');
session_start();

// Sécurité : vérifier que l'utilisateur est connecté
//if (!isset($_SESSION['user_id'])) {
    //echo json_encode(['erreur' => 'Non connecte']);
    //exit;
//}

require_once 'db.php';

// Récupérer les 6 réponses
$reponses = [
    $_POST['q1'] ?? '',
    $_POST['q2'] ?? '',
    $_POST['q3'] ?? '',
    $_POST['q4'] ?? '',
    $_POST['q5'] ?? '',
    $_POST['q6'] ?? '',
];

// Vérifier que toutes les réponses sont présentes
foreach ($reponses as $r) {
    if (empty($r)) {
        echo json_encode(['erreur' => 'Reponses incompletes']);
        exit;
    }
}

// ============================================================
// ALGORITHME : compter les votes pour chaque type de peau
// Le type avec le plus de votes gagne
// ============================================================
$compteur = [];
foreach ($reponses as $r) {
    if (!isset($compteur[$r])) $compteur[$r] = 0;
    $compteur[$r]++;
}

// Trier par nombre de votes décroissant
arsort($compteur);
$type_peau = array_key_first($compteur);
$score_max = $compteur[$type_peau];

// ============================================================
// DESCRIPTIONS MEDICALES PAR TYPE DE PEAU
// ============================================================
$descriptions = [
    'seche' => [
        'label'       => 'Peau Seche (Xerodermie)',
        'description' => 'Votre peau presente une insuffisance de la fonction barriere cutanee et un deficit en sebum. Le film hydrolipidique est altere, entrainant une deshydratation transepidermique elevee (TEWL).',
        'conseils'    => "Conseils dermatologiques :\n- Privilegier les emollients riches en ceramides et acides gras essentiels\n- Eviter les detergents alcalins et les produits alcoolises\n- Appliquer creme matin et soir sur peau legerement humide\n- Proteger du froid et du vent (barriere physique)\n- Boire 1.5L d'eau par jour minimum"
    ],
    'grasse' => [
        'label'       => 'Peau Grasse (Seborrhee)',
        'description' => 'Votre peau produit un exces de sebum lie a une hyperactivite des glandes sebacees. Cela favorise la dilatation des pores, la formation de comedons et le developpement de Cutibacterium acnes.',
        'conseils'    => "Conseils dermatologiques :\n- Utiliser des nettoyants a pH neutre (5.5) sans sur-sechage\n- Privilegier les formulations gel, fluid ou oil-free\n- Ingredients recommandes : niacinamide, acide salicylique, zinc\n- Eviter les produits occlusifs (huiles lourdes, vaseline)\n- Ne pas over-layer les produits — routine minimaliste recommandee"
    ],
    'mixte' => [
        'label'       => 'Peau Mixte (Seborrhee Partielle)',
        'description' => 'Votre peau presente une seborrhee localisee sur la zone T (front, nez, menton) avec une zone U (joues, tempes) normale a seche. Ce profil necessite une approche bicephalique.',
        'conseils'    => "Conseils dermatologiques :\n- Adapter les soins par zone (biphase ou double routine)\n- Zone T : gel matifiant, argile blanche, niacinamide\n- Zone U : creme hydratante legere, hyaluronate de sodium\n- Masques a l'argile uniquement sur la zone T\n- Choisir des bases teint unifiantes pour equilibrer le rendu"
    ],
    'sensible' => [
        'label'       => 'Peau Sensible / Reactive',
        'description' => 'Votre peau presente une hyperreactivite neuro-vasculaire caracterisee par des rougeurs (erytheme), picotements et prurit en reponse a des stimuli physiques, chimiques ou thermiques.',
        'conseils'    => "Conseils dermatologiques :\n- Privilegier les formulations hypoallergeniques et sans parfum\n- Ingredients apaisants : aloe vera, bisabolol, centella asiatica, avenanthramides\n- Eviter les AHA, BHA, retinol en premiere intention\n- Reintroduire les actifs progressivement apres stabilisation\n- Proteger avec SPF 50+ meme en hiver\n- Patch test systematique avant tout nouveau produit"
    ],
    'normale' => [
        'label'       => 'Peau Normale (Euderme)',
        'description' => 'Votre peau presente un equilibre optimal entre production de sebum et hydratation, avec une barriere cutanee integre. Le pH cutane est stable et le microbiome dermique est equilibre.',
        'conseils'    => "Conseils dermatologiques :\n- Maintenir la routine avec une protection solaire quotidienne (SPF 30+)\n- Hydratation reguliere pour preserver l'homeostasie cutanee\n- Introduire progressivement des actifs anti-age (vitamine C, retinol)\n- Eviter le sur-nettoyage qui perturberait l'equilibre seborrheeique\n- Bilan cutane annuel recommande pour detection precoce"
    ],
];

$infos = $descriptions[$type_peau];

// ============================================================
// RECUPERER LES PRODUITS RECOMMANDES DEPUIS LA BASE (SELECT)
// ============================================================
$stmt = $pdo->prepare("SELECT * FROM products WHERE type_peau = ? ORDER BY prix ASC LIMIT 4");
$stmt->execute([$type_peau]);
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ============================================================
// RETOURNER LE RESULTAT EN JSON
// ============================================================
echo json_encode([
    'type'        => $type_peau,
    'label'       => $infos['label'],
    'description' => $infos['description'],
    'conseils'    => $infos['conseils'],
    'votes'       => $compteur,
    'produits'    => $produits,
]);
?>