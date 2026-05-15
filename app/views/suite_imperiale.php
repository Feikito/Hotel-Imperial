<?php 
// --- DÉBUT DE LA CAPTURE DU CONTENU ---
ob_start(); 
?>

<section class="hero-detail" style="background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('assets/img/img3.jpg') no-repeat center center/cover; height: 80vh;">
    <div class="container h-100 d-flex align-items-center justify-content-end">
        <div class="bg-dark-transparent p-5 border-end border-gold text-end">
            <h6 class="gold-text text-uppercase mb-2" style="letter-spacing: 5px;">Le Sommet du Prestige</h6>
            <h1 class="display-1 text-white fw-bold">Suite Impériale</h1>
            <p class="text-white fs-4">L'exclusivité portée à son apogée.</p>
        </div>
    </div>
</section>

<section class="py-0 bg-black overflow-hidden">
    <div class="row g-0">
        
        <div class="col-lg-6">
            <div class="h-100" style="background: url('assets/img/img3.jpg') no-repeat center center/cover; min-height: 600px;">
                </div>
        </div>

        <div class="col-lg-6 d-flex align-items-center p-5">
            <div class="p-md-5">
                <h2 class="gold-text mb-4 display-5">Un Sanctuaire Privé</h2>
                <hr class="border-gold w-25 mb-4">
                
                <p class="text-white lead mb-4">
                    La Suite Impériale est bien plus qu'une suite, c'est une résidence d'exception. Dominant la ville, elle offre des volumes spectaculaires et une décoration signée par les plus grands maîtres artisans.
                </p>
                
                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <h5 class="gold-text"><i class="fas fa-ruler-combined me-2"></i> 250 m²</h5>
                        <p class="text-white small">Un espace monumental sur deux niveaux.</p>
                    </div>
                    <div class="col-md-6">
                        <h5 class="gold-text"><i class="fas fa-utensils me-2"></i> Chef Privé</h5>
                        <p class="text-white small">Dîners gastronomiques servis en suite.</p>
                    </div>
                    <div class="col-md-6">
                        <h5 class="gold-text"><i class="fas fa-tv me-2"></i> Cinéma</h5>
                        <p class="text-white small">Salle de projection privée intégrée.</p>
                    </div>
                    <div class="col-md-6">
                        <h5 class="gold-text"><i class="fas fa-swimming-pool me-2"></i> Jacuzzi</h5>
                        <p class="text-white small">Bain à remous privé avec vue panoramique.</p>
                    </div>
                </div>

                <a href="index.php?page=booking" class="btn btn-gold btn-lg px-5">RÉSERVER À 2 200 € / NUIT</a>
            </div>
        </div>

    </div>
</section>

<?php 
// --- RÉCUPÉRATION ET INJECTION DANS LE LAYOUT ---
$content = ob_get_clean(); 
include 'layout.php'; 
?>