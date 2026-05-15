<?php ob_start(); ?>

<section class="hero-detail" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('assets/img/img1.jpg') no-repeat center center/cover; height: 50vh;">
    <div class="container h-100 d-flex align-items-center justify-content-center text-center">
        <div>
            <h6 class="gold-text text-uppercase mb-3" style="letter-spacing: 7px;">Séjour d'Exception</h6>
            <h1 class="display-2 text-white fw-bold">Nos Suites</h1>
            <hr class="border-gold w-25 mx-auto">
        </div>
    </div>
</section>

<section class="py-5 bg-black">
    <div class="container py-5">

        <div class="row align-items-center mb-5 pb-5">
            <div class="col-lg-7">
                <img src="assets/img/img3.jpg" class="img-fluid border-gold shadow-lg" alt="Suite Impériale">
            </div>
            <div class="col-lg-5 ps-lg-5 mt-4 mt-lg-0">
                <h6 class="gold-text">250 m² — Le Sommet du Luxe</h6>
                <h2 class="text-white display-5 mb-3">Suite Impériale</h2>
                <p class="text-white mb-4">L'expérience ultime de l'Imperial Palace. Majordome privé, vue panoramique et volumes monumentaux.</p>
                <h4 class="gold-text mb-4">2 200 € <small class="text-white">/ nuit</small></h4>
                <a href="index.php?page=suite_imperiale" class="btn btn-outline-warning px-4">DÉCOUVRIR LES DÉTAILS</a>
            </div>
        </div>

        <div class="row align-items-center mb-5 pb-5">
            <div class="col-lg-5 pe-lg-5 mt-4 mt-lg-0 order-2 order-lg-1">
                <h6 class="gold-text">120 m² — Élégance Royale</h6>
                <h2 class="text-white display-5 mb-3">Suite Royale</h2>
                <p class="text-white mb-4">Un mélange parfait de mobilier d'époque et de confort moderne. Un balcon privé surplombant la ville.</p>
                <h4 class="gold-text mb-4">1 500 € <small class="text-white">/ nuit</small></h4>
                <a href="index.php?page=suite_royale" class="btn btn-outline-warning px-4">DÉCOUVRIR LES DÉTAILS</a>
            </div>
            <div class="col-lg-7 order-1 order-lg-2">
                <img src="assets/img/img2.jpg" class="img-fluid border-gold shadow-lg" alt="Suite Royale">
            </div>
        </div>

        <div class="row align-items-center mb-5">
            <div class="col-lg-7">
                <img src="assets/img/img4.jpg" class="img-fluid border-gold shadow-lg" alt="Suite Prestige">
            </div>
            <div class="col-lg-5 ps-lg-5 mt-4 mt-lg-0">
                <h6 class="gold-text">85 m² — Sérénité & Design</h6>
                <h2 class="text-white display-5 mb-3">Suite Prestige</h2>
                <p class="text-white mb-4">Un sanctuaire de calme avec vue sur les jardins intérieurs. Le raffinement dans sa forme la plus pure.</p>
                <h4 class="gold-text mb-4">950 € <small class="text-white">/ nuit</small></h4>
                <a href="index.php?page=suite_prestige" class="btn btn-outline-warning px-4">DÉCOUVRIR LES DÉTAILS</a>
            </div>
        </div>

    </div>
</section>

<?php 
$content = ob_get_clean(); 
include 'layout.php'; 
?>