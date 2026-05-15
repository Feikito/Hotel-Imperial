<?php 
// --- DÉBUT DE LA CAPTURE ---
ob_start(); 
?>

<section class="hero-detail" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('assets/img/img41.jpg') no-repeat center center/cover; height: 60vh;">
    <div class="container h-100 d-flex align-items-end pb-5">
        <div>
            <h6 class="gold-text text-uppercase mb-2" style="letter-spacing: 5px;">Haute Gastronomie</h6>
            <h1 class="display-3 text-white fw-bold">L'Étoile d'Or</h1>
            <hr class="border-gold w-25">
        </div>
    </div>
</section>

<section class="py-5" style="background: linear-gradient(rgba(0,0,0,0.85), rgba(0,0,0,0.85)), url('assets/img/img41.jpg') no-repeat center center/cover; background-attachment: fixed;">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                
                <h2 class="gold-text mb-5 display-4">Le Menu Signature</h2>
                
                <div class="mb-5 py-4 px-3" style="background: rgba(0,0,0,0.4); border: 1px solid rgba(212, 175, 55, 0.2);">
                    <h4 class="text-uppercase gold-text border-bottom border-gold d-inline-block pb-2 mb-4">Entrées</h4>
                    <div class="row text-start">
                        <div class="col-md-6 mb-4">
                            <p class="mb-1 fw-bold text-white fs-5">Caviar Impérial de Sologne</p>
                            <span class="text-secondary small">Accompagné de blinis tièdes et crème aigre douce — </span>
                            <span class="gold-text fw-bold">120 €</span>
                        </div>
                        <div class="col-md-6 mb-4">
                            <p class="mb-1 fw-bold text-white fs-5">Foie Gras de Canard</p>
                            <span class="text-secondary small">Poêlé aux figues fraîches et réduction de Porto — </span>
                            <span class="gold-text fw-bold">45 €</span>
                        </div>
                    </div>
                </div>

                <div class="mb-5 py-4 px-3" style="background: rgba(0,0,0,0.4); border: 1px solid rgba(212, 175, 55, 0.2);">
                    <h4 class="text-uppercase gold-text border-bottom border-gold d-inline-block pb-2 mb-4">Plats Principaux</h4>
                    <div class="row text-start">
                        <div class="col-md-6 mb-4">
                            <p class="mb-1 fw-bold text-white fs-5">Homard Bleu de Bretagne</p>
                            <span class="text-secondary small">Rôti au beurre demi-sel, mousseline de panais — </span>
                            <span class="gold-text fw-bold">85 €</span>
                        </div>
                        <div class="col-md-6 mb-4">
                            <p class="mb-1 fw-bold text-white fs-5">Filet de Bœuf Wagyu</p>
                            <span class="text-secondary small">Purée truffée et jus corsé au romarin — </span>
                            <span class="gold-text fw-bold">110 €</span>
                        </div>
                    </div>
                </div>

                <div class="mb-5 py-4 px-3" style="background: rgba(0,0,0,0.4); border: 1px solid rgba(212, 175, 55, 0.2);">
                    <h4 class="text-uppercase gold-text border-bottom border-gold d-inline-block pb-2 mb-4">Desserts</h4>
                    <div class="row text-start">
                        <div class="col-md-6 mb-4">
                            <p class="mb-1 fw-bold text-white fs-5">Soufflé au Grand Marnier</p>
                            <span class="text-secondary small">Légèreté absolue, zeste d'orange confit — </span>
                            <span class="gold-text fw-bold">25 €</span>
                        </div>
                        <div class="col-md-6 mb-4">
                            <p class="mb-1 fw-bold text-white fs-5">Sphère Chocolat Noir</p>
                            <span class="text-secondary small">Cœur fondant praliné et éclats d'or — </span>
                            <span class="gold-text fw-bold">28 €</span>
                        </div>
                    </div>
                </div>

                <hr class="border-gold w-50 mx-auto my-5">
                <p class="fst-italic text-white mb-4">Tenue correcte exigée. La réservation est vivement conseillée.</p>
                
                <a href="index.php?page=reserver_experience&id=1" class="btn btn-gold px-5 py-3 fw-bold">RÉSERVER UNE TABLE</a>
            </div>
        </div>
    </div>
</section>

<?php 
$content = ob_get_clean(); 
include 'layout.php'; 
?>