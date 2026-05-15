<?php ob_start(); ?>

<section class="hero-detail" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('assets/img/img1.jpg') no-repeat center center/cover; height: 50vh;">
    <div class="container h-100 d-flex align-items-center justify-content-center text-center">
        <div>
            <h6 class="gold-text text-uppercase mb-3" style="letter-spacing: 7px;">L'Excellence depuis 1920</h6>
            <h1 class="display-3 text-white fw-bold">À Propos de Nous</h1>
            <hr class="border-gold w-25 mx-auto">
        </div>
    </div>
</section>

<section class="py-5 bg-black text-white">
    <div class="container py-5">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h2 class="gold-text mb-4">Notre Héritage</h2>
                <p class="lead mb-4">L'Imperial Palace est bien plus qu'un établissement de luxe ; c'est un symbole de l'élégance française qui traverse les âges.</p>
                <p class="text-white-50">
                    Fondé au cœur d'une époque de splendeur, notre établissement a été conçu pour offrir une expérience hors du temps. 
                    Chaque pierre de notre édifice raconte une histoire de passion, de service et de dévotion à l'art de recevoir. 
                    Nous avons conservé l'âme de nos débuts tout en intégrant les technologies les plus modernes pour votre confort.
                </p>
                
                <div class="row mt-5 g-4">
                    <div class="col-md-4">
                        <h3 class="gold-text">100+</h3>
                        <p class="small text-uppercase">Années d'Histoire</p>
                    </div>
                    <div class="col-md-4">
                        <h3 class="gold-text">5</h3>
                        <p class="small text-uppercase">Étoiles Palace</p>
                    </div>
                    <div class="col-md-4">
                        <h3 class="gold-text">24/7</h3>
                        <p class="small text-uppercase">Service Majordome</p>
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