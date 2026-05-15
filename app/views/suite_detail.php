<?php ob_start(); ?>

<section class="hero-detail" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('assets/img/img2.jpg') no-repeat center center/cover; height: 70vh;">
    <div class="container h-100 d-flex align-items-end pb-5">
        <div>
            <h6 class="gold-text text-uppercase mb-2" style="letter-spacing: 5px;">Hébergement d'Exception</h6>
            <h1 class="display-3 text-white fw-bold">Suite Royale</h1>
            <hr class="border-gold w-25">
        </div>
    </div>
</section>

<section class="py-5 bg-black">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-7 text-white">
                <h2 class="gold-text mb-4">Le Sommet du Luxe</h2>
                <p class="lead">Découvrez une atmosphère unique où chaque meuble a été choisi pour son histoire et son élégance. La Suite Royale offre une vue imprenable sur les jardins suspendus du Palace.</p>
                <p>D'une superficie de 120m², elle dispose d'un salon privé, d'une salle de bain en marbre de Carrare et d'une technologie de pointe pour votre confort absolu.</p>
                
                <div class="row mt-5">
                    <div class="col-6 mb-3"><i class="fas fa-bed gold-text me-2"></i> Lit King Size</div>
                    <div class="col-6 mb-3"><i class="fas fa-wifi gold-text me-2"></i> Wi-Fi Haute Vitesse</div>
                    <div class="col-6 mb-3"><i class="fas fa-user-tie gold-text me-2"></i> Majordome 24h/24</div>
                    <div class="col-6 mb-3"><i class="fas fa-utensils gold-text me-2"></i> Petit-déjeuner inclus</div>
                </div>
            </div>
            
            <div class="col-lg-5">
                <div class="p-4 border-gold bg-dark text-center">
                    <h4 class="gold-text mb-3">À partir de 1 500 €</h4>
                    <p class="text-white">Par nuit</p>
                    <hr class="border-gold w-50 mx-auto">
                    <a href="index.php?page=booking" class="btn btn-gold w-100 py-3 mt-3">RÉSERVER CETTE SUITE</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php 
$content = ob_get_clean(); 
include 'layout.php'; 
?>