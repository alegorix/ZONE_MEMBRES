<?php
session_start(); // Démarrer la session pour pouvoir y accéder

// 1. Vider toutes les variables de session
$_SESSION = [];

// 2. Détruire la session
session_destroy();

// 3. Rediriger vers la page de connexion
header("Location: login.php");
exit;
?>