<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Détecter le bon chemin vers assets
$depth = substr_count($_SERVER['PHP_SELF'], '/') - 2;
$base = str_repeat('../', $depth);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bini-Dang Market</title>
    <link rel="stylesheet" href="http://localhost/binimarket/assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-logo">
        🛒 Bini-Dang Market
    </div>
    <div class="nav-links">
        <a href="<?= $base ?>index.php">Accueil</a>
        <a href="<?= $base ?>recherche.php">Rechercher</a>

        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="<?= $base ?>publier.php">+ Publier</a>
            <a href="<?= $base ?>messagerie.php">Messages</a>
            <a href="<?= $base ?>profil.php">Mon Profil</a>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="<?= $base ?>admin/index.php">Admin</a>
            <?php endif; ?>
            <a href="<?= $base ?>deconnexion.php" class="btn-logout">Déconnexion</a>
        <?php else: ?>
            <a href="<?= $base ?>connexion.php" class="btn-login">Connexion</a>
            <a href="<?= $base ?>inscription.php" class="btn-register">S'inscrire</a>
        <?php endif; ?>
    </div>
</nav>