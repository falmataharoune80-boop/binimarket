<?php
session_start();
include 'config/db.php';
include 'includes/header.php';
?>

<!-- HERO -->
<div class="hero">
    <h1>🛒 Bini-Dang Market</h1>
    <p>Achète, vends et échange avec les étudiants et résidents de Bini-Dang</p>
    <div class="hero-search">
        <input type="text" id="searchInput" placeholder="Rechercher un produit ou service...">
        <button onclick="window.location.href='recherche.php?q='+document.getElementById('searchInput').value">
            🔍 Rechercher
        </button>
    </div>
</div>

<!-- CATÉGORIES -->
<div class="categories">
    <a href="index.php" class="categorie-btn <?= !isset($_GET['cat']) ? 'active' : '' ?>">
        🏠 Tout
    </a>
    <a href="index.php?cat=Alimentaire" class="categorie-btn <?= (isset($_GET['cat']) && $_GET['cat']=='Alimentaire') ? 'active' : '' ?>">
        🍔 Alimentaire
    </a>
    <a href="index.php?cat=Vêtements" class="categorie-btn <?= (isset($_GET['cat']) && $_GET['cat']=='Vêtements') ? 'active' : '' ?>">
        👗 Vêtements
    </a>
    <a href="index.php?cat=Électronique" class="categorie-btn <?= (isset($_GET['cat']) && $_GET['cat']=='Électronique') ? 'active' : '' ?>">
        📱 Électronique
    </a>
    <a href="index.php?cat=Services" class="categorie-btn <?= (isset($_GET['cat']) && $_GET['cat']=='Services') ? 'active' : '' ?>">
        🔧 Services
    </a>
    <a href="index.php?cat=Autre" class="categorie-btn <?= (isset($_GET['cat']) && $_GET['cat']=='Autre') ? 'active' : '' ?>">
        📦 Autre
    </a>
</div>

<!-- ANNONCES -->
<h2 class="section-title">
    <?= isset($_GET['cat']) ? '📦 '.$_GET['cat'] : '🔥 Annonces Récentes' ?>
</h2>

<div class="annonces-grid">
<?php
$cat = isset($_GET['cat']) ? mysqli_real_escape_string($conn, $_GET['cat']) : '';

if ($cat != '') {
    $sql = "SELECT * FROM annonces WHERE statut='disponible' AND categorie='$cat' ORDER BY date_publication DESC";
} else {
    $sql = "SELECT * FROM annonces WHERE statut='disponible' ORDER BY date_publication DESC";
}

$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    while ($annonce = mysqli_fetch_assoc($result)) {
        // Récupérer la première photo
        $id_annonce = $annonce['id'];
        $photo_sql = "SELECT chemin_photo FROM photos_annonces WHERE annonce_id=$id_annonce ORDER BY ordre ASC LIMIT 1";
        $photo_result = mysqli_query($conn, $photo_sql);
        $photo = ($photo_result && mysqli_num_rows($photo_result) > 0)
            ? mysqli_fetch_assoc($photo_result)['chemin_photo']
            : null;
?>
    <a href="annonce.php?id=<?= $annonce['id'] ?>" class="card">
        <?php if ($photo): ?>
            <img src="uploads/annonces/<?= htmlspecialchars($photo) ?>" alt="<?= htmlspecialchars($annonce['titre']) ?>">
        <?php else: ?>
            <div class="card-no-img">📦</div>
        <?php endif; ?>

        <div class="card-body">
            <span class="badge-categorie"><?= htmlspecialchars($annonce['categorie']) ?></span>
            <div class="card-title"><?= htmlspecialchars($annonce['titre']) ?></div>
            <div class="card-prix">
                <?= number_format($annonce['prix'], 0, ',', ' ') ?> FCFA
                <?= $annonce['negociable'] == 1 ? '<small>(négociable)</small>' : '' ?>
            </div>
            <div class="card-meta">
                <span>📍 <?= htmlspecialchars($annonce['localisation']) ?></span>
                <span><?= date('d/m/Y', strtotime($annonce['date_publication'])) ?></span>
            </div>
        </div>
    </a>
<?php
    }
} else {
    echo '<p style="text-align:center; color:#888; grid-column:1/-1; padding:40px;">
            Aucune annonce disponible pour le moment.
          </p>';
}
?>
</div>

<?php include 'includes/footer.php'; ?>