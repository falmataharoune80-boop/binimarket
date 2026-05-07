<?php
session_start();
include 'config/db.php';

// Vérifier que l'id est fourni
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);

// Récupérer l'annonce
$sql    = "SELECT a.*, u.nom, u.prenom, u.telephone, u.photo AS photo_profil
           FROM annonces a
           JOIN users u ON a.user_id = u.id
           WHERE a.id = $id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) === 0) {
    header("Location: index.php");
    exit();
}

$annonce = mysqli_fetch_assoc($result);

// Récupérer les photos
$photos_result = mysqli_query($conn, "SELECT chemin_photo FROM photos_annonces WHERE annonce_id=$id ORDER BY ordre ASC");
$photos = [];
while ($p = mysqli_fetch_assoc($photos_result)) {
    $photos[] = $p['chemin_photo'];
}

// Récupérer les évaluations du vendeur
$vendeur_id = $annonce['user_id'];
$eval_result = mysqli_query($conn, "SELECT AVG(note) as moyenne, COUNT(*) as total FROM evaluations WHERE evalue_id=$vendeur_id");
$eval = mysqli_fetch_assoc($eval_result);
$moyenne = round($eval['moyenne'], 1);
$total   = $eval['total'];

include 'includes/header.php';
?>

<div style="max-width:900px; margin:30px auto; padding:0 20px;">

    <!-- Bouton retour -->
    <a href="index.php" style="color:#2E86C1; font-size:14px;">← Retour aux annonces</a>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:30px; margin-top:20px;">

        <!-- PHOTOS -->
        <div>
            <?php if (!empty($photos)): ?>
                <img src="uploads/annonces/<?= htmlspecialchars($photos[0]) ?>"
                     alt="photo"
                     style="width:100%; height:300px; object-fit:cover; border-radius:12px;">
                <?php if (count($photos) > 1): ?>
                    <div style="display:flex; gap:8px; margin-top:10px; flex-wrap:wrap;">
                        <?php foreach ($photos as $i => $photo): ?>
                            <?php if ($i > 0): ?>
                                <img src="uploads/annonces/<?= htmlspecialchars($photo) ?>"
                                     style="width:70px; height:70px; object-fit:cover; border-radius:8px; cursor:pointer;">
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div style="width:100%; height:300px; background:#eef2ff; border-radius:12px;
                            display:flex; align-items:center; justify-content:center; font-size:60px;">
                    📦
                </div>
            <?php endif; ?>
        </div>

        <!-- DÉTAILS -->
        <div>
            <span class="badge-categorie"><?= htmlspecialchars($annonce['categorie']) ?></span>
            <h1 style="font-size:22px; color:#1A3C6E; margin:10px 0;">
                <?= htmlspecialchars($annonce['titre']) ?>
            </h1>
            <div style="font-size:26px; color:#1E8449; font-weight:bold; margin-bottom:10px;">
                <?= number_format($annonce['prix'], 0, ',', ' ') ?> FCFA
                <?= $annonce['negociable'] ? '<span style="font-size:13px; color:#888;">(négociable)</span>' : '' ?>
            </div>

            <p style="color:#555; font-size:14px; line-height:1.6; margin-bottom:16px;">
                <?= nl2br(htmlspecialchars($annonce['description'])) ?>
            </p>

            <div style="background:#f4f6f9; border-radius:10px; padding:14px; margin-bottom:16px;">
                <p style="font-size:13px; color:#666; margin-bottom:6px;">
                    📍 <strong>Localisation :</strong> <?= htmlspecialchars($annonce['localisation']) ?>
                </p>
                <p style="font-size:13px; color:#666; margin-bottom:6px;">
                    📅 <strong>Publié le :</strong> <?= date('d/m/Y à H:i', strtotime($annonce['date_publication'])) ?>
                </p>
                <p style="font-size:13px; color:#666;">
                    📌 <strong>Statut :</strong>
                    <span style="color:<?= $annonce['statut'] === 'disponible' ? '#1E8449' : '#c0392b' ?>; font-weight:bold;">
                        <?= ucfirst($annonce['statut']) ?>
                    </span>
                </p>
            </div>

            <!-- VENDEUR -->
            <div style="background:white; border:1px solid #e0e0e0; border-radius:10px; padding:14px; margin-bottom:16px;">
                <p style="font-weight:bold; color:#1A3C6E; margin-bottom:8px;">👤 Vendeur</p>
                <p style="font-size:14px; margin-bottom:4px;">
                    <?= htmlspecialchars($annonce['prenom'].' '.$annonce['nom']) ?>
                </p>
                <?php if ($annonce['telephone']): ?>
                    <p style="font-size:13px; color:#555;">📞 <?= htmlspecialchars($annonce['telephone']) ?></p>
                <?php endif; ?>
                <!-- Étoiles -->
                <div style="margin-top:8px;">
                    <?php
                    for ($i = 1; $i <= 5; $i++) {
                        echo $i <= $moyenne ? '⭐' : '☆';
                    }
                    ?>
                    <span style="font-size:12px; color:#888;">
                        <?= $moyenne > 0 ? "($moyenne/5 — $total avis)" : "(Aucun avis)" ?>
                    </span>
                </div>
            </div>

            <!-- BOUTONS -->
            <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != $annonce['user_id']): ?>
    <a href="messagerie.php?annonce_id=<?= $annonce['id'] ?>&destinataire_id=<?= $annonce['user_id'] ?>"
       style="display:block; background:#1A3C6E; color:white; text-align:center;
              padding:13px; border-radius:10px; font-weight:bold; margin-bottom:10px;">
        💬 Contacter le vendeur
    </a>
    <a href="paiement.php?annonce_id=<?= $annonce['id'] ?>"
       style="display:block; background:#1E8449; color:white; text-align:center;
              padding:13px; border-radius:10px; font-weight:bold; margin-bottom:10px;">
        💳 Payer maintenant
    </a>
    <a href="evaluer.php?annonce_id=<?= $annonce['id'] ?>&evalue_id=<?= $annonce['user_id'] ?>"
       style="display:block; background:#f0f4ff; color:#1A3C6E; text-align:center;
              padding:13px; border-radius:10px; font-weight:bold; border:1px solid #c0d0f0;">
        ⭐ Évaluer le vendeur
    </a>
<?php elseif (!isset($_SESSION['user_id'])): ?>
    <a href="connexion.php"
       style="display:block; background:#2E86C1; color:white; text-align:center;
              padding:13px; border-radius:10px; font-weight:bold;">
        🔐 Connectez-vous pour contacter
    </a>

                   style="display:block; background:#1A3C6E; color:white; text-align:center;
                          padding:13px; border-radius:10px; font-weight:bold; margin-bottom:10px;">
                    💬 Contacter le vendeur
                </a>
                <a href="evaluer.php?annonce_id=<?= $annonce['id'] ?>&evalue_id=<?= $annonce['user_id'] ?>"
                   style="display:block; background:#f0f4ff; color:#1A3C6E; text-align:center;
                          padding:13px; border-radius:10px; font-weight:bold; border:1px solid #c0d0f0;">
                    ⭐ Évaluer le vendeur
                </a>
            <?php elseif (!isset($_SESSION['user_id'])): ?>
                <a href="connexion.php"
                   style="display:block; background:#2E86C1; color:white; text-align:center;
                          padding:13px; border-radius:10px; font-weight:bold;">
                    🔐 Connectez-vous pour contacter
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>