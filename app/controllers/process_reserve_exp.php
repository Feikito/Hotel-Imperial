<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once ROOT . '/config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?page=connexion&error=auth_required');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $id_exp = $_POST['id_experience'];
    $date_exp = $_POST['date_experience'];
    $nb_pers = (int)$_POST['nb_personnes'];
    $creneau = htmlspecialchars($_POST['creneau']);

    // Liste des champs possibles (Restaurant + Spa)
    $possible_fields = ['id_entree', 'id_plat', 'id_dessert', 'id_soin_corps', 'id_soin_visage', 'id_option', 'id_prestation'];
    $ids = [];

    foreach($possible_fields as $field) {
        if(isset($_POST[$field]) && !empty($_POST[$field])) {
            $ids[] = $_POST[$field];
        }
    }

    // On vérifie qu'au moins un élément est sélectionné
    if (empty($ids)) { 
        header("Location: index.php?page=reserver_experience&id=$id_exp&error=empty_selection"); 
        exit(); 
    }

    // Calcul du total basé uniquement sur les IDs sélectionnés
    $in = str_repeat('?,', count($ids) - 1) . '?';
    $sql_price = "SELECT SUM(prix) as total_unit FROM prestations WHERE id IN ($in)";
    $stmt_price = $pdo->prepare($sql_price);
    $stmt_price->execute($ids);
    $res = $stmt_price->fetch();

    $prix_total = ($res['total_unit'] ?? 0) * $nb_pers;
    $ids_string = implode(',', $ids);

    $sql_insert = "INSERT INTO reservations_experiences 
                   (id_utilisateur, id_experience, id_prestation, date_experience, creneau, nb_personnes, prix_total, statut) 
                   VALUES (?, ?, ?, ?, ?, ?, ?, 'confirmee')";
    
    $stmt_insert = $pdo->prepare($sql_insert);
    if ($stmt_insert->execute([$user_id, $id_exp, $ids_string, $date_exp, $creneau, $nb_pers, $prix_total])) {
        header('Location: index.php?page=mes_reservations&success=booked');
    } else {
        header('Location: index.php?page=home&error=db_error');
    }
    exit();
}