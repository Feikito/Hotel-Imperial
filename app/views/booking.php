<?php 
// 1. Démarrage de la session et connexion
if (session_status() === PHP_SESSION_NONE) session_start();
require_once dirname(__DIR__, 2) . '/config/db.php';

// 2. On prépare le contenu pour le layout (la partie qui s'affiche)
ob_start(); 

// On récupère les types de suites pour le menu déroulant
$query = $pdo->query("SELECT id, nom_suite, prix_nuit FROM types_chambres");
$suites = $query->fetchAll();
?>

<section class="py-5 bg-black text-white" style="margin-top: 100px;">
    <div class="container">
        <h2 class="gold-text text-center mb-5 text-uppercase" style="letter-spacing: 3px;">Réserver votre séjour</h2>
        
        <div class="row justify-content-center">
            <div class="col-md-8 p-5 border-gold bg-dark shadow-lg">
                <form action="index.php?page=confirm_booking" method="POST">
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="gold-text small fw-bold">VOTRE NOM</label>
                            <input type="text" class="form-control bg-transparent text-white border-gold py-2" 
                                   value="<?= isset($_SESSION['user_nom']) ? ($_SESSION['user_prenom'] . ' ' . $_SESSION['user_nom']) : 'Client Invité' ?>" 
                                   <?= isset($_SESSION['user_id']) ? 'readonly' : '' ?>>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="gold-text small fw-bold">CHOISIR UNE SUITE</label>
                            <select name="id_type_chambre" class="form-select bg-transparent text-white border-gold py-2">
                                <?php foreach($suites as $suite): ?>
                                    <option value="<?= $suite['id'] ?>" class="text-dark">
                                        <?= $suite['nom_suite'] ?> (<?= number_format($suite['prix_nuit'], 0, '.', ' ') ?> € / nuit)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="gold-text small fw-bold">DATE D'ARRIVÉE</label>
                            <input type="date" name="date_arrivee" class="form-control bg-transparent text-white border-gold py-2" required>
                        </div>
                        <div class="col-md-6">
                            <label class="gold-text small fw-bold">DATE DE DÉPART</label>
                            <input type="date" name="date_depart" class="form-control bg-transparent text-white border-gold py-2" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-gold w-100 py-3 fw-bold text-uppercase mt-3">Confirmer la Réservation</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php 
// 3. On envoie tout ça dans le layout.php
$content = ob_get_clean(); 
include 'layout.php'; 
?>