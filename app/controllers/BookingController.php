<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once dirname(__DIR__, 2) . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    
    $id_utilisateur = $_SESSION['user_id'];
    $id_type_chambre = $_POST['id_type_chambre'];
    $date_arrivee = $_POST['date_arrivee'];
    $date_depart = $_POST['date_depart'];

    // 1. Calcul de la durée du séjour
    $debut = new DateTime($date_arrivee);
    $fin = new DateTime($date_depart);
    $intervalle = $debut->diff($fin);
    $nombre_nuits = $intervalle->days;

    if ($nombre_nuits <= 0) {
        header('Location: index.php?page=booking&error=date_invalide');
        exit();
    }

    // 2. Récupérer le prix de la suite choisie
    $stmt = $pdo->prepare("SELECT prix_nuit FROM types_chambres WHERE id = ?");
    $stmt->execute([$id_type_chambre]);
    $suite = $stmt->fetch();

    if ($suite) {
        $prix_total = $nombre_nuits * $suite['prix_nuit'];

        // 3. Insertion dans la base de données (CORRIGÉ)
$sql = "INSERT INTO reservations (id_utilisateur, id_type_chambre, date_arrivee, date_depart, prix_total, statut_reservation) 
        VALUES (?, ?, ?, ?, ?, 'en_attente')";

$stmt_insert = $pdo->prepare($sql);

// On ajoute bien $id_type_chambre dans le tableau des données à envoyer
$stmt_insert->execute([
    $id_utilisateur, 
    $id_type_chambre, // <--- C'était lui le grand absent !
    $date_arrivee, 
    $date_depart, 
    $prix_total
]);

        // 4. Redirection vers la liste des réservations
        header('Location: index.php?page=mes_reservations&success=booked');
        exit();
    }
} else {
    // Si pas connecté ou pas de POST, retour à l'accueil
    header('Location: index.php');
    exit();
}