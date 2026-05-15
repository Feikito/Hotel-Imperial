<?php 
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?page=connexion');
    exit();
}

$id_user = $_SESSION['user_id'];
ob_start(); 

// 1. RÉCUPÉRATION DES SÉJOURS (Suites)
$sql_suites = "SELECT r.*, tc.nom_suite 
               FROM reservations r
               JOIN types_chambres tc ON r.id_type_chambre = tc.id
               WHERE r.id_utilisateur = ?
               ORDER BY r.date_creation DESC";
$stmt_suites = $pdo->prepare($sql_suites);
$stmt_suites->execute([$id_user]);
$reservations_suites = $stmt_suites->fetchAll();

// 2. RÉCUPÉRATION DES EXPÉRIENCES (Resto/Spa)
$sql_exp = "SELECT r.*, e.nom as experience_nom 
            FROM reservations_experiences r
            JOIN experiences e ON r.id_experience = e.id
            WHERE r.id_utilisateur = ?
            ORDER BY r.date_experience DESC";
$stmt_exp = $pdo->prepare($sql_exp);
$stmt_exp->execute([$id_user]);
$reservations_exp = $stmt_exp->fetchAll();
?>

<style>
    /* Style spécifique pour le bouton d'envoi d'avis */
    .btn-submit-avis {
        background-color: #d4af37 !important;
        color: #000 !important;
        border: 2px solid #d4af37 !important;
        font-weight: bold;
        transition: all 0.3s ease;
    }
    .btn-submit-avis:hover {
        background-color: transparent !important;
        color: #d4af37 !important;
    }
    .form-select, .form-control {
        border: 1px solid #d4af37 !important;
    }
</style>

<section class="py-5 bg-black text-white" style="min-height: 80vh; padding-top: 180px !important;">
    <div class="container">
        
        <h2 class="gold-text mb-5 text-uppercase mt-md-4" style="letter-spacing: 3px; border-bottom: 1px solid #d4af37; display: inline-block; padding-bottom: 10px;">
            Mes Séjours Imperial Palace
        </h2>
        
        <?php if (empty($reservations_suites)): ?>
            <p class="text-secondary italic mb-5">Aucun séjour prévu pour le moment.</p>
        <?php else: ?>
            <div class="table-responsive mb-5 shadow-lg">
                <table class="table table-dark align-middle border-gold">
                    <thead>
                        <tr class="gold-text">
                            <th>DATE RÉSERVATION</th>
                            <th>SUITE</th>
                            <th>DATE D'ARRIVÉE</th>
                            <th>TOTAL</th>
                            <th class="text-center">STATUT</th>
                            <th class="text-center">ANNULATION</th> 
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($reservations_suites as $res): 
                            $date_arrivee = new DateTime($res['date_arrivee']);
                            $maintenant = new DateTime();
                            $intervalle = $maintenant->diff($date_arrivee);
                            $heures_restantes = ($intervalle->days * 24) + $intervalle->h;
                            $peut_annuler = ($intervalle->invert == 0 && $heures_restantes >= 24);
                        ?>
                            <tr>
                                <td class="small text-secondary"><?= date('d/m/Y', strtotime($res['date_creation'])) ?></td>
                                <td class="text-white fw-bold"><?= htmlspecialchars($res['nom_suite']) ?></td> 
                                <td><?= date('d/m/Y', strtotime($res['date_arrivee'])) ?></td>
                                <td class="gold-text fw-bold"><?= number_format($res['prix_total'], 2, ',', ' ') ?> €</td>
                                <td class="text-center">
                                    <span class="badge border <?= $res['statut_reservation'] == 'confirmee' ? 'border-success text-success' : 'border-danger text-danger' ?> px-3 py-2">
                                        <?= strtoupper($res['statut_reservation'] ?? 'en_attente') ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php if($peut_annuler && $res['statut_reservation'] != 'annulee'): ?>
                                        <form action="index.php?page=annuler_reservation" method="POST">
                                            <input type="hidden" name="id_reservation" value="<?= $res['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Annuler</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-secondary small">Non annulable</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <h2 class="gold-text mb-4 text-uppercase mt-5" style="letter-spacing: 2px;">Mes Expériences (Resto & Spa)</h2>

        <?php if (empty($reservations_exp)): ?>
            <p class="text-secondary italic mb-5">Aucune expérience réservée.</p>
        <?php else: ?>
            <div class="table-responsive shadow-lg mb-5">
                <table class="table table-dark align-middle border-gold">
                    <thead>
                        <tr class="gold-text">
                            <th>EXPÉRIENCE</th>
                            <th>VOTRE SÉLECTION</th>
                            <th>DATE & CRÉNEAU</th>
                            <th class="text-center">STATUT</th>
                            <th class="text-end">TOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($reservations_exp as $re): ?>
                            <tr>
                                <td class="text-white fw-bold"><?= htmlspecialchars($re['experience_nom']) ?></td>
                                <td>
                                    <div class="small text-secondary">
                                        <?php 
                                        $presta_val = $re['id_prestation'] ?? ''; 
                                        if (!empty($presta_val)) {
                                            $ids = explode(',', $presta_val);
                                            $in = str_repeat('?,', count($ids) - 1) . '?';
                                            $stmt_p = $pdo->prepare("SELECT nom_prestation FROM prestations WHERE id IN ($in)");
                                            $stmt_p->execute($ids);
                                            $noms = $stmt_p->fetchAll(PDO::FETCH_COLUMN);
                                            echo implode(' • ', array_map('htmlspecialchars', $noms));
                                        } else {
                                            echo "Aucune sélection spécifique";
                                        }
                                        ?>
                                    </div>
                                </td>
                                <td>
                                    <?= date('d/m/Y', strtotime($re['date_experience'])) ?> <br> 
                                    <span class="badge border-secondary text-secondary"><?= htmlspecialchars($re['creneau']) ?></span>
                                </td>
                                <td class="text-center">
                                    <?php 
                                        $st = $re['statut_reservation'] ?? 'en_attente';
                                        $color = ($st == 'confirmee') ? 'border-success text-success' : 'border-warning text-warning';
                                        if($st == 'annulee') $color = 'border-danger text-danger';
                                    ?>
                                    <span class="badge border <?= $color ?> px-2 py-1" style="font-size: 0.75rem;">
                                        <?= strtoupper($st) ?>
                                    </span>
                                </td>
                                <td class="gold-text text-end fw-bold"><?= number_format($re['prix_total'], 2, ',', ' ') ?> €</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <div class="row mt-5 pt-5 border-top border-gold">
            <div class="col-lg-8 mx-auto">
                <div class="card bg-dark border-gold p-4 shadow-lg">
                    <div class="text-center mb-4">
                        <h3 class="gold-text text-uppercase" style="letter-spacing: 2px;">Votre Expérience Nous Importe</h3>
                        <p class="text-secondary small">Partagez votre ressenti sur l'Imperial Palace</p>
                    </div>

                    <form action="index.php?page=avis_traitement" method="POST">
                        <div class="row text-start">
                            <div class="col-md-4 mb-3">
                                <label class="gold-text small mb-2 d-block text-uppercase">Note d'excellence</label>
                                <select name="note" class="form-select bg-black text-white shadow-none">
                                    <option value="5">⭐⭐⭐⭐⭐ (Excellent)</option>
                                    <option value="4">⭐⭐⭐⭐ (Très Bien)</option>
                                    <option value="3">⭐⭐⭐ (Bien)</option>
                                    <option value="2">⭐⭐ (Moyen)</option>
                                    <option value="1">⭐ (Décevant)</option>
                                </select>
                            </div>
                            <div class="col-md-8 mb-3">
                                <label class="gold-text small mb-2 d-block text-uppercase">Commentaire</label>
                                <textarea name="commentaire" class="form-control bg-black text-white" rows="3" placeholder="Racontez votre expérience au Palace..." required></textarea>
                            </div>
                        </div>
                        <div class="text-center mt-3">
                            <button type="submit" class="btn btn-submit-avis px-5 py-3 text-uppercase shadow">
                                <i class="fas fa-paper-plane me-2"></i> Envoyer mon témoignage
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</section>

<?php 
$content = ob_get_clean(); 
include 'layout.php'; 
?>