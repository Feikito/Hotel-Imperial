<?php 
// --- DÉBUT DE LA CAPTURE DU CONTENU ---
ob_start(); 
?>

<section class="hero-detail" style="background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('assets/img/img2.jpg') no-repeat center center/cover; height: 80vh;">
    <div class="container h-100 d-flex align-items-center">
        <div class="bg-dark-transparent p-5 border-start border-gold">
            <h6 class="gold-text text-uppercase mb-2" style="letter-spacing: 5px;">L'Excellence Absolue</h6>
            <h1 class="display-1 text-white fw-bold">Suite Royale</h1>
            <p class="text-white fs-4">Le luxe dans ses moindres détails.</p>
        </div>
    </div>
</section>

<section class="py-0 bg-black overflow-hidden">
    <div class="row g-0">
        <div class="col-lg-6 d-flex align-items-center p-5 order-2 order-lg-1">
            <div class="p-md-5">
                <h2 class="gold-text mb-4 display-5">Un Séjour de Majesté</h2>
                <hr class="border-gold w-25 mb-4">
                <p class="text-white lead mb-4">
                    La Suite Royale est notre plus bel écrin. Située au cœur du Palace, elle offre une expérience de vie inégalée avec son mobilier d'époque et ses tissus de soie.
                </p>
                
                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <h5 class="gold-text"><i class="fas fa-expand-arrows-alt me-2"></i> 120 m²</h5>
                        <p class="text-white small">Un espace de vie spacieux et aéré.</p>
                    </div>
                    <div class="col-md-6">
                        <h5 class="gold-text"><i class="fas fa- concierge-bell me-2"></i> Majordome</h5>
                        <p class="text-white small">Service privé disponible 24h/24.</p>
                    </div>
                    <div class="col-md-6">
                        <h5 class="gold-text"><i class="fas fa-cocktail me-2"></i> Bar Privé</h5>
                        <p class="text-white small">Une sélection de crus d'exception.</p>
                    </div>
                    <div class="col-md-6">
                        <h5 class="gold-text"><i class="fas fa-bath me-2"></i> Marbre</h5>
                        <p class="text-white small">Salle de bain en marbre de Carrare.</p>
                    </div>
                </div>

                <a href="index.php?page=booking" class="btn btn-gold btn-lg px-5">RÉSERVER À 1 500 € / NUIT</a>
            </div>
        </div>

        <div class="col-lg-6 order-1 order-lg-2">
            <div class="h-100" style="background: url('assets/img/img2.jpg') no-repeat center center/cover; min-height: 600px;">
                </div>
        </div>
    </div>
</section>

<?php 
// --- RÉCUPÉRATION ET INJECTION ---
$content = ob_get_clean(); 
include 'layout.php'; 
?>