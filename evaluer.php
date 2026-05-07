<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit();
}

$user_id    = $_SESSION['user_id'];
$annonce_id = isset($_GET['annonce_id']) ? intval($_GET['annonce_id']) : 0;
$evalue_id  = isset($_GET['evalue_id'])  ? intval($_GET['evalue_id'])  : 0;

// Vérifications
if ($annonce_id == 0 || $evalue_id == 0 || $evalue_id == $user_id) {
    header("Location: index.php");
    exit();
}

// Vérifier si déjà évalué
$deja = mysqli_query($conn, "SELECT id FROM evaluations WHERE evaluateur_id=$user_id AND annonce_id=$annonce_id");
if (mysqli_num_rows($deja) > 0) {
    header("Location: annonce.php?id=$annonce_id&deja=1");
    exit();
}

// Récupérer infos vendeur et annonce
$vendeur_result = mysqli_query($conn, "SELECT * FROM users WHERE id=$evalue_id");
$vendeur = mysqli_fetch_assoc($vendeur_result);

$annonce_result = mysqli_query($conn, "SELECT * FROM annonces WHERE id=$annonce_id");
$annonce = mysqli_fetch_assoc($annonce_result);

$erreur = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $note        = intval($_POST['note']);
    $commentaire = mysqli_real_escape_string($conn, trim($_POST['commentaire']));

    if ($note < 1 || $note > 5) {
        $erreur = "Veuillez choisir une note entre 1 et 5.";
    } else {
        $sql = "INSERT INTO evaluations (evaluateur_id, evalue_id, annonce_id, note, commentaire)
                VALUES ('$user_id', '$evalue_id', '$annonce_id', '$note', '$commentaire')";

        if (mysqli_query($conn, $sql)) {
            $succes = "Évaluation envoyée avec succès !";
        } else {
            $erreur = "Erreur lors de l'envoi.";
        }
    }
}

include 'includes/header.php';
?>

<div class="form-container" style="max-width:550px;">
    <h2>⭐ Évaluer le vendeur</h2>

    <?php if ($vendeur): ?>
        <div style="background:#f4f6f9; border-radius:10px; padding:14px; margin-bottom:20px; text-align:center;">
            <p style="font-weight:bold; color:#1A3C6E; font-size:16px;">
                👤 <?= htmlspecialchars($vendeur['prenom'].' '.$vendeur['nom']) ?>
            </p>
            <p style="font-size:13px; color:#666; margin-top:4px;">
                📢 <?= htmlspecialchars($annonce['titre']) ?>
            </p>
        </div>
    <?php endif; ?>

    <?php if ($erreur): ?>
        <div class="alert alert-error"><?= $erreur ?></div>
    <?php endif; ?>

    <?php if ($succes): ?>
        <div class="alert alert-success">
            <?= $succes ?> <a href="annonce.php?id=<?= $annonce_id ?>">Retour à l'annonce</a>
        </div>
    <?php else: ?>

    <form method="POST" action="evaluer.php?annonce_id=<?= $annonce_id ?>&evalue_id=<?= $evalue_id ?>">

        <!-- Étoiles interactives -->
        <div class="form-group" style="text-align:center;">
            <label style="display:block; margin-bottom:12px;">Note *</label>
            <div style="display:flex; justify-content:center; gap:10px; margin-bottom:10px;">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <label style="cursor:pointer; font-size:36px;">
                        <input type="radio" name="note" value="<?= $i ?>"
                               style="display:none;" required>
                        <span class="etoile">☆</span>
                    </label>
                <?php endfor; ?>
            </div>
            <p style="font-size:12px; color:#888;">Cliquez sur une étoile pour noter</p>
        </div>

        <div class="form-group">
            <label>Commentaire (optionnel)</label>
            <textarea name="commentaire" rows="3"
                      placeholder="Décrivez votre expérience avec ce vendeur..."
                      maxlength="300"></textarea>
        </div>

        <button type="submit" class="btn-submit">⭐ Envoyer l'évaluation</button>

        <div class="form-link">
            <a href="annonce.php?id=<?= $annonce_id ?>">← Retour à l'annonce</a>
        </div>

    </form>
    <?php endif; ?>
</div>

<style>
.etoile { color: #ccc; transition: color 0.2s; }
input[type="radio"]:checked ~ span { color: #f1c40f; }

/* Étoiles interactives JS */
.etoile.active { color: #f1c40f; }
</style>

<script>
const labels = document.querySelectorAll('.etoile');
const radios = document.querySelectorAll('input[name="note"]');

radios.forEach((radio, index) => {
    radio.addEventListener('change', () => {
        labels.forEach((star, i) => {
            star.classList.toggle('active', i <= index);
        });
    });
});

// Hover effect
document.querySelectorAll('label').forEach((label, index) => {
    label.addEventListener('mouseover', () => {
        labels.forEach((star, i) => {
            star.style.color = i <= index ? '#f1c40f' : '#ccc';
        });
    });
    label.addEventListener('mouseout', () => {
        labels.forEach((star, i) => {
            const checked = radios[i].checked;
            if (!document.querySelector('input[name="note"]:checked')) {
                star.style.color = '#ccc';
            }
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>