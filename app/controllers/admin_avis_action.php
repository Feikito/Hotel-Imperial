<?php
// On ne redémarre la session QUE si elle n'existe pas déjà
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/db.php';

// Vérification de sécurité ultra-stricte
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 1) {
    // Si on perd la session, on arrête tout pour éviter de supprimer sans être admin
    header('Location: index.php?page=connexion&error=session_lost');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_avis = filter_input(INPUT_POST, 'id_avis', FILTER_VALIDATE_INT);
    $action = $_POST['action'] ?? '';

    if ($id_avis && !empty($action)) {
        try {
            if ($action === 'approuver') {
                $stmt = $pdo->prepare("UPDATE avis SET statut = 'approuve' WHERE id = ?");
                $stmt->execute([$id_avis]);
            } elseif ($action === 'supprimer') {
                $stmt = $pdo->prepare("DELETE FROM avis WHERE id = ?");
                $stmt->execute([$id_avis]);
            }
        } catch (PDOException $e) {
            // Optionnel : logger l'erreur $e->getMessage()
        }
    }
}

// REDIRECTION CRITIQUE : 
// Remplace 'dashboard_admin' par le nom exact utilisé dans ton index.php

// Modifie cette ligne à la fin du fichier admin_avis_action.php
header('Location: index.php?page=dashboard&success=modere');
exit();
exit();