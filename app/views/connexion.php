<?php ob_start(); ?>

<section class="py-5 bg-black" style="min-height: 80vh; display: flex; align-items: center;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="p-5 border-gold bg-dark shadow-lg">
                    <div class="text-center mb-4">
                        <h2 class="gold-text text-uppercase" style="letter-spacing: 3px;">Connexion</h2>
                        <p class="text-white-50 small">Accédez à votre espace membre</p>
                    </div>

                    <?php if (isset($_GET['success'])): ?>
                        <div class="alert alert-success bg-gold text-dark border-0 small text-center">Compte créé ! Connectez-vous.</div>
                    <?php endif; ?>

                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger bg-danger text-white border-0 small text-center">Identifiants incorrects.</div>
                    <?php endif; ?>

                    <form action="index.php?page=connexion_traitement" method="POST">
                        <div class="mb-3">
                            <label class="gold-text small fw-bold text-uppercase">Email</label>
                            <input type="email" name="email" class="form-control bg-transparent text-white border-gold py-2" required>
                        </div>
                        <div class="mb-4">
                            <label class="gold-text small fw-bold text-uppercase">Mot de passe</label>
                            <input type="password" name="password" class="form-control bg-transparent text-white border-gold py-2" required>
                        </div>
                        
                        <button type="submit" class="btn btn-gold w-100 py-3 fw-bold">SE CONNECTER</button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="text-white-50 small">Nouveau client ? <a href="index.php?page=inscription" class="gold-text">Créer un compte</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php 
$content = ob_get_clean(); 
include 'layout.php'; 
?>