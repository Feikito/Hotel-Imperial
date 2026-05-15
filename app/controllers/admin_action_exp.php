<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/db.php';

// --- SÉCURITÉ STRICTE ---
// 1. On vérifie si l'utilisateur est connecté ET s'il est admin (role 1)
if (!isset($_SESSION['user_id']) || (int)$_SESSION['user_role'] !== 1) {
    header('Location: index.php?page=home&error=unauthorized');
    exit();
}

// 2. On vérifie que les données arrivent bien en POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_res'], $_POST['action'])) {
    
    $id_res = (int)$_POST['id_res'];
    $action = $_POST['action'];
    $nouveau_statut = ($action === 'confirmer') ? 'confirmee' : 'annulee';

    // 3. UPDATE sécurisé
    $stmt = $pdo->prepare("UPDATE reservations_experiences SET statut_reservation = ? WHERE id = ?");
    
    if ($stmt->execute([$nouveau_statut, $id_res])) {
        header('Location: index.php?page=dashboard&success=updated');
    } else {
        header('Location: index.php?page=dashboard&error=db_fail');
    }
    exit();
}

header('Location: index.php?page=dashboard');
exit();