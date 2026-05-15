<?php 
// --- DÉBUT DE LA CAPTURE ---
ob_start(); 
?>

<section class="hero-detail" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('assets/img/img1.jpg') no-repeat center center/cover; height: 60vh;">
    <div class="container h-100 d-flex align-items-center justify-content-center text-center">
        <div>
            <h6 class="gold-text text-uppercase mb-3" style="letter-spacing: 7px;">L'Art de Vivre</h6>
            <h1 class="display-2 text-white fw-bold">Notre Histoire</h1>
            <hr class="border-gold w-25 mx-auto">
        </div>
    </div>
</section>

<section class="py-5 bg-black">
    <div class="container py-5">
        <div class="row align-items-center mb-5">
            <div class="col-lg-6 text-white pe-lg-5">
                <h2 class="gold-text mb-4">Un Héritage Séculaire</h2>
                <p class="lead">Fondé en 2005, l'Imperial Palace a traversé les âges en conservant son âme et son élégance originelle. Ce qui n'était au départ qu'une demeure privée est devenu le refuge des têtes couronnées et des icônes du monde entier.</p>
                <p>Chaque couloir, chaque salon et chaque suite raconte une histoire de passion pour le service d'excellence et le détail qui fait la différence.</p>
            </div>
            <div class="col-lg-6 mt-4 mt-lg-0">
                <img src="assets/img/img2.jpg" class="img-fluid border-gold shadow-lg" alt="Architecture Palace">
            </div>
        </div>

        <hr class="border-gold w-50 mx-auto my-5">

        <div class="row align-items-center">
            <div class="col-lg-6 order-lg-2 text-white ps-lg-5 text-lg-end">
                <h2 class="gold-text mb-4">Notre Philosophie</h2>
                <p class="lead text-white">"L'excellence n'est pas un acte, mais une habitude."</p>
                <p>À l'Imperial Palace, nous ne vendons pas des nuitées, nous offrons des souvenirs. Notre personnel, formé dans les plus grandes traditions de l'hôtellerie française, anticipe vos moindres désirs avant même qu'ils ne soient formulés.</p>
            </div>
            <div class="col-lg-6 order-lg-1 mt-4 mt-lg-0">
                <img src="assets/img/img3.jpg" class="img-fluid border-gold shadow-lg" alt="Philosophie Service">
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-dark">
    <div class="container py-5">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <h3 class="gold-text display-4 fw-bold">2005</h3>
                <p class="text-white text-uppercase small">Année de Fondation</p>
            </div>
            <div class="col-md-4 mb-4">
                <h3 class="gold-text display-4 fw-bold">5*</h3>
                <p class="text-white text-uppercase small">Distinction Palace</p>
            </div>
            <div class="col-md-4 mb-4">
                <h3 class="gold-text display-4 fw-bold">24/7</h3>
                <p class="text-white text-uppercase small">Service Majordome</p>
            </div>
        </div>
    </div>
</section>

<?php 
// --- FIN ET INJECTION ---
$content = ob_get_clean(); 
include 'layout.php'; 
?>