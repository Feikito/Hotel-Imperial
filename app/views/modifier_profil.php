<?php
if (session_status() === PHP_SESSION_NONE) session_start();
// Sécurité : Seul un utilisateur connecté peut voir cette page
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?page=connexion');
    exit();
}
ob_start();
?>

<section class="py-5 bg-black text-white" style="margin-top: 100px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 border-gold p-5 bg-dark rounded shadow-lg">
                <h2 class="gold-text text-center mb-4 text-uppercase">Mon Profil Impérial</h2>
                
                <form action="index.php?page=profil_traitement" method="POST" enctype="multipart/form-data">
                    <div class="text-center mb-4">
                        <img src="assets/img/profiles/<?= $_SESSION['user_photo'] ?? 'default_avatar.png' ?>" 
                             alt="Photo de profil" class="rounded-circle border-gold mb-3" style="width: 120px; height: 120px; object-fit: cover;">
                        <input type="file" name="photo_profil" class="form-control bg-transparent text-white border-secondary small">
                    </div>

                    <hr class="border-secondary">

                    <div class="mb-3">
                        <label class="small text-secondary">Nouveau Mot de Passe (laisser vide si inchangé)</label>
                        <input type="password" name="nouveau_password" class="form-control bg-transparent text-white border-gold">
                    </div>

                    <div class="mb-4 text-center">
                        <button type="submit" class="btn btn-gold w-100">SAUVEGARDER LES MODIFICATIONS</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
include 'layout.php';
?>