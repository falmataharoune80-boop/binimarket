<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../connexion.php");
    exit();
}

// Actions
if (isset($_GET['suspendre'])) {
    $id = intval($_GET['suspendre']);
    mysqli_query($conn, "UPDATE annonces SET statut='suspendu' WHERE id=$id");
    header("Location: annonces.php");
    exit();
}
if (isset($_GET['activer'])) {
    $id = intval($_GET['activer']);
    mysqli_query($conn, "UPDATE annonces SET statut='disponible' WHERE id=$id");
    header("Location: annonces.php");
    exit();
}
if (isset($_GET['supprimer'])) {
    $id = intval($_GET['supprimer']);
    mysqli_query($conn, "DELETE FROM annonces WHERE id=$id");
    header("Location: annonces.php");
    exit();
}

$annonces = mysqli_query($conn, "SELECT a.*, u.nom, u.prenom FROM annonces a
                                  JOIN users u ON a.user_id = u.id
                                  ORDER BY a.date_publication DESC");

include '../includes/header.php';
?>

<div style="max-width:1100px; margin:30px auto; padding:0 20px;">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2 style="color:#1A3C6E;">📢 Gestion des Annonces</h2>
        <a href="index.php" style="color:#2E86C1; font-size:14px;">← Retour au dashboard</a>
    </div>

    <div style="background:white; border-radius:14px; box-shadow:0 2px 10px rgba(0,0,0,0.07); overflow:hidden;">
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#1A3C6E; color:white;">
                    <th style="padding:14px 16px; text-align:left; font-size:13px;">ID</th>
                    <th style="padding:14px 16px; text-align:left; font-size:13px;">Titre</th>
                    <th style="padding:14px 16px; text-align:left; font-size:13px;">Vendeur</th>
                    <th style="padding:14px 16px; text-align:left; font-size:13px;">Catégorie</th>
                    <th style="padding:14px 16px; text-align:left; font-size:13px;">Prix</th>
                    <th style="padding:14px 16px; text-align:left; font-size:13px;">Statut</th>
                    <th style="padding:14px 16px; text-align:left; font-size:13px;">Date</th>
                    <th style="padding:14px 16px; text-align:left; font-size:13px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($annonce = mysqli_fetch_assoc($annonces)): ?>
                <tr style="border-bottom:1px solid #f0f0f0;">
                    <td style="padding:12px 16px; font-size:13px; color:#888;">#<?= $annonce['id'] ?></td>
                    <td style="padding:12px 16px; font-size:13px; font-weight:bold; max-width:200px;">
                        <a href="../annonce.php?id=<?= $annonce['id'] ?>"
                           style="color:#1A3C6E; text-decoration:none;">
                            <?= htmlspecialchars(substr($annonce['titre'], 0, 40)) ?>
                            <?= strlen($annonce['titre']) > 40 ? '...' : '' ?>
                        </a>
                    </td>
                    <td style="padding:12px 16px; font-size:13px; color:#555;">
                        <?= htmlspecialchars($annonce['prenom'].' '.$annonce['nom']) ?>
                    </td>
                    <td style="padding:12px 16px;">
                        <span class="badge-categorie"><?= htmlspecialchars($annonce['categorie']) ?></span>
                    </td>
                    <td style="padding:12px 16px; font-size:13px; color:#1E8449; font-weight:bold;">
                        <?= number_format($annonce['prix'], 0, ',', ' ') ?> FCFA
                    </td>
                    <td style="padding:12px 16px;">
                        <span style="font-size:11px; padding:3px 10px; border-radius:12px; font-weight:bold;
                            background:<?= $annonce['statut']==='disponible' ? '#d4edda' : ($annonce['statut']==='vendu' ? '#f8d7da' : '#fff3cd') ?>;
                            color:<?= $annonce['statut']==='disponible' ? '#155724' : ($annonce['statut']==='vendu' ? '#721c24' : '#856404') ?>;">
                            <?= ucfirst($annonce['statut']) ?>
                        </span>
                    </td>
                    <td style="padding:12px 16px; font-size:12px; color:#888;">
                        <?= date('d/m/Y', strtotime($annonce['date_publication'])) ?>
                    </td>
                    <td style="padding:12px 16px;">
                        <div style="display:flex; gap:6px; flex-wrap:wrap;">
                            <?php if ($annonce['statut'] !== 'suspendu'): ?>
                                <a href="?suspendre=<?= $annonce['id'] ?>"
                                   onclick="return confirm('Suspendre cette annonce ?')"
                                   style="font-size:11px; padding:4px 10px; background:#fff3cd;
                                          color:#856404; border-radius:8px; text-decoration:none;">
                                    ⏸ Suspendre
                                </a>
                            <?php else: ?>
                                <a href="?activer=<?= $annonce['id'] ?>"
                                   style="font-size:11px; padding:4px 10px; background:#d4edda;
                                          color:#155724; border-radius:8px; text-decoration:none;">
                                    ▶ Activer
                                </a>
                            <?php endif; ?>
                            <a href="?supprimer=<?= $annonce['id'] ?>"
                               onclick="return confirm('Supprimer définitivement cette annonce ?')"
                               style="font-size:11px; padding:4px 10px; background:#f8d7da;
                                      color:#721c24; border-radius:8px; text-decoration:none;">
                                🗑 Supprimer
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>