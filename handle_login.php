<?php
// Démarrer la session AVANT tout
session_start(); 
require 'db.php'; // Connexion PDO

// 1. Validation
if (empty($_POST['email']) || empty($_POST['password'])) {
    header("Location: login.php?error=empty");
    exit;
}

// 2. SÉCURITÉ : Requête préparée pour trouver l'utilisateur par email
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$_POST['email']]);
$user = $stmt->fetch(); // Récupère l'utilisateur (ou false si non trouvé)

// 3. SÉCURITÉ : Vérification du mot de passe
// password_verify() compare le mot de passe fourni au hachage dans la BDD
if ($user && password_verify($_POST['password'], $user['password_hash'])) {
    
    // Mot de passe correct !
    
    // 4. SÉCURITÉ : Régénérer l'ID de session (anti-fixation)
    session_regenerate_id(true); 

    // 5. Stocker les infos en session
    // Ne jamais stocker le mot de passe ou le hash en session !
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];

    // 6. Rediriger vers la page membre
    header("Location: dashboard.php");
    exit;

} else {
    // 7. Email non trouvé ou mot de passe incorrect
    header("Location: login.php?error=invalid");
    exit;
}
?>