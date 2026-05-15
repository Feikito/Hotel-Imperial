<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/db.php';

/**
 * CONTRÔLEUR D'ANNULATION SÉCURISÉ - LE PALAIS IMPÉRIAL
 */

// 1. SÉCURITÉ DE BASE : On vérifie la méthode POST, l'ID de réservation et la session active
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id_reservation']) || !isset($_SESSION['user_id'])) {
    header('Location: index.php?page=mes_reservations');
    exit();
}

$id_res = $_POST['id_reservation'];
$user_id = $_SESSION['user_id'];
// Nettoyage du motif pour éviter les injections XSS
$motif = !empty($_POST['motif_annulation']) ? htmlspecialchars($_POST['motif_annulation']) : 'Aucun motif fourni';

// 2. RÉCUPÉRATION DES INFOS : On vérifie l'existence, la date et l'appartenance de la réservation
$sql = "SELECT r.*, u.email, u.prenom, tc.nom_suite 
        FROM reservations r
        JOIN utilisateurs u ON r.id_utilisateur = u.id
        JOIN types_chambres tc ON r.id_type_chambre = tc.id
        WHERE r.id = ? AND r.id_utilisateur = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id_res, $user_id]);
$res = $stmt->fetch();

if ($res) {
    // Si la réservation est déjà marquée comme annulée, on stop
    if ($res['statut_reservation'] === 'annulee') {
        header('Location: index.php?page=mes_reservations');
        exit();
    }

    // 3. DOUBLE SÉCURITÉ TEMPORELLE (Calcul des 24h avant l'arrivée)
    $date_arrivee = new DateTime($res['date_arrivee']);
    $maintenant = new DateTime();
    $intervalle = $maintenant->diff($date_arrivee);
    
    // Calcul total d'heures (jours * 24 + heures restantes)
    $heures_restantes = ($intervalle->days * 24) + $intervalle->h;

    // Condition : La date doit être future (invert == 0) et le délai >= 24h
    if ($intervalle->invert == 0 && $heures_restantes >= 24) {
        
        // 4. MISE À JOUR DE LA BASE DE DONNÉES
        $sql_update = "UPDATE reservations SET statut_reservation = 'annulee', motif_annulation = ? WHERE id = ?";
        $stmt_update = $pdo->prepare($sql_update);
        
        if ($stmt_update->execute([$motif, $id_res])) {
            
            // 5. ENVOI DU MAIL DE CONFIRMATION (Format HTML Prestige)
            $to = $res['email'];
            $subject = "Confirmation d'annulation - Le Palais Impérial";
            
            // Design du mail
            $message = "
            <html>
            <body style='background-color: #0f0f0f; color: #ffffff; font-family: sans-serif; padding: 40px;'>
                <div style='max-width: 600px; margin: auto; border: 2px solid #d4af37; padding: 30px; border-radius: 10px; background: #1a1a1a;'>
                    <h1 style='color: #d4af37; text-align: center; border-bottom: 1px solid #d4af37; padding-bottom: 20px;'>LE PALAIS IMPÉRIAL</h1>
                    <p style='font-size: 16px;'>Bonjour " . $res['prenom'] . ",</p>
                    <p style='font-size: 14px; line-height: 1.6;'>Nous vous confirmons l'annulation de votre séjour pour la suite : <br>
                    <strong style='color: #d4af37;'>" . $res['nom_suite'] . "</strong> prévue le " . date('d/m/Y', strtotime($res['date_arrivee'])) . ".</p>
                    
                    <div style='background: #333; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                        <p style='margin: 0; font-size: 13px; color: #ccc;'><strong>Motif enregistré :</strong><br>
                        <em>\"" . htmlspecialchars_decode($motif) . "\"</em></p>
                    </div>

                    <p style='font-size: 12px; color: #888; text-align: center;'>Nous espérons vous revoir très bientôt parmi nos hôtes de prestige.</p>
                </div>
            </body>
            </html>";

            // En-têtes pour le format HTML
            $headers = "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            $headers .= "From: Direction du Palais <no-reply@palais-imperial.com>" . "\r\n";

            // Envoi effectif
            @mail($to, $subject, $message, $headers);

            // Redirection avec message de succès
            header('Location: index.php?page=mes_reservations&success=cancelled');
        } else {
            header('Location: index.php?page=mes_reservations&error=db_error');
        }
    } else {
        // Tentative d'annulation hors délai (Moins de 24h)
        header('Location: index.php?page=mes_reservations&error=too_late');
    }
} else {
    // Réservation introuvable ou n'appartient pas au client connecté
    header('Location: index.php?page=mes_reservations&error=not_found');
}
exit();