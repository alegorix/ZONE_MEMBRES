<?php
include 'header.php'; // Inclut session_start() et la nav

// 1. SÉCURITÉ : Vérification de la session
// Si 'user_id' n'existe pas dans la session, l'utilisateur n'est pas connecté.
if (!isset($_SESSION['user_id'])) {
    // Rediriger vers la page de connexion
    header("Location: login.php");
    exit; // Toujours 'exit' après une redirection
}

// Si on arrive ici, l'utilisateur EST connecté.
?>

<div class="p-5 mb-4 bg-white rounded-3 shadow-sm">
    <div class="container-fluid py-5">
        
        <h1 class="display-5 fw-bold">
            Bienvenue, <?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?> !
        </h1>

        <p class="col-md-8 fs-4">Ceci est votre espace membre sécurisé.</p>
        <p>Votre ID utilisateur est : <?php echo $_SESSION['user_id']; ?></p>
        
        <a href="logout.php" class="btn btn-danger btn-lg">Se déconnecter</a>
    </div>
</div>

</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>