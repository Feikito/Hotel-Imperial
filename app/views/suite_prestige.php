<?php 
// --- DÉBUT DE LA CAPTURE DU CONTENU ---
ob_start(); 
?>

<section class="hero-detail" style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('assets/img/img4.jpg') no-repeat center center/cover; height: 50vh;">
    <div class="container h-100 d-flex align-items-center justify-content-center text-center">
        <div>
            <h6 class="gold-text text-uppercase mb-3" style="letter-spacing: 10px;">L'Harmonie Élégante</h6>
            <h1 class="display-2 text-white fw-bold">Suite Prestige</h1>
            <hr class="border-gold w-25 mx-auto">
        </div>
    </div>
</section>

<section class="py-5 bg-black">
    <div class="container py-5">
        <div class="row justify-content-center text-center text-white">
            <div class="col-lg-8">
                <h2 class="gold-text mb-4">Le Raffinement Discret</h2>
                <p class="lead mb-5">
                    La Suite Prestige a été pensée pour les voyageurs en quête de sérénité et d'équilibre. 
                    Un design contemporain qui respecte les codes du classicisme français, offrant une vue imprenable sur nos jardins intérieurs.
                </p>
            </div>
        </div>

        <div class="row my-5">
            <div class="col-12">
                <img src="assets/img/img4.jpg" class="img-fluid border-gold shadow-lg" style="width: 100%; height: 500px; object-fit: cover;" alt="Suite Prestige Detail">
            </div>
        </div>

       <div class="row justify-content-center text-center mt-5">
    <div class="col-md-3 mb-4">
        <i class="fas fa-vector-square gold-text mb-3" style="font-size: 2.5rem;"></i>
        <h5 class="gold-text text-uppercase fw-bold" style="letter-spacing: 2px;">85 m²</h5>
        <p class="text-white fw-light">Équilibre parfait entre espace et intimité.</p>
    </div>

    <div class="col-md-3 mb-4">
        <i class="fas fa-shield-alt gold-text mb-3" style="font-size: 2.5rem;"></i>
        <h5 class="gold-text text-uppercase fw-bold" style="letter-spacing: 2px;">Confidentialité</h5>
        <p class="text-white fw-light">Accès hautement sécurisé et service discret.</p>
    </div>

    <div class="col-md-3 mb-4">
        <i class="fas fa-cloud-moon gold-text mb-3" style="font-size: 2.5rem;"></i>
        <h5 class="gold-text text-uppercase fw-bold" style="letter-spacing: 2px;">Sommeil</h5>
        <p class="text-white fw-light">Literie sur-mesure et isolation phonique absolue.</p>
    </div>

    <div class="col-md-3 mb-4">
        <i class="fas fa-glass-champagne gold-text mb-3" style="font-size: 2.5rem;"></i>
        <h5 class="gold-text text-uppercase fw-bold" style="letter-spacing: 2px;">Bienvenue</h5>
        <p class="text-white fw-light">Champagne et attentions personnalisées à l'arrivée.</p>
    </div>
</div> 

        <div class="text-center mt-5">
            <hr class="border-gold w-25 mx-auto mb-5">
            <a href="index.php?page=booking" class="btn btn-gold btn-lg px-5 py-3">RÉSERVER À 950 € / NUIT</a>
        </div>
    </div>
</section>

<?php 
// --- RÉCUPÉRATION ET INJECTION ---
$content = ob_get_clean(); 
include 'layout.php'; 
?>