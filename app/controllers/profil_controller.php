<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $updates = [];
    $params = [];

    // 1. TRAITEMENT DU MOT DE PASSE
    if (!empty($_POST['nouveau_password'])) {
        $updates[] = "mot_de_passe = ?";
        $params[] = password_hash($_POST['nouveau_password'], PASSWORD_DEFAULT);
    }

    // 2. TRAITEMENT DE LA PHOTO
    if (isset($_FILES['photo_profil']) && $_FILES['photo_profil']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['photo_profil']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            // MODIFICATION : On ajoute time() pour que le nom soit UNIQUE à chaque changement
            // Cela force le navigateur à voir que c'est une nouvelle image
            $new_name = "photo_user_" . $user_id . "_" . time() . "." . $ext;
            $dir_path = __DIR__ . "/../../public/assets/img/profiles/";
            $destination = $dir_path . $new_name;

            // OPTIONNEL : Supprimer l'ancienne photo pour ne pas stocker inutilement
            if (!empty($_SESSION['user_photo']) && $_SESSION['user_photo'] !== 'default_avatar.png') {
                $old_file = $dir_path . $_SESSION['user_photo'];
                if (file_exists($old_file)) {
                    unlink($old_file);
                }
            }

            if (move_uploaded_file($_FILES['photo_profil']['tmp_name'], $destination)) {
                $updates[] = "photo = ?";
                $params[] = $new_name;
                $_SESSION['user_photo'] = $new_name; // Mise à jour session
            }
        }
    }

    // 3. MISE À JOUR BDD
    if (!empty($updates)) {
        $sql = "UPDATE utilisateurs SET " . implode(", ", $updates) . " WHERE id = ?";
        $params[] = $user_id;
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
    }

    // Attention : Vérifie bien que ta page s'appelle 'modifier_profil' ou 'profil'
    header('Location: index.php?page=profil&success=1');
    exit();
}