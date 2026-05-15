<?php
// On définit les constantes de connexion
$host = 'localhost';
$dbname = 'imperial_luxury_db'; // Vérifie bien que c'est le nom exact dans phpMyAdmin
$user = 'root';
$pass = '';

try {
    // Connexion via PDO (plus sécurisé)
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    
    // On configure PDO pour qu'il nous jette des erreurs claires en cas de problème
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
    die("❌ Erreur de connexion : " . $e->getMessage());
}
?>