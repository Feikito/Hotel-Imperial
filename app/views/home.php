<?php 
// 1. RÉCUPÉRATION DES AVIS APPROUVÉS
require_once __DIR__ . '/../../config/db.php';
$stmt_avis = $pdo->query("SELECT a.*, u.nom, u.prenom, u.photo 
                          FROM avis a 
                          JOIN utilisateurs u ON a.id_utilisateur = u.id 
                          WHERE a.statut = 'approuve' 
                          ORDER BY a.date_publication DESC 
                          LIMIT 3");
$avis_publics = $stmt_avis->fetchAll();

ob_start(); 
?>

<section id="hero-slider" class="hero text-white d-flex align-items-center" style="position: relative; overflow: hidden; height: 100vh;">
    
    <div class="hero-slide active" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('assets/img/img9.jpg') no-repeat center center/cover;"></div>
    <div class="hero-slide" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('assets/img/img4.jpg') no-repeat center center/cover;"></div>
    <div class="hero-slide" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('assets/img/img10.jpg') no-repeat center center/cover;"></div>
    <div class="hero-slide" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('assets/img/img26.jpg') no-repeat center center/cover;"></div>

    <div class="container text-center" style="position: relative; z-index: 5;">
        <h1 class="display-1 fw-bold">Imperial Luxury Palace</h1>
        <p class="gold-text fs-3">"Where Royalty Meets Comfort."</p>
        <a href="index.php?page=presentation" class="btn btn-gold btn-lg mt-4 px-5 shadow">EXPLORER</a>
    </div>
</section>

<style>
    /* Styles pour le slider Hero */
    #hero-slider .hero-slide {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        transition: opacity 2s ease-in-out; /* Transition douce de 2 secondes */
        z-index: 1;
    }
    #hero-slider .hero-slide.active {
        opacity: 1;
        z-index: 2;
    }
</style>

<section id="suites" class="py-5 bg-black">
    <div class="container py-5">
        <h2 class="gold-text text-center display-4 mb-5">Nos Suites d'Exception</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card card-palace h-100 shadow-lg text-white bg-dark border-0">
                    <img src="assets/img/img4.jpg" class="card-img-top" alt="Suite Royale">
                    <div class="card-body text-center">
                        <h4 class="gold-text">Suite Royale</h4>
                        <p class="fs-4 fw-bold gold-text">1 500 €</p>
                        <a href="index.php?page=suite_royale" class="btn btn-outline-warning w-100 border-0">DÉCOUVRIR</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-palace h-100 shadow-lg text-white bg-dark border-0">
                    <img src="assets/img/img10.jpg" class="card-img-top" alt="Suite Impériale">
                    <div class="card-body text-center">
                        <h4 class="gold-text">Suite Impériale</h4>
                        <p class="fs-4 fw-bold gold-text">2 200 €</p>
                        <a href="index.php?page=suite_imperiale" class="btn btn-outline-warning w-100 border-0">DÉCOUVRIR</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-palace h-100 shadow-lg text-white bg-dark border-0">
                    <img src="assets/img/img26.jpg" class="card-img-top" alt="Suite Prestige">
                    <div class="card-body text-center">
                        <h4 class="gold-text">Suite Prestige</h4>
                        <p class="fs-4 fw-bold gold-text">950 €</p>
                        <a href="index.php?page=suite_prestige" class="btn btn-outline-warning w-100 border-0">DÉCOUVRIR</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="experiences" class="py-5 bg-black">
    <div class="container-fluid px-0"> 
        <h2 class="gold-text text-center display-4 mb-5">Expériences Impériales</h2>
        
        <div class="row g-0 align-items-center mb-5"> 
            <div class="col-md-6 overflow-hidden">
                <img src="assets/img/img42.jpg" class="img-fluid w-100 exp-img" alt="Gastronomie">
            </div>
            <div class="col-md-6 p-5 bg-dark border-start border-gold">
                <h3 class="gold-text mb-4">L'Étoile d'Or</h3>
                <p class="text-muted lead">
                    Une table gastronomique où les saveurs rencontrent l'art. 
                    Nos chefs étoilés préparent pour vous des mets d'exception dans un cadre feutré et prestigieux.
                </p>
                <a href="index.php?page=restaurant_detail" class="btn btn-outline-warning mt-3 px-4">VOIR LA CARTE</a>
            </div>
        </div>

        <div class="row g-0 align-items-center">
            <div class="col-md-6 order-2 order-md-1 p-5 bg-dark border-end border-gold text-md-end">
                <h3 class="gold-text mb-4">Le Sanctuaire Royal</h3>
                <p class="text-muted lead">
                    Détente absolue dans un cadre de marbre et d'or. 
                    Profitez de nos soins ancestraux, de notre sauna et d'une piscine chauffée à 30°C pour un moment hors du temps.
                </p>
                <a href="index.php?page=spa_detail" class="btn btn-outline-warning mt-3 px-4">DÉCOUVRIR LE SPA</a>
            </div>
            <div class="col-md-6 order-1 order-md-2 overflow-hidden">
                <img src="assets/img/img7.jpg" class="img-fluid w-100 exp-img" alt="Spa Royal">
            </div>
        </div>
    </div>
</section>

<section id="testimonials" class="py-5 bg-black">
    <div class="container py-5">
        <h2 class="gold-text text-center display-4 mb-5 text-uppercase" style="letter-spacing: 2px;">Paroles de nos Résidents</h2>
        
        <div class="row g-4">
            <?php if(empty($avis_publics)): ?>
                <div class="col-12 text-center text-muted italic">
                    <p>L'excellence se vit chaque jour. Nos premiers témoignages arrivent bientôt.</p>
                </div>
            <?php else: ?>
                <?php foreach($avis_publics as $avis): ?>
                    <div class="col-md-4">
                        <div class="card bg-dark border-gold p-4 h-100 shadow-lg text-center">
                            <div class="mb-3">
                                <img src="assets/img/profiles/<?= $avis['photo'] ?: 'default.jpg' ?>" 
                                     class="rounded-circle border border-gold p-1" 
                                     style="width: 80px; height: 80px; object-fit: cover;"
                                     onerror="this.src='assets/img/default.jpg';">
                            </div>
                            <h5 class="gold-text mb-1 text-uppercase small"><?= htmlspecialchars($avis['prenom'] . ' ' . $avis['nom']) ?></h5>
                            <div class="text-warning mb-3 small">
                                <?= str_repeat('⭐', $avis['note']) ?>
                            </div>
                            <p class="text-light italic small">
                                "<?= htmlspecialchars($avis['commentaire']) ?>"
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
    // SCRIPT DE ROTATION AUTOMATIQUE DES IMAGES (30 secondes)
    document.addEventListener("DOMContentLoaded", function() {
        const slides = document.querySelectorAll('#hero-slider .hero-slide');
        let currentSlide = 0;
        const intervalTime = 30000; // 30 secondes en millisecondes

        function changeSlide() {
            // Retire la classe active de l'image actuelle
            slides[currentSlide].classList.remove('active');
            
            // Calcule l'index de la prochaine image
            currentSlide = (currentSlide + 1) % slides.length;
            
            // Ajoute la classe active à la nouvelle image
            slides[currentSlide].classList.add('active');
        }

        // Déclenche la fonction toutes les 30 secondes
        setInterval(changeSlide, intervalTime);
    });
</script>

<?php 
$content = ob_get_clean(); 
include 'layout.php'; 
?>