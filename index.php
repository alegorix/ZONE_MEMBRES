<?php
// 1. Démarrer la session pour vérifier si l'utilisateur est connecté
session_start();

// 2. Vérifier si la session 'user_id' existe
if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
    
    // L'utilisateur est connecté : rediriger vers le tableau de bord
    header("Location: dashboard.php");
    exit; // Toujours mettre exit() après une redirection

} else {
    
    // L'utilisateur n'est pas connecté : rediriger vers la page de connexion
    header("Location: login.php");
    exit; // Toujours mettre exit() après une redirection
}

// Rien d'autre ne doit être affiché par ce fichier.
?>