<?php
// ============================================
// ajax/check_email.php
// Vérifie si un email est déjà utilisé
// Appelé par fetch() pendant la saisie
// ============================================

header('Content-Type: application/json');

require_once '../db.php';

$email = trim($_POST['email'] ?? '');

if (empty($email)) {
    echo json_encode(['existe' => false]);
    exit;
}

// Chercher l'email dans la base de données (SELECT)
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

// Retourner true si l'email est trouvé, false sinon
echo json_encode(['existe' => (bool)$user]);
?>
