<?php include 'header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="card-title text-center mb-4">Connexion</h2>
                
                <?php
                // Message de succès après inscription
                if (isset($_GET['status']) && $_GET['status'] == 'success_register') {
                    echo '<div class="alert alert-success">Inscription réussie ! Vous pouvez vous connecter.</div>';
                }
                // Message d'erreur
                if (isset($_GET['error']) && $_GET['error'] == 'invalid') {
                    echo '<div class="alert alert-danger">Email ou mot de passe incorrect.</div>';
                }
                ?>

                <form action="handle_login.php" method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Mot de passe</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Se connecter</button>
                </form>
            </div>
             <div class="card-footer text-center">
                <a href="register.php">Pas de compte ? Inscrivez-vous</a>
            </div>
        </div>
    </div>
</div>

</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>