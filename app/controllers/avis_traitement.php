<?php
// On affiche les erreurs pour comprendre le blocage
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/db.php';

echo "Tentative d'envoi...<br>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id'])) {
        die("Erreur : Utilisateur non connecté en session.");
    }

    $id_user = $_SESSION['user_id'];
    $note = filter_input(INPUT_POST, 'note', FILTER_VALIDATE_INT);
    $commentaire = trim($_POST['commentaire']);

    echo "Données reçues : User=$id_user, Note=$note, Com=".htmlspecialchars($commentaire)."<br>";

    if ($note && !empty($commentaire)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO avis (id_utilisateur, note, commentaire, statut, date_publication) 
                                   VALUES (?, ?, ?, 'en_attente', NOW())");
            
            if ($stmt->execute([$id_user, $note, $commentaire])) {
                echo "Succès ! L'avis est en base de données.";
                // On attend 2 secondes pour lire le message avant de rediriger
                header('Refresh: 2; URL=index.php?page=dashboard&success=1');
                exit();
            }
        } catch (PDOException $e) {
            die("Erreur SQL Fatale : " . $e->getMessage());
        }
    } else {
        die("Erreur : Les champs note ou commentaire sont mal remplis.");
    }
} else {
    die("Erreur : Le formulaire n'a pas été envoyé en POST.");
}