<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_reservation'], $_POST['action'])) {
    $id_res = $_POST['id_reservation'];
    $action = $_POST['action'];

    // 1. RÉCUPÉRER LES INFOS DU CLIENT AVANT DE VALIDER
    // On a besoin de son email, son prénom et le nom de la suite
    $sql_info = "SELECT u.email, u.prenom, tc.nom_suite 
                 FROM reservations r
                 JOIN utilisateurs u ON r.id_utilisateur = u.id
                 JOIN types_chambres tc ON r.id_type_chambre = tc.id
                 WHERE r.id = ?";
    $stmt_info = $pdo->prepare($sql_info);
    $stmt_info->execute([$id_res]);
    $client = $stmt_info->fetch();

    if ($client) {
        $nouveau_statut = ($action === 'confirmer') ? 'confirmee' : 'annulee';

        // 2. MISE À JOUR EN BASE DE DONNÉES
        $sql_update = "UPDATE reservations SET statut_reservation = ? WHERE id = ?";
        $stmt_update = $pdo->prepare($sql_update);
        
        if ($stmt_update->execute([$nouveau_statut, $id_res])) {
            
            // 3. ENVOI DE L'EMAIL RÉEL
            $to = $client['email'];
            $subject = ($action === 'confirmer') ? "Confirmation de séjour - Imperial Palace" : "Mise à jour de votre réservation";
            
            // Design de l'email en HTML
            $message = "
            <html>
            <head>
                <title>Imperial Palace</title>
            </head>
            <body style='background-color: #000; color: #fff; font-family: Arial, sans-serif; padding: 20px;'>
                <div style='border: 2px solid #d4af37; padding: 20px; text-align: center;'>
                    <h1 style='color: #d4af37;'>Bonjour " . htmlspecialchars($client['prenom']) . ",</h1>";
            
            if ($action === 'confirmer') {
                $message .= "
                    <p>Nous avons le plaisir de vous informer que votre réservation pour la <strong>" . htmlspecialchars($client['nom_suite']) . "</strong> a été <strong>VALIDÉE</strong>.</p>
                    <p>Notre équipe prépare votre arrivée pour vous offrir une expérience royale.</p>";
            } else {
                $message .= "
                    <p>Nous vous informons que votre demande de réservation pour la " . htmlspecialchars($client['nom_suite']) . " a été refusée ou annulée.</p>
                    <p>N'hésitez pas à nous contacter pour plus d'informations.</p>";
            }

            $message .= "
                    <p style='margin-top: 30px;'>Cordialement,<br><strong>La Direction du Palais Impérial</strong></p>
                </div>
            </body>
            </html>";

            // En-têtes pour envoyer du HTML
            $headers = "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            $headers .= "From: Direction Imperial Palace <direction@ton-domaine.com>" . "\r\n";

            // ENVOI RÉEL
            mail($to, $subject, $message, $headers);

            header('Location: index.php?page=admin_dashboard&success=1');
        }
    }
    exit();

    
}