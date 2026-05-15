<?php
/* --- CONFIGURATION DES ERREURS --- */
ini_set('display_errors', 1);
error_reporting(E_ALL);

/* --- DÉFINITION DU CHEMIN RACINE --- */
define('ROOT', dirname(__DIR__));

/* --- LE ROUTER --- */
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

switch ($page) {
    // Pages Générales
    case 'home':
    default:
        require_once ROOT . '/app/views/home.php';
        break;

    case 'rooms':
        require_once ROOT . '/app/views/rooms.php';
        break;

    case 'contact':
        require_once ROOT . '/app/views/contact.php';
        break;

    case 'about':
        require_once ROOT . '/app/views/about.php';
        break;

    case 'presentation':
        require_once ROOT . '/app/views/presentation.php';
        break;

    // Suites
    case 'suite_royale':
        require_once ROOT . '/app/views/suite_royale.php';
        break;

    case 'suite_imperiale':
        require_once ROOT . '/app/views/suite_imperiale.php';
        break;

    case 'suite_prestige':
        require_once ROOT . '/app/views/suite_prestige.php';
        break;

    case 'suite_detail':
        require_once ROOT . '/app/views/suite_detail.php';
        break;

    // Expériences (Détails)
    case 'spa_detail':
        require_once ROOT . '/app/views/spa_detail.php';
        break;

    case 'restaurant_detail':
        require_once ROOT . '/app/views/restaurant_detail.php';
        break;

    // Réservation Expériences (Les nouveaux)
    case 'reserver_experience':
        require_once ROOT . '/app/views/reserver_experience.php';
        break;

    case 'process_reserve_exp':
        require_once ROOT . '/app/controllers/process_reserve_exp.php';
        break;

    // Authentification
    case 'inscription':
        require_once ROOT . '/app/views/inscription.php';
        break;

    case 'inscription_traitement':
        require_once ROOT . '/app/controllers/auth_controller.php';
        break;

    case 'connexion':
        require_once ROOT . '/app/views/connexion.php';
        break;

    case 'connexion_traitement':
        require_once ROOT . '/app/controllers/connexion_controller.php';
        break;

    case 'deconnexion':
        session_start();
        session_destroy();
        header('Location: index.php?page=home');
        exit();

    // Réservations & Profil
    case 'mes_reservations':
        require_once ROOT . '/app/views/mes_reservations.php';
        break;

    case 'booking':
        require_once ROOT . '/app/views/booking.php';
        break;

    case 'confirm_booking':
        require_once ROOT . '/app/controllers/BookingController.php';
        break;

    case 'annuler_reservation':
        require_once ROOT . '/app/controllers/CancelController.php';
        break;

    case 'modifier_profil':
        require_once ROOT . '/app/views/modifier_profil.php';
        break;

    case 'profil_traitement':
        require_once ROOT . '/app/controllers/profil_controller.php';
        break;

    // Admin
    case 'admin_dashboard':
        require_once ROOT . '/app/views/admin_dashboard.php';
        break;

    case 'valider_reservation':
        require_once ROOT . '/app/controllers/AdminController.php';
        break;

    case 'admin_action':
        require_once ROOT . '/app/controllers/AdminController.php';
        break;
       

case 'admin_action_exp':
    require_once __DIR__ . '/../app/controllers/admin_action_exp.php';
    break;

    case 'avis_traitement':
    require_once __DIR__ . '/../app/controllers/avis_traitement.php'; // Vérifie bien le chemin !
    break;

    case 'admin_avis_action':
    require_once __DIR__ . '/../app/controllers/admin_avis_action.php';
    break;

    case 'newsletter_inscription':
    require_once __DIR__ . '/../app/controllers/newsletter_inscription.php';
    break;
}