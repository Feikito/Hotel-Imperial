<?php ob_start(); ?>

<section class="hero-detail" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('assets/img/img1.jpg') no-repeat center center/cover; height: 40vh;">
    <div class="container h-100 d-flex align-items-center justify-content-center text-center">
        <div>
            <h6 class="gold-text text-uppercase mb-3" style="letter-spacing: 7px;">Nous trouver</h6>
            <h1 class="display-3 text-white fw-bold">Contact</h1>
            <hr class="border-gold w-25 mx-auto">
        </div>
    </div>
</section>

<section class="py-5 bg-black">
    <div class="container py-5">
        <div class="row g-5">
            
            <div class="col-lg-5 text-white">
                <h2 class="gold-text mb-4 text-uppercase">Emplacement</h2>
                <p class="lead mb-5">Situé sur la mythique Avenue de la Mer, l'Imperial Palace est une oasis de calme au cœur de l'effervescence.</p>
                
                <div class="d-flex mb-4">
                    <div class="gold-text me-4"><i class="fas fa-map-marker-alt fa-2x"></i></div>
                    <div>
                        <h5 class="text-uppercase mb-1">Adresse</h5>
                        <p class="text-white-50">123 Avenue de la Mer, 75008 Rabat, Maroc</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="gold-text me-4"><i class="fas fa-phone-alt fa-2x"></i></div>
                    <div>
                        <h5 class="text-uppercase mb-1">Réception</h5>
                        <p class="text-white-50">+212 664172570</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="gold-text me-4"><i class="fas fa-envelope fa-2x"></i></div>
                    <div>
                        <h5 class="text-uppercase mb-1">Email</h5>
                        <p class="text-white-50">contact@imperial-palace.com</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
    <div class="border-gold p-1 shadow-lg">
        <iframe 
            width="100%" 
            height="450" 
            style="border:0; filter: grayscale(1) invert(0.9) contrast(1.2);" 
            src="https://maps.google.com/maps?q=Place%20Vend%C3%B4me%20Paris&t=&z=15&ie=UTF8&iwloc=&output=embed" 
            allowfullscreen="" 
            loading="lazy">
        </iframe>
    </div>
</div>
        </div>
    </div> 
</section>

<?php 
$content = ob_get_clean(); 
include 'layout.php'; 
?>