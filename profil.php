<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$succes = '';
$erreur = '';

// Mise à jour du profil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom            = mysqli_real_escape_string($conn, trim($_POST['nom']));
    $prenom         = mysqli_real_escape_string($conn, trim($_POST['prenom']));
    $telephone      = mysqli_real_escape_string($conn, trim($_POST['telephone']));
    $mode_paiement  = mysqli_real_escape_string($conn, $_POST['mode_paiement']);
    $numero_paiement = mysqli_real_escape_string($conn, trim($_POST['numero_paiement']));
    $type_activite  = mysqli_real_escape_string($conn, trim($_POST['type_activite']));

    $sql = "UPDATE users SET 
                nom='$nom', 
                prenom='$prenom', 
                telephone='$telephone',
                mode_paiement='$mode_paiement',
                numero_paiement='$numero_paiement',
                type_activite='$type_activite'
            WHERE id=$user_id";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['nom']    = $nom;
        $_SESSION['prenom'] = $prenom;
        $succes = "Profil mis à jour avec succès !";
    } else {
        $erreur = "Erreur lors de la mise à jour.";
    }
}

// Marquer comme vendu
if (isset($_GET['marquer_vendu'])) {
    $aid = intval($_GET['marquer_vendu']);
    mysqli_query($conn, "UPDATE annonces SET statut='vendu' WHERE id=$aid AND user_id=$user_id");
    header("Location: profil.php");
    exit();
}

// Récupérer les infos
$user_result = mysqli_query($conn, "SELECT * FROM users WHERE id=$user_id");
$user = mysqli_fetch_assoc($user_result);

// Récupérer les annonces
$annonces_result = mysqli_query($conn, "SELECT * FROM annonces WHERE user_id=$user_id ORDER BY date_publication DESC");

// Évaluations
$eval_result = mysqli_query($conn, "SELECT AVG(note) as moyenne, COUNT(*) as total FROM evaluations WHERE evalue_id=$user_id");
$eval    = mysqli_fetch_assoc($eval_result);
$moyenne = round($eval['moyenne'], 1);
$total   = $eval['total'];

include 'includes/header.php';
?>

<div style="max-width:900px; margin:30px auto; padding:0 20px;">

    <!-- CARTE PROFIL -->
    <div style="background:white; border-radius:16px; padding:30px;
                box-shadow:0 2px 10px rgba(0,0,0,0.08); margin-bottom:30px;
                display:flex; gap:24px; align-items:center; flex-wrap:wrap;">
        <div style="width:90px; height:90px; background:#1A3C6E; border-radius:50%;
                    display:flex; align-items:center; justify-content:center;
                    font-size:36px; color:white; flex-shrink:0;">
            👤
        </div>
        <div style="flex:1;">
            <h2 style="color:#1A3C6E; margin-bottom:6px;">
                <?= htmlspecialchars($user['prenom'].' '.$user['nom']) ?>
            </h2>
            <p style="color:#666; font-size:14px; margin-bottom:4px;">📧 <?= htmlspecialchars($user['email']) ?></p>
            <?php if ($user['telephone']): ?>
                <p style="color:#666; font-size:14px; margin-bottom:4px;">📞 <?= htmlspecialchars($user['telephone']) ?></p>
            <?php endif; ?>
            <?php if ($user['mode_paiement']): ?>
                <p style="color:#666; font-size:14px; margin-bottom:4px;">
                    💰 <?= htmlspecialchars($user['mode_paiement']) ?>
                    <?= $user['numero_paiement'] ? ' — '.$user['numero_paiement'] : '' ?>
                </p>
            <?php endif; ?>
            <?php if ($user['type_activite']): ?>
                <p style="color:#666; font-size:14px; margin-bottom:4px;">🛒 <?= htmlspecialchars($user['type_activite']) ?></p>
            <?php endif; ?>
            <p style="color:#666; font-size:13px; margin-bottom:8px;">
                📅 Membre depuis le <?= date('d/m/Y', strtotime($user['date_inscription'])) ?>
            </p>
            <div>
                <?php for ($i = 1; $i <= 5; $i++) echo $i <= $moyenne ? '⭐' : '☆'; ?>
                <span style="font-size:12px; color:#888;">
                    <?= $moyenne > 0 ? "($moyenne/5 — $total avis)" : "(Aucun avis)" ?>
                </span>
            </div>
        </div>
        <div style="display:flex; gap:16px; flex-wrap:wrap;">
            <div style="text-align:center; background:#f4f6f9; padding:16px 24px; border-radius:12px;">
                <div style="font-size:28px; font-weight:bold; color:#1A3C6E;"><?= mysqli_num_rows($annonces_result) ?></div>
                <div style="font-size:12px; color:#888;">Annonces</div>
            </div>
            <div style="text-align:center; background:#f4f6f9; padding:16px 24px; border-radius:12px;">
                <div style="font-size:28px; font-weight:bold; color:#1E8449;"><?= $total ?></div>
                <div style="font-size:12px; color:#888;">Avis reçus</div>
            </div>
        </div>
    </div>

    <!-- MODIFIER LE PROFIL -->
    <div style="background:white; border-radius:16px; padding:30px;
                box-shadow:0 2px 10px rgba(0,0,0,0.08); margin-bottom:30px;">
        <h3 style="color:#1A3C6E; margin-bottom:20px;">✏️ Modifier mon profil</h3>

        <?php if ($succes): ?>
            <div class="alert alert-success"><?= $succes ?></div>
        <?php endif; ?>
        <?php if ($erreur): ?>
            <div class="alert alert-error"><?= $erreur ?></div>
        <?php endif; ?>

        <form method="POST" action="profil.php">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div class="form-group">
                    <label>Nom *</label>
                    <input type="text" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Prénom *</label>
                    <input type="text" name="prenom" value="<?= htmlspecialchars($user['prenom']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Téléphone</label>
                    <input type="text" name="telephone" value="<?= htmlspecialchars($user['telephone'] ?? '') ?>" placeholder="6XXXXXXXX">
                </div>
                <div class="form-group">
                    <label>Mode de paiement préféré</label>
                    <select name="mode_paiement">
                        <option value="">-- Choisir --</option>
                        <option value="Orange Money" <?= $user['mode_paiement']==='Orange Money' ? 'selected':'' ?>>
                            🟠 Orange Money
                        </option>
                        <option value="MTN Mobile Money" <?= $user['mode_paiement']==='MTN Mobile Money' ? 'selected':'' ?>>
                            🟡 MTN Mobile Money
                        </option>
                        <option value="Les deux" <?= $user['mode_paiement']==='Les deux' ? 'selected':'' ?>>
                            💰 Les deux
                        </option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Numéro de paiement</label>
                    <input type="text" name="numero_paiement" 
                           value="<?= htmlspecialchars($user['numero_paiement'] ?? '') ?>"
                           placeholder="Ex: 699000000">
                </div>
                <div class="form-group">
                    <label>Produits/Services proposés</label>
                    <input type="text" name="type_activite"
                           value="<?= htmlspecialchars($user['type_activite'] ?? '') ?>"
                           placeholder="Ex: Vente de vêtements, coiffure...">
                </div>
            </div>
            <button type="submit" class="btn-submit" style="max-width:250px; margin-top:10px;">
                💾 Enregistrer les modifications
            </button>
        </form>
    </div>

    <!-- MES ANNONCES -->
    <h2 style="color:#1A3C6E; margin-bottom:16px;">📢 Mes Annonces</h2>

    <?php
    mysqli_data_seek($annonces_result, 0);
    if (mysqli_num_rows($annonces_result) > 0):
    ?>
    <div class="annonces-grid">
        <?php while ($annonce = mysqli_fetch_assoc($annonces_result)): ?>
            <?php
            $aid = $annonce['id'];
            $photo_r = mysqli_query($conn, "SELECT chemin_photo FROM photos_annonces WHERE annonce_id=$aid ORDER BY ordre ASC LIMIT 1");
            $photo = ($photo_r && mysqli_num_rows($photo_r) > 0) ? mysqli_fetch_assoc($photo_r)['chemin_photo'] : null;
            ?>
            <div class="card">
                <?php if ($photo): ?>
                    <img src="uploads/annonces/<?= htmlspecialchars($photo) ?>" alt="">
                <?php else: ?>
                    <div class="card-no-img">📦</div>
                <?php endif; ?>
                <div class="card-body">
                    <span class="badge-categorie"><?= htmlspecialchars($annonce['categorie']) ?></span>
                    <div class="card-title"><?= htmlspecialchars($annonce['titre']) ?></div>
                    <div class="card-prix"><?= number_format($annonce['prix'], 0, ',', ' ') ?> FCFA</div>
                    <div style="margin-bottom:8px;">
                        <span style="font-size:12px; padding:3px 10px; border-radius:12px; font-weight:bold;
                            background:<?= $annonce['statut']==='disponible' ? '#d4edda' : ($annonce['statut']==='vendu' ? '#f8d7da' : '#fff3cd') ?>;
                            color:<?= $annonce['statut']==='disponible' ? '#155724' : ($annonce['statut']==='vendu' ? '#721c24' : '#856404') ?>;">
                            <?= ucfirst($annonce['statut']) ?>
                        </span>
                    </div>
                    <div style="display:flex; gap:8px; flex-wrap:wrap;">
                        <a href="annonce.php?id=<?= $aid ?>"
                           style="flex:1; text-align:center; background:#1A3C6E; color:white;
                                  padding:7px; border-radius:8px; font-size:12px;">
                            👁 Voir
                        </a>
                        <?php if ($annonce['statut'] === 'disponible'): ?>
                            <a href="?marquer_vendu=<?= $aid ?>"
                               style="flex:1; text-align:center; background:#f8d7da; color:#721c24;
                                      padding:7px; border-radius:8px; font-size:12px;"
                               onclick="return confirm('Marquer comme vendu ?')">
                                ✅ Vendu
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <?php else: ?>
        <div style="text-align:center; color:#888; padding:40px; background:white;
                    border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.05);">
            <p style="font-size:40px; margin-bottom:10px;">📭</p>
            <p>Vous n'avez pas encore publié d'annonce.</p>
            <a href="publier.php" style="display:inline-block; margin-top:14px; background:#1A3C6E;
               color:white; padding:10px 24px; border-radius:10px; font-weight:bold;">
                + Publier une annonce
            </a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>