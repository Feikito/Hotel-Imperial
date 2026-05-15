<?php
session_start();
require_once __DIR__ . '/../../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    $sql = "SELECT * FROM utilisateurs WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['mot_de_passe'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nom'] = $user['nom'];
        $_SESSION['user_prenom'] = $user['prenom'];
        $_SESSION['user_role'] = $user['id_role']; // On garde ce nom là
        
        // --- LA LIGNE AJOUTÉE ICI ---
        // Si l'utilisateur a une photo en BDD, on l'utilise, sinon on met l'avatar par défaut
        $_SESSION['user_photo'] = !empty($user['photo']) ? $user['photo'] : 'default_avatar.png';
        // ----------------------------

        if ($_SESSION['user_role'] == 1) {
            header('Location: index.php?page=admin_dashboard');
        } else {
            header('Location: index.php?page=home');
        }
        exit();
    } else {
        header('Location: index.php?page=connexion&error=1');
        exit();
    }
}