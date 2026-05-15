<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start(); 
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imperial Luxury Palace</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container-fluid px-lg-5"> 
        <a class="navbar-brand" href="index.php">
            <img src="assets/img/logo.png" alt="Imperial Palace Logo" class="logo-main">
        </a>
        <a class="navbar-brand gold-text fs-3 fw-bold" href="index.php">IMPERIAL PALACE</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center text-uppercase">
                <li class="nav-item"><a class="nav-link px-3" href="index.php">ACCUEIL</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="index.php?page=about">À PROPOS</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="index.php?page=rooms">NOS SUITES</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="index.php?page=home#restaurant">EXPÉRIENCES</a></li>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle gold-text fw-bold d-flex align-items-center" href="#" id="userMenu" role="button" data-bs-toggle="dropdown">
                            <img src="assets/img/profiles/<?= $_SESSION['user_photo'] ?? 'default_avatar.png' ?>" 
                                 alt="Profile" class="rounded-circle me-2 border border-gold" 
                                 style="width: 30px; height: 30px; object-fit: cover;">
                            <?= htmlspecialchars($_SESSION['user_prenom']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark bg-dark border-gold shadow">
                            
                            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 1): ?>
                                <li>
                                    <a class="dropdown-item gold-text fw-bold" href="index.php?page=admin_dashboard">
                                        <i class="fas fa-crown me-2"></i>TABLEAU DE BORD
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider border-gold"></li>
                            <?php endif; ?>

                            <li><a class="dropdown-item" href="index.php?page=mes_reservations"><i class="fas fa-concierge-bell me-2"></i>MES RÉSERVATIONS</a></li>
                            <li><a class="dropdown-item" href="index.php?page=modifier_profil"><i class="fas fa-user-edit me-2"></i>MON PROFIL</a></li>
                            
                            <li><hr class="dropdown-divider border-secondary"></li>
                            <li><a class="dropdown-item text-danger" href="index.php?page=deconnexion"><i class="fas fa-sign-out-alt me-2"></i>DÉCONNEXION</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link px-3" href="index.php?page=connexion">CONNEXION</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="index.php?page=inscription">S'INSCRIRE</a></li>
                <?php endif; ?>
                
                <li class="nav-item ms-lg-3"><a href="index.php?page=booking" class="btn btn-gold">RÉSERVER</a></li>
            </ul>
        </div>
    </div>
</nav>

<main>
    <?php echo $content; ?>
</main>

<footer class="footer-palace">
    <div class="container">
        <div class="row gy-5">
            <div class="col-lg-4 col-md-6 text-start">
                <div class="footer-logo">IMPERIAL PALACE</div>
                <p class="pe-lg-5">L'excellence au sommet du luxe. Vivez une expérience inoubliable dans un cadre où chaque détail est pensé pour la royauté.</p>
                <div class="social-icons mt-4">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-x-twitter"></i></a> 
                    <a href="#"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6 footer-column text-start">
                <h5>Navigation</h5>
                <ul class="footer-links p-0">
                    <li><a href="index.php?page=home">Accueil</a></li>
                    <li><a href="index.php?page=about">À Propos</a></li>
                    <li><a href="index.php?page=rooms">Nos Suites</a></li>
                    <li><a href="index.php?page=contact">Contact</a></li>
                </ul>
            </div>

            <div class="col-lg-2 col-md-6 footer-column text-start">
                <h5>Expérience</h5>
                <ul class="footer-links p-0">
                    <li><a href="index.php?page=home#restaurant">Gastronomie</a></li>
                    <li><a href="index.php?page=home#spa">Spa & Bien-être</a></li>
                    <li><a href="index.php?page=booking">Réserver</a></li>
                </ul>
            </div>

           <div class="col-lg-4 col-md-6 footer-column text-start">
    <h5>Newsletter</h5>
    <p class="small mb-4">Inscrivez-vous pour recevoir nos invitations exclusives.</p>
    
    <form action="index.php?page=newsletter_inscription" method="POST" class="d-flex">
        
        <input type="email" name="email" class="form-control newsletter-input bg-transparent border-gold text-white" 
               placeholder="Votre adresse email" required>
        
        <button class="btn btn-gold ms-2" type="submit">OK</button>
        
    </form>
</div>

        <div class="text-center mt-5 pt-4 border-top border-secondary">
            <p class="small mb-0">&copy; 2026 Imperial Luxury Palace. Tous droits réservés.</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>