<?php
// 1. Inclure la connexion BDD
require 'db.php';

// 2. Validation simple (vérifier que les champs ne sont pas vides)
if (empty($_POST['username']) || empty($_POST['email']) || empty($_POST['password'])) {
    die("Erreur : Veuillez remplir tous les champs.");
}

// 3. Validation de l'email (format)
if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    die("Erreur : Format d'email invalide.");
}

// 4. SÉCURITÉ : Hachage du mot de passe
// password_hash() utilise Bcrypt (fort) et ajoute un "sel" (salt)
$password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);

// 5. SÉCURITÉ : Insertion avec une requête préparée (anti-injection SQL)
try {
    $stmt = $pdo->prepare(
        "INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)"
    );
    
    // 6. Exécuter la requête en liant les variables
    $stmt->execute([
        $_POST['username'],
        $_POST['email'],
        $password_hash
    ]);

    // 7. Redirection vers la page de connexion avec un message de succès
    header("Location: login.php?status=success_register");
    exit;

} catch (PDOException $e) {
    // 8. Gestion des erreurs
    // Le code 23000 signifie "violation de contrainte d'intégrité" (ex: email unique)
    if ($e->getCode() == 23000) {
        die("Erreur : Cet email est déjà utilisé.");
    } else {
        // Autre erreur
        die("Erreur lors de l'inscription : " . $e->getMessage());
    }
}
?>