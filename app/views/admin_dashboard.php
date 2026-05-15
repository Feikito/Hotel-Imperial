<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once dirname(__DIR__, 2) . '/config/db.php';

// Sécurité : Accès réservé à l'admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 1) {
    header('Location: index.php?page=home&error=access_denied');
    exit();
}

$mois_selectionne = $_GET['month'] ?? date('Y-m');

ob_start();

// --- 1. CALCULS DES STATISTIQUES FILTRÉES ---
$stmt_suites = $pdo->prepare("SELECT SUM(prix_total) FROM reservations WHERE statut_reservation = 'confirmee' AND DATE_FORMAT(date_creation, '%Y-%m') = ?");
$stmt_suites->execute([$mois_selectionne]);
$ca_suites = $stmt_suites->fetchColumn() ?: 0;

$stmt_exp = $pdo->prepare("SELECT SUM(prix_total) FROM reservations_experiences WHERE statut_reservation = 'confirmee' AND DATE_FORMAT(date_experience, '%Y-%m') = ?");
$stmt_exp->execute([$mois_selectionne]);
$ca_exp = $stmt_exp->fetchColumn() ?: 0;

$ca_total = $ca_suites + $ca_exp;
$percent_suites = ($ca_total > 0) ? round(($ca_suites / $ca_total) * 100) : 0;
$percent_exp = ($ca_total > 0) ? round(($ca_exp / $ca_total) * 100) : 0;

// --- 2. TOP 3 CLIENTS VIP ---
$sql_vip = "SELECT u.prenom, u.nom, SUM(r.prix_total) as total_depense
            FROM utilisateurs u
            JOIN reservations r ON u.id = r.id_utilisateur
            WHERE r.statut_reservation = 'confirmee' AND DATE_FORMAT(r.date_creation, '%Y-%m') = ?
            GROUP BY u.id ORDER BY total_depense DESC LIMIT 3";
$stmt_vip = $pdo->prepare($sql_vip);
$stmt_vip->execute([$mois_selectionne]);
$vips = $stmt_vip->fetchAll();

// --- 3. RÉCUPÉRATION DES LISTES ---
$all_suites = $pdo->query("SELECT r.*, u.nom, u.prenom, u.photo, tc.nom_suite FROM reservations r JOIN utilisateurs u ON r.id_utilisateur = u.id JOIN types_chambres tc ON r.id_type_chambre = tc.id ORDER BY r.date_creation DESC")->fetchAll();

$all_exp = $pdo->query("SELECT re.*, u.nom, u.prenom, u.photo, e.nom as experience_nom FROM reservations_experiences re JOIN utilisateurs u ON re.id_utilisateur = u.id JOIN experiences e ON re.id_experience = e.id ORDER BY re.date_experience DESC")->fetchAll();

$avis_en_attente = $pdo->query("SELECT a.*, u.nom, u.prenom, u.photo FROM avis a JOIN utilisateurs u ON a.id_utilisateur = u.id WHERE a.statut = 'en_attente' ORDER BY a.date_publication DESC")->fetchAll();

$abonnes_news = $pdo->query("SELECT * FROM newsletter ORDER BY date_inscription DESC")->fetchAll();
?>

<style>
    .admin-body { padding-top: 160px !important; }
    .btn-print { border: 1px solid #d4af37; color: #d4af37; transition: 0.3s; }
    .btn-print:hover { background: #d4af37; color: black; }
    .gold-text { color: #d4af37 !important; }
    .border-gold { border: 1px solid #d4af37 !important; }
    .bg-gold { background-color: #d4af37 !important; }
    .img-profile-table { width: 35px; height: 35px; object-fit: cover; border: 1px solid #d4af37; border-radius: 50%; }
</style>

<div class="admin-body py-5 text-white">
    <div class="container">
        
        <div class="welcome-banner p-4 mb-5 shadow-lg border-start border-4 border-gold bg-dark d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h2 class="text-white">Panneau de Contrôle : <span class="gold-text"><?= htmlspecialchars($_SESSION['user_prenom']) ?></span></h2>
                <form method="GET" class="d-flex align-items-center mt-2">
                    <input type="hidden" name="page" value="dashboard">
                    <input type="month" name="month" value="<?= $mois_selectionne ?>" class="form-control form-control-sm bg-black text-gold border-secondary w-auto" onchange="this.form.submit()">
                </form>
            </div>
            <div class="text-md-end">
                <button onclick="window.print()" class="btn btn-print mb-2"><i class="fas fa-print me-2"></i> IMPRIMER</button>
                <div class="ca-display"><h3 class="gold-text m-0"><?= number_format($ca_total, 2, ',', ' ') ?> €</h3><small class="text-uppercase text-secondary">CA CONFIRMÉ</small></div>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-md-8 mb-4">
                <div class="card bg-dark border-gold p-4 h-100 shadow">
                    <h6 class="text-white text-uppercase mb-3 small">Répartition des Revenus</h6>
                    <div class="progress mb-3" style="height: 12px; background: #222;">
                        <div class="progress-bar bg-gold" style="width: <?= $percent_suites ?>%"></div>
                        <div class="progress-bar bg-info" style="width: <?= $percent_exp ?>%"></div>
                    </div>
                    <div class="row text-center mt-3">
                        <div class="col-6 border-end border-secondary"><span class="d-block gold-text fw-bold h4 m-0"><?= number_format($ca_suites, 2, ',', ' ') ?> €</span><small class="text-muted">SUITES (<?= $percent_suites ?>%)</small></div>
                        <div class="col-6"><span class="d-block text-info fw-bold h4 m-0"><?= number_format($ca_exp, 2, ',', ' ') ?> €</span><small class="text-muted">EXPÉRIENCES (<?= $percent_exp ?>%)</small></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-dark border-gold p-4 h-100 shadow">
                    <h6 class="gold-text text-uppercase mb-3 small"><i class="fas fa-crown me-2"></i>Top Clients VIP</h6>
                    <?php foreach($vips as $index => $vip): ?>
                        <div class="d-flex align-items-center mb-3">
                            <div class="badge bg-gold text-black me-3"><?= $index + 1 ?></div>
                            <div><p class="m-0 small fw-bold text-white"><?= htmlspecialchars($vip['prenom'] . ' ' . $vip['nom']) ?></p><small class="text-muted"><?= number_format($vip['total_depense'], 0) ?> €</small></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <h5 class="gold-text mb-3 text-uppercase"><i class="fas fa-comment-dots me-2"></i> Avis en attente</h5>
        <div class="table-responsive mb-5 shadow-sm">
            <table class="table table-dark align-middle border-gold">
                <thead class="bg-dark text-gold"><tr><th>CLIENT</th><th>NOTE</th><th>MESSAGE</th><th class="text-center">ACTIONS</th></tr></thead>
                <tbody>
                    <?php if(empty($avis_en_attente)): ?>
                        <tr><td colspan="4" class="text-center text-secondary py-4 italic">Aucun avis à modérer.</td></tr>
                    <?php else: ?>
                        <?php foreach($avis_en_attente as $av): ?>
                        <tr>
                            <td><img src="assets/img/profiles/<?= $av['photo'] ?: 'default.jpg' ?>" class="img-profile-table me-2"><?= htmlspecialchars($av['prenom'] . ' ' . $av['nom']) ?></td>
                            <td class="text-warning"><?= str_repeat('⭐', $av['note']) ?></td>
                            <td class="small italic" style="max-width: 300px;"><?= htmlspecialchars($av['commentaire']) ?></td>
                            <td class="text-center">
                                <form action="index.php?page=admin_avis_action" method="POST" class="d-inline">
                                    <input type="hidden" name="id_avis" value="<?= $av['id'] ?>"><input type="hidden" name="action" value="approuver">
                                    <button type="submit" class="btn btn-sm btn-success">Approuver</button>
                                </form>
                                <form action="index.php?page=admin_avis_action" method="POST" class="d-inline">
                                    <input type="hidden" name="id_avis" value="<?= $av['id'] ?>"><input type="hidden" name="action" value="supprimer">
                                    <button type="submit" class="btn btn-sm btn-outline-danger ms-1">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <h5 class="gold-text mb-3 text-uppercase"><i class="fas fa-bed me-2"></i> Réservations Suites</h5>
        <div class="table-responsive mb-5 shadow-sm">
             <table class="table table-dark align-middle border-gold">
                <thead class="bg-gold text-black"><tr><th>CLIENT</th><th>SUITE</th><th>DATES</th><th>MONTANT</th><th>STATUT</th></tr></thead>
                <tbody>
                    <?php foreach($all_suites as $res): ?>
                    <tr>
                        <td class="d-flex align-items-center">
                            <img src="assets/img/profiles/<?= $res['photo'] ?: 'default.jpg' ?>" class="img-profile-table me-2">
                            <?= htmlspecialchars($res['prenom'] . ' ' . $res['nom']) ?>
                        </td>
                        <td><?= htmlspecialchars($res['nom_suite']) ?></td>
                        <td><?= date('d/m', strtotime($res['date_arrivee'])) ?> - <?= date('d/m', strtotime($res['date_depart'])) ?></td>
                        <td class="gold-text fw-bold"><?= number_format($res['prix_total'], 2) ?> €</td>
                        <td><span class="badge <?= $res['statut_reservation'] == 'confirmee' ? 'bg-success' : 'bg-warning text-black' ?>"><?= strtoupper($res['statut_reservation']) ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <h5 class="gold-text mb-3 text-uppercase"><i class="fas fa-utensils me-2"></i> Réservations Expériences</h5>
        <div class="table-responsive mb-5 shadow-sm">
            <table class="table table-dark align-middle border-gold">
                <thead class="bg-gold text-black"><tr><th>CLIENT</th><th>EXPÉRIENCE</th><th>SÉLECTION</th><th>DATE</th><th>STATUT</th></tr></thead>
                <tbody>
                    <?php foreach($all_exp as $exp): ?>
                    <tr>
                        <td class="d-flex align-items-center">
                            <img src="assets/img/profiles/<?= $exp['photo'] ?: 'default.jpg' ?>" class="img-profile-table me-2">
                            <?= htmlspecialchars($exp['prenom'] . ' ' . $exp['nom']) ?>
                        </td>
                        <td><?= htmlspecialchars($exp['experience_nom']) ?></td>
                        <td class="small">
                            <?php 
                            if (!empty($exp['id_prestation'])) {
                                $ids = explode(',', $exp['id_prestation']);
                                $in = str_repeat('?,', count($ids) - 1) . '?';
                                $stmt_p = $pdo->prepare("SELECT nom_prestation FROM prestations WHERE id IN ($in)");
                                $stmt_p->execute($ids);
                                echo implode(', ', $stmt_p->fetchAll(PDO::FETCH_COLUMN));
                            } else { echo "N/A"; }
                            ?>
                        </td>
                        <td><?= date('d/m/Y', strtotime($exp['date_experience'])) ?></td>
                        <td><span class="badge <?= $exp['statut_reservation'] == 'confirmee' ? 'bg-success' : 'bg-warning text-black' ?>"><?= strtoupper($exp['statut_reservation']) ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <h5 class="gold-text mb-3 text-uppercase"><i class="fas fa-envelope-open-text me-2"></i> Inscrits Newsletter</h5>
        <div class="table-responsive mb-5 shadow-sm">
            <table class="table table-dark align-middle border-gold">
                <thead class="bg-dark text-gold"><tr><th>#</th><th>EMAIL</th><th>INSCRIT LE</th><th class="text-center">ACTION</th></tr></thead>
                <tbody>
                    <?php if(empty($abonnes_news)): ?>
                        <tr><td colspan="4" class="text-center text-secondary py-4 italic">Aucun abonné.</td></tr>
                    <?php else: ?>
                        <?php foreach($abonnes_news as $idx => $ab): ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($ab['email']) ?></td>
                            <td><?= date('d/m/Y', strtotime($ab['date_inscription'])) ?></td>
                            <td class="text-center"><a href="mailto:<?= $ab['email'] ?>" class="btn btn-sm btn-outline-info border-0"><i class="fas fa-paper-plane"></i></a></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>
<?php $content = ob_get_clean(); include 'layout.php'; ?>