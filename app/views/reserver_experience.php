<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once ROOT . '/config/db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php?page=home');
    exit();
}

$id_exp = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM experiences WHERE id = ?");
$stmt->execute([$id_exp]);
$exp = $stmt->fetch();

if (!$exp) { header('Location: index.php?page=home'); exit(); }

$stmt_presta = $pdo->prepare("SELECT * FROM prestations WHERE id_experience = ?");
$stmt_presta->execute([$id_exp]);
$prestations = $stmt_presta->fetchAll();

ob_start();
?>

<section class="py-5 bg-black text-white" style="padding-top: 120px !important; min-height: 90vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card bg-dark border-gold p-4 shadow-lg">
                    <div class="text-center mb-4">
                        <h6 class="gold-text text-uppercase mb-2" style="letter-spacing: 3px;">Votre Sélection sur-mesure</h6>
                        <h2 class="display-6 text-white fw-bold"><?= htmlspecialchars($exp['nom']) ?></h2>
                        <hr class="border-gold w-25 mx-auto">
                    </div>

                    <form action="index.php?page=process_reserve_exp" method="POST" class="p-3">
                        <input type="hidden" name="id_experience" value="<?= $exp['id'] ?>">
                        
                        <div class="row g-4">
                            <?php if($id_exp == 1): // --- RESTAURANT (Libre) --- ?>
                                <div class="col-md-4">
                                    <label class="form-label gold-text small text-uppercase">Entrée</label>
                                    <select name="id_entree" class="form-select bg-transparent text-white border-gold-soft dish-select">
                                        <option value="" data-prix="0">-- Aucune --</option>
                                        <?php foreach($prestations as $p): if($p['type_prestation'] === 'entree'): ?>
                                            <option value="<?= $p['id'] ?>" data-prix="<?= $p['prix'] ?>"><?= htmlspecialchars($p['nom_prestation']) ?> (<?= $p['prix'] ?>€)</option>
                                        <?php endif; endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label gold-text small text-uppercase">Plat</label>
                                    <select name="id_plat" class="form-select bg-transparent text-white border-gold-soft dish-select">
                                        <option value="" data-prix="0">-- Aucun --</option>
                                        <?php foreach($prestations as $p): if($p['type_prestation'] === 'plat'): ?>
                                            <option value="<?= $p['id'] ?>" data-prix="<?= $p['prix'] ?>"><?= htmlspecialchars($p['nom_prestation']) ?> (<?= $p['prix'] ?>€)</option>
                                        <?php endif; endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label gold-text small text-uppercase">Dessert</label>
                                    <select name="id_dessert" class="form-select bg-transparent text-white border-gold-soft dish-select">
                                        <option value="" data-prix="0">-- Aucun --</option>
                                        <?php foreach($prestations as $p): if($p['type_prestation'] === 'dessert'): ?>
                                            <option value="<?= $p['id'] ?>" data-prix="<?= $p['prix'] ?>"><?= htmlspecialchars($p['nom_prestation']) ?> (<?= $p['prix'] ?>€)</option>
                                        <?php endif; endforeach; ?>
                                    </select>
                                </div>

                            <?php elseif($id_exp == 2): // --- SPA (Libre) --- ?>
                                <div class="col-md-4">
                                    <label class="form-label gold-text small text-uppercase">Soin Corps</label>
                                    <select name="id_soin_corps" class="form-select bg-transparent text-white border-gold-soft dish-select">
                                        <option value="" data-prix="0">-- Aucun --</option>
                                        <?php foreach($prestations as $p): if($p['type_prestation'] === 'soin_corps'): ?>
                                            <option value="<?= $p['id'] ?>" data-prix="<?= $p['prix'] ?>"><?= htmlspecialchars($p['nom_prestation']) ?> (<?= $p['prix'] ?>€)</option>
                                        <?php endif; endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label gold-text small text-uppercase">Soin Visage</label>
                                    <select name="id_soin_visage" class="form-select bg-transparent text-white border-gold-soft dish-select">
                                        <option value="" data-prix="0">-- Aucun --</option>
                                        <?php foreach($prestations as $p): if($p['type_prestation'] === 'soin_visage'): ?>
                                            <option value="<?= $p['id'] ?>" data-prix="<?= $p['prix'] ?>"><?= htmlspecialchars($p['nom_prestation']) ?> (<?= $p['prix'] ?>€)</option>
                                        <?php endif; endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label gold-text small text-uppercase">Option Détente</label>
                                    <select name="id_option" class="form-select bg-transparent text-white border-gold-soft dish-select">
                                        <option value="" data-prix="0">-- Aucune --</option>
                                        <?php foreach($prestations as $p): if($p['type_prestation'] === 'option_detente'): ?>
                                            <option value="<?= $p['id'] ?>" data-prix="<?= $p['prix'] ?>"><?= htmlspecialchars($p['nom_prestation']) ?> (<?= $p['prix'] ?>€)</option>
                                        <?php endif; endforeach; ?>
                                    </select>
                                </div>

                            <?php else: // --- AUTRES --- ?>
                                <div class="col-md-12">
                                    <label class="form-label gold-text small text-uppercase">Prestation</label>
                                    <select name="id_prestation" class="form-select bg-transparent text-white border-gold-soft dish-select" required>
                                        <option value="" data-prix="0">-- Choisir --</option>
                                        <?php foreach($prestations as $p): ?>
                                            <option value="<?= $p['id'] ?>" data-prix="<?= $p['prix'] ?>"><?= htmlspecialchars($p['nom_prestation']) ?> (<?= $p['prix'] ?>€)</option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            <?php endif; ?>

                            <div class="col-md-6">
                                <label class="form-label gold-text small">DATE</label>
                                <input type="date" name="date_experience" class="form-control bg-transparent text-white border-gold-soft" required min="<?= date('Y-m-d') ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label gold-text small">PERSONNES</label>
                                <input type="number" name="nb_personnes" id="nb_personnes" class="form-control bg-transparent text-white border-gold-soft" value="1" min="1" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label gold-text small">CRÉNEAU</label>
                                <select name="creneau" class="form-select bg-transparent text-white border-gold-soft">
                                    <option value="Matin">Matin</option>
                                    <option value="Après-midi">Après-midi</option>
                                    <option value="Soirée">Soirée</option>
                                </select>
                            </div>
                        </div>

                        <div class="mt-5 p-4 bg-black border-gold-soft text-center rounded">
                            <h5 class="text-secondary text-uppercase small mb-2">Total estimé</h5>
                            <span class="display-5 gold-text fw-bold" id="total_display">0 €</span>
                        </div>

                        <button type="submit" class="btn btn-gold px-5 py-3 fw-bold w-100 mt-4">CONFIRMER LA RÉSERVATION</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    const selects = document.querySelectorAll('.dish-select');
    const nbInput = document.getElementById('nb_personnes');
    const display = document.getElementById('total_display');

    function calc() {
        let unitPrice = 0;
        selects.forEach(s => {
            const opt = s.options[s.selectedIndex];
            if (opt) unitPrice += parseFloat(opt.getAttribute('data-prix') || 0);
        });
        const total = unitPrice * (parseInt(nbInput.value) || 0);
        display.innerText = total.toLocaleString('fr-FR') + ' €';
    }
    selects.forEach(s => s.addEventListener('change', calc));
    nbInput.addEventListener('input', calc);
</script>

<?php 
$content = ob_get_clean(); 
include ROOT . '/app/views/layout.php'; 
?>