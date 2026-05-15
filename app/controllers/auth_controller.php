<?php

// Remplace require_once '../app/models/db.php'; par :

require_once __DIR__ . '/../../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Sécurité max
    $telephone = htmlspecialchars($_POST['telephone']);
    $id_role = 3; // On force le rôle "Client"

    try {
        $sql = "INSERT INTO utilisateurs (id_role, nom, prenom, email, mot_de_passe, telephone) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_role, $nom, $prenom, $email, $password, $telephone]);

        // Redirection vers la page de connexion après succès
        header('Location: index.php?page=connexion&success=compte_cree');
        exit();
    } catch (PDOException $e) {
        // Si l'email existe déjà (contrainte UNIQUE en SQL)
        header('Location: index.php?page=inscription&error=email_existe');
        exit();
    }
}