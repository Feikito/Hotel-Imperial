<?php
require_once __DIR__ . '/../../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

    if ($email) {
        try {
            // On vérifie si l'email existe déjà
            $check = $pdo->prepare("SELECT id FROM newsletter WHERE email = ?");
            $check->execute([$email]);
            
            if ($check->rowCount() > 0) {
                header('Location: index.php?page=home&status=already_subscribed');
            } else {
                // Insertion du nouvel abonné
                $stmt = $pdo->prepare("INSERT INTO newsletter (email) VALUES (?)");
                $stmt->execute([$email]);
                header('Location: index.php?page=home&status=success_newsletter');
            }
        } catch (PDOException $e) {
            header('Location: index.php?page=home&status=error');
        }
    } else {
        header('Location: index.php?page=home&status=invalid_email');
    }
    exit();
}