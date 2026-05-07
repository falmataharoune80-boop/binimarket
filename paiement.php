<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit();
}

$user_id    = $_SESSION['user_id'];
$annonce_id = isset($_GET['annonce_id']) ? intval($_GET['annonce_id']) : 0;

if ($annonce_id == 0) {
    header("Location: index.php");
    exit();
}

// Récupérer l'annonce
$annonce_result = mysqli_query($conn, "SELECT a.*, u.nom, u.prenom, u.mode_paiement, u.numero_paiement 
                                       FROM annonces a 
                                       JOIN users u ON a.user_id = u.id 
                                       WHERE a.id=$annonce_id");
$annonce = mysqli_fetch_assoc($annonce_result);

if (!$annonce) {
    header("Location: index.php");
    exit();
}

$succes = '';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode          = mysqli_real_escape_string($conn, $_POST['mode_paiement']);
    $numero        = mysqli_real_escape_string($conn, trim($_POST['numero_acheteur']));
    $montant       = floatval($_POST['montant']);

    if (empty($mode) || empty($numero)) {
        $erreur = "Veuillez remplir tous les champs.";
    } elseif ($montant <= 0) {
        $erreur = "Montant invalide.";
    } else {
        $succes = "paye";
    }
}

include 'includes/header.php';
?>

<div style="max-width:600px; margin:40px auto; padding:0 20px;">

    <?php if ($succes === 'paye'): ?>
        <!-- PAGE DE CONFIRMATION -->
        <div style="background:white; border-radius:16px; padding:40px; text-align:center;
                    box-shadow:0 4px 20px rgba(0,0,0,0.08);">
            <div style="font-size:70px; margin-bottom:16px;">✅</div>
            <h2 style="color:#1E8449; margin-bottom:10px;">Paiement Initié !</h2>
            <p style="color:#555; font-size:15px; margin-bottom:20px;">
                Votre demande de paiement a été envoyée.<br>
                Vous allez recevoir une notification sur votre téléphone pour confirmer.
            </p>

            <div style="background:#f4f6f9; border-radius:12px; padding:20px; margin-bottom:24px; text-align:left;">
                <p style="font-size:14px; color:#555; margin-bottom:8px;">
                    📢 <strong>Annonce :</strong> <?= htmlspecialchars($annonce['titre']) ?>
                </p>
                <p style="font-size:14px; color:#555; margin-bottom:8px;">
                    💰 <strong>Montant :</strong> 
                    <span style="color:#1E8449; font-weight:bold;">
                        <?= number_format($_POST['montant'], 0, ',', ' ') ?> FCFA
                    </span>
                </p>
                <p style="font-size:14px; color:#555; margin-bottom:8px;">
                    📱 <strong>Mode :</strong> <?= htmlspecialchars($_POST['mode_paiement']) ?>
                </p>
                <p style="font-size:14px; color:#555;">
                    📞 <strong>Votre numéro :</strong> <?= htmlspecialchars($_POST['numero_acheteur']) ?>
                </p>
            </div>

            <div style="background:#fff3cd; border-radius:10px; padding:14px; margin-bottom:24px; font-size:13px; color:#856404;">
                ⚠️ Confirmez le paiement sur votre téléphone pour finaliser la transaction.
            </div>

            <a href="annonce.php?id=<?= $annonce_id ?>"
               style="display:inline-block; background:#1A3C6E; color:white; padding:12px 30px;
                      border-radius:10px; font-weight:bold; text-decoration:none;">
                ← Retour à l'annonce
            </a>
        </div>

    <?php else: ?>
        <!-- FORMULAIRE DE PAIEMENT -->
        <div style="background:white; border-radius:16px; padding:36px;
                    box-shadow:0 4px 20px rgba(0,0,0,0.08);">

            <h2 style="color:#1A3C6E; text-align:center; margin-bottom:6px;">💳 Paiement</h2>
            <p style="text-align:center; color:#888; font-size:13px; margin-bottom:24px;">
                Paiement sécurisé via Mobile Money
            </p>

            <!-- Résumé annonce -->
            <div style="background:#f4f6f9; border-radius:12px; padding:16px; margin-bottom:24px;">
                <p style="font-weight:bold; color:#1A3C6E; margin-bottom:6px;">
                    📢 <?= htmlspecialchars($annonce['titre']) ?>
                </p>
                <p style="font-size:22px; font-weight:bold; color:#1E8449; margin-bottom:4px;">
                    <?= number_format($annonce['prix'], 0, ',', ' ') ?> FCFA
                </p>
                <p style="font-size:13px; color:#666;">
                    Vendeur : <?= htmlspecialchars($annonce['prenom'].' '.$annonce['nom']) ?>
                    <?php if ($annonce['numero_paiement']): ?>
                        — 📞 <?= htmlspecialchars($annonce['numero_paiement']) ?>
                    <?php endif; ?>
                </p>
            </div>

            <?php if ($erreur): ?>
                <div class="alert alert-error"><?= $erreur ?></div>
            <?php endif; ?>

            <form method="POST" action="paiement.php?annonce_id=<?= $annonce_id ?>">
                <input type="hidden" name="montant" value="<?= $annonce['prix'] ?>">

                <!-- Choix du mode -->
                <div class="form-group">
                    <label style="font-weight:bold; margin-bottom:12px; display:block;">
                        Choisissez votre mode de paiement *
                    </label>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">

                        <label style="cursor:pointer;">
                            <input type="radio" name="mode_paiement" value="Orange Money" required
                                   style="display:none;" class="radio-mode">
                            <div class="mode-card" style="border:2px solid #ddd; border-radius:12px;
                                        padding:16px; text-align:center; transition:all 0.2s;">
                                <div style="font-size:36px; margin-bottom:8px;">🟠</div>
                                <div style="font-weight:bold; color:#FF6600;">Orange Money</div>
                                <div style="font-size:12px; color:#888; margin-top:4px;">*144#</div>
                            </div>
                        </label>

                        <label style="cursor:pointer;">
                            <input type="radio" name="mode_paiement" value="MTN Mobile Money" required
                                   style="display:none;" class="radio-mode">
                            <div class="mode-card" style="border:2px solid #ddd; border-radius:12px;
                                        padding:16px; text-align:center; transition:all 0.2s;">
                                <div style="font-size:36px; margin-bottom:8px;">🟡</div>
                                <div style="font-weight:bold; color:#FFCC00;">MTN Mobile Money</div>
                                <div style="font-size:12px; color:#888; margin-top:4px;">*126#</div>
                            </div>
                        </label>

                    </div>
                </div>

                <div class="form-group">
                    <label>Votre numéro Mobile Money *</label>
                    <input type="text" name="numero_acheteur"
                           placeholder="Ex: 699000000 ou 677000000" required
                           style="font-size:16px;">
                </div>

                <div style="background:#e8f8f5; border-radius:10px; padding:14px; margin-bottom:20px; font-size:13px; color:#1E8449;">
                    🔒 Votre paiement est sécurisé. Vous recevrez une notification sur votre téléphone pour confirmer.
                </div>

                <button type="submit" class="btn-submit">
                    💳 Payer <?= number_format($annonce['prix'], 0, ',', ' ') ?> FCFA
                </button>

                <div class="form-link" style="margin-top:14px;">
                    <a href="annonce.php?id=<?= $annonce_id ?>">← Retour à l'annonce</a>
                </div>
            </form>
        </div>
    <?php endif; ?>
</div>

<style>
.radio-mode:checked + .mode-card {
    border-color: #1A3C6E !important;
    background: #f0f4ff;
}
.mode-card:hover {
    border-color: #2E86C1 !important;
}
</style>

<script>
document.querySelectorAll('.radio-mode').forEach(radio => {
    radio.addEventListener('change', () => {
        document.querySelectorAll('.mode-card').forEach(card => {
            card.style.borderColor = '#ddd';
            card.style.background  = 'white';
        });
        if (radio.checked) {
            radio.nextElementSibling.style.borderColor = '#1A3C6E';
            radio.nextElementSibling.style.background  = '#f0f4ff';
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>