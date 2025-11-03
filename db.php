<?php
// db.php
// Configurez vos paramètres de base de données
$host = 'localhost'; // ou 'serveur sql'
$db   = 'zone_membres'; // Le nom de la BDD créée
$user = 'root'; // Votre utilisateur BDD
$pass = 'root'; // Votre mot de passe BDD
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    // L'option la plus importante pour la sécurité et le débogage
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    // Récupère les résultats en tableaux associatifs
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    // Désactive l'émulation des requêtes préparées (pour la sécurité)
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // En cas d'erreur de connexion, on affiche un message et on arrête tout
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>