<?php ob_start(); ?>

<section class="py-5 bg-black" style="min-height: 80vh; display: flex; align-items: center;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="p-5 border-gold bg-dark shadow-lg">
                    <div class="text-center mb-4">
                        <h2 class="gold-text text-uppercase" style="letter-spacing: 3px;">Devenir Membre</h2>
                        <p class="text-white-50 small">Rejoignez l'élite de l'Imperial Palace</p>
                    </div>

                    <form action="index.php?page=inscription_traitement" method="POST">
                        <div class="mb-3">
                            <label class="gold-text small fw-bold">NOM</label>
                            <input type="text" name="nom" class="form-control bg-transparent text-white border-gold py-2" required>
                        </div>
                        <div class="mb-3">
                            <label class="gold-text small fw-bold">PRÉNOM</label>
                            <input type="text" name="prenom" class="form-control bg-transparent text-white border-gold py-2" required>
                        </div>
                        <div class="mb-3">
                            <label class="gold-text small fw-bold">ADRESSE EMAIL</label>
                            <input type="email" name="email" class="form-control bg-transparent text-white border-gold py-2" required>
                        </div>
                        <div class="mb-3">
                            <label class="gold-text small fw-bold">MOT DE PASSE</label>
                            <input type="password" name="password" class="form-control bg-transparent text-white border-gold py-2" required>
                        </div>
                        <div class="mb-4">
                            <label class="gold-text small fw-bold">TÉLÉPHONE</label>
                            <input type="tel" name="telephone" class="form-control bg-transparent text-white border-gold py-2">
                        </div>
                        
                        <button type="submit" class="btn btn-gold w-100 py-3 fw-bold">CRÉER MON COMPTE</button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="text-white-50 small">Déjà membre ? <a href="index.php?page=connexion" class="gold-text">Se connecter</a></p>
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