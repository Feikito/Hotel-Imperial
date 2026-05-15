<?php 
// --- DÉBUT DE LA CAPTURE DU CONTENU ---
ob_start(); 
?>

<section class="hero-detail" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('assets/img/img38.jpg') no-repeat center center/cover; height: 60vh;">
    <div class="container h-100 d-flex align-items-end pb-5">
        <div>
            <h6 class="gold-text text-uppercase mb-2" style="letter-spacing: 5px;">Bien-être & Sérénité</h6>
            <h1 class="display-3 text-white fw-bold">Le Sanctuaire Royal</h1>
            <hr class="border-gold w-25">
        </div>
    </div>
</section>

<section class="py-5" style="background: linear-gradient(rgba(0,0,0,0.85), rgba(0,0,0,0.85)), url('assets/img/img6.jpg') no-repeat center center/cover; background-attachment: fixed;">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                
                <h2 class="gold-text mb-5 display-4">Rituels de Soins</h2>
                
                <div class="mb-5 py-4 px-3" style="background: rgba(0,0,0,0.4); border: 1px solid rgba(212, 175, 55, 0.2);">
                    <h4 class="text-uppercase gold-text border-bottom border-gold d-inline-block pb-2 mb-4">Massages d'Exception</h4>
                    <div class="row text-start">
                        <div class="col-md-6 mb-4">
                            <p class="mb-1 fw-bold text-white fs-5">Massage Impérial aux Pierres Chaudes</p>
                            <span class="text-secondary small">Détente musculaire profonde (90 min) — </span>
                            <span class="gold-text fw-bold">180 €</span>
                        </div>
                        <div class="col-md-6 mb-4">
                            <p class="mb-1 fw-bold text-white fs-5">Soin Signature à l'Huile d'Or</p>
                            <span class="text-secondary small">Massage relaxant et paillettes dorées (60 min) — </span>
                            <span class="gold-text fw-bold">145 €</span>
                        </div>
                    </div>
                </div>

                <div class="mb-5 py-4 px-3" style="background: rgba(0,0,0,0.4); border: 1px solid rgba(212, 175, 55, 0.2);">
                    <h4 class="text-uppercase gold-text border-bottom border-gold d-inline-block pb-2 mb-4">Soins du Visage</h4>
                    <div class="row text-start">
                        <div class="col-md-6 mb-4">
                            <p class="mb-1 fw-bold text-white fs-5">Éclat de Diamant</p>
                            <span class="text-secondary small">Soin anti-âge intense — </span>
                            <span class="gold-text fw-bold">210 €</span>
                        </div>
                        <div class="col-md-6 mb-4">
                            <p class="mb-1 fw-bold text-white fs-5">Hydratation Royale</p>
                            <span class="text-secondary small">Soin repulpant à l'acide hyaluronique — </span>
                            <span class="gold-text fw-bold">130 €</span>
                        </div>
                    </div>
                </div>

                <div class="mb-5 py-4 px-3" style="background: rgba(0,0,0,0.4); border: 1px solid rgba(212, 175, 55, 0.2);">
                    <h4 class="text-uppercase gold-text border-bottom border-gold d-inline-block pb-2 mb-4">Espace Détente</h4>
                    <div class="row">
                        <div class="col-md-12 mb-2 text-white">
                            <p class="fs-5">Accès illimité : Piscine, Sauna, Hammam & Tisanerie</p>
                            <span class="gold-text fw-bold fs-4">65 € / jour</span>
                            <p class="small text-muted mt-2">(Offert pour toute réservation de soin supérieur à 100€)</p>
                        </div>
                    </div>
                </div>

                <hr class="border-gold w-50 mx-auto my-5">
                <p class="fst-italic text-white mb-4">Le peignoir, les chaussons et les serviettes sont gracieusement mis à votre disposition.</p>
                
                <a href="index.php?page=reserver_experience&id=2" class="btn btn-gold px-5 py-3 fw-bold">RÉSERVER UNE EXPÉRIENCE</a>
            </div>
        </div>
    </div>
</section>

<?php 
$content = ob_get_clean(); 
include 'layout.php'; 
?>