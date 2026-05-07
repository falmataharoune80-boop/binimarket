<?php
session_start();
include 'config/db.php';

$mot_cle    = isset($_GET['q'])         ? mysqli_real_escape_string($conn, trim($_GET['q'])) : '';
$categorie  = isset($_GET['categorie']) ? mysqli_real_escape_string($conn, $_GET['categorie']) : '';
$prix_min   = isset($_GET['prix_min'])  ? floatval($_GET['prix_min']) : 0;
$prix_max   = isset($_GET['prix_max'])  ? floatval($_GET['prix_max']) : 9999999;
$avec_photo = isset($_GET['avec_photo']) ? true : false;

// Construction de la requête
$where = "WHERE a.statut='disponible'";

if ($mot_cle != '')   $where .= " AND (a.titre LIKE '%$mot_cle%' OR a.description LIKE '%$mot_cle%')";
if ($categorie != '') $where .= " AND a.categorie='$categorie'";
if ($prix_min > 0)    $where .= " AND a.prix >= $prix_min";
if ($prix_max < 9999999) $where .= " AND a.prix <= $prix_max";
if ($avec_photo)      $where .= " AND (SELECT COUNT(*) FROM photos_annonces WHERE annonce_id=a.id) > 0";

$sql    = "SELECT a.*, u.nom, u.prenom FROM annonces a JOIN users u ON a.user_id=u.id $where ORDER BY a.date_publication DESC";
$result = mysqli_query($conn, $sql);
$nb     = $result ? mysqli_num_rows($result) : 0;

include 'includes/header.php';
?>

<div style="max-width:1100px; margin:30px auto; padding:0 20px;">

    <h2 style="color:#1A3C6E; margin-bottom:20px;">🔍 Rechercher une annonce</h2>

    <!-- FORMULAIRE DE RECHERCHE -->
    <div style="background:white; border-radius:14px; padding:24px;
                box-shadow:0 2px 10px rgba(0,0,0,0.07); margin-bottom:30px;">

        <form method="GET" action="recherche.php">
            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:16px; flex-wrap:wrap;">

                <div class="form-group">
                    <label>Mot-clé</label>
                    <input type="text" name="q" value="<?= htmlspecialchars($mot_cle) ?>"
                           placeholder="Ex: riz, chaussures...">
                </div>

                <div class="form-group">
                    <label>Catégorie</label>
                    <select name="categorie">
                        <option value="">-- Toutes --</option>
                        <option value="Alimentaire"  <?= $categorie=='Alimentaire'  ? 'selected':'' ?>>🍔 Alimentaire</option>
                        <option value="Vêtements"    <?= $categorie=='Vêtements'    ? 'selected':'' ?>>👗 Vêtements</option>
                        <option value="Électronique" <?= $categorie=='Électronique' ? 'selected':'' ?>>📱 Électronique</option>
                        <option value="Services"     <?= $categorie=='Services'     ? 'selected':'' ?>>🔧 Services</option>
                        <option value="Autre"        <?= $categorie=='Autre'        ? 'selected':'' ?>>📦 Autre</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Prix (FCFA)</label>
                    <div style="display:flex; gap:8px;">
                        <input type="number" name="prix_min" placeholder="Min"
                               value="<?= $prix_min > 0 ? $prix_min : '' ?>" style="width:50%;">
                        <input type="number" name="prix_max" placeholder="Max"
                               value="<?= $prix_max < 9999999 ? $prix_max : '' ?>" style="width:50%;">
                    </div>
                </div>

            </div>

            <div style="display:flex; align-items:center; gap:20px; margin-top:10px; flex-wrap:wrap;">
                <label style="font-size:13px; color:#555; display:flex; align-items:center; gap:6px;">
                    <input type="checkbox" name="avec_photo" <?= $avec_photo ? 'checked' : '' ?>>
                    Annonces avec photos uniquement
                </label>
                <button type="submit" class="btn-submit" style="width:auto; padding:10px 30px;">
                    🔍 Rechercher
                </button>
                <a href="recherche.php" style="font-size:13px; color:#888;">Réinitialiser</a>
            </div>
        </form>
    </div>

    <!-- RÉSULTATS -->
    <p style="color:#666; font-size:14px; margin-bottom:16px;">
        <?= $nb ?> résultat<?= $nb > 1 ? 's' : '' ?> trouvé<?= $nb > 1 ? 's' : '' ?>
        <?= $mot_cle ? " pour \"<strong>$mot_cle</strong>\"" : '' ?>
    </p>

    <?php if ($nb > 0): ?>
        <div class="annonces-grid">
            <?php while ($annonce = mysqli_fetch_assoc($result)): ?>
                <?php
                $aid = $annonce['id'];
                $photo_r = mysqli_query($conn, "SELECT chemin_photo FROM photos_annonces WHERE annonce_id=$aid ORDER BY ordre ASC LIMIT 1");
                $photo = ($photo_r && mysqli_num_rows($photo_r) > 0) ? mysqli_fetch_assoc($photo_r)['chemin_photo'] : null;
                ?>
                <a href="annonce.php?id=<?= $aid ?>" class="card">
                    <?php if ($photo): ?>
                        <img src="uploads/annonces/<?= htmlspecialchars($photo) ?>" alt="">
                    <?php else: ?>
                        <div class="card-no-img">📦</div>
                    <?php endif; ?>
                    <div class="card-body">
                        <span class="badge-categorie"><?= htmlspecialchars($annonce['categorie']) ?></span>
                        <div class="card-title"><?= htmlspecialchars($annonce['titre']) ?></div>
                        <div class="card-prix"><?= number_format($annonce['prix'], 0, ',', ' ') ?> FCFA</div>
                        <div class="card-meta">
                            <span>📍 <?= htmlspecialchars($annonce['localisation']) ?></span>
                            <span><?= date('d/m/Y', strtotime($annonce['date_publication'])) ?></span>
                        </div>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div style="text-align:center; color:#888; padding:60px; background:white;
                    border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.05);">
            <p style="font-size:48px; margin-bottom:10px;">🔍</p>
            <p style="font-size:16px;">Aucune annonce trouvée.</p>
            <p style="font-size:13px; margin-top:8px;">Essayez avec d'autres mots-clés ou filtres.</p>
        </div>
    <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>