<?php
session_start();
include '../config/db.php';

// Seul l'admin peut accéder
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../connexion.php");
    exit();
}

// Statistiques
$nb_users    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as nb FROM users"))['nb'];
$nb_annonces = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as nb FROM annonces"))['nb'];
$nb_messages = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as nb FROM messages"))['nb'];
$nb_evals    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as nb FROM evaluations"))['nb'];

include '../includes/header.php';
?>

<div style="max-width:1000px; margin:30px auto; padding:0 20px;">

    <h2 style="color:#1A3C6E; margin-bottom:24px;">🔧 Panel Administrateur</h2>

    <!-- STATS -->
    <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:30px;">
        <div style="background:white; border-radius:14px; padding:24px; text-align:center;
                    box-shadow:0 2px 10px rgba(0,0,0,0.07); border-top:4px solid #1A3C6E;">
            <div style="font-size:32px; font-weight:bold; color:#1A3C6E;"><?= $nb_users ?></div>
            <div style="font-size:13px; color:#888; margin-top:4px;">👤 Utilisateurs</div>
        </div>
        <div style="background:white; border-radius:14px; padding:24px; text-align:center;
                    box-shadow:0 2px 10px rgba(0,0,0,0.07); border-top:4px solid #1E8449;">
            <div style="font-size:32px; font-weight:bold; color:#1E8449;"><?= $nb_annonces ?></div>
            <div style="font-size:13px; color:#888; margin-top:4px;">📢 Annonces</div>
        </div>
        <div style="background:white; border-radius:14px; padding:24px; text-align:center;
                    box-shadow:0 2px 10px rgba(0,0,0,0.07); border-top:4px solid #2E86C1;">
            <div style="font-size:32px; font-weight:bold; color:#2E86C1;"><?= $nb_messages ?></div>
            <div style="font-size:13px; color:#888; margin-top:4px;">💬 Messages</div>
        </div>
        <div style="background:white; border-radius:14px; padding:24px; text-align:center;
                    box-shadow:0 2px 10px rgba(0,0,0,0.07); border-top:4px solid #f1c40f;">
            <div style="font-size:32px; font-weight:bold; color:#f1c40f;"><?= $nb_evals ?></div>
            <div style="font-size:13px; color:#888; margin-top:4px;">⭐ Évaluations</div>
        </div>
    </div>

    <!-- LIENS RAPIDES -->
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
        <a href="users.php" style="background:white; border-radius:14px; padding:24px;
                box-shadow:0 2px 10px rgba(0,0,0,0.07); text-decoration:none; color:#1c1c1c;
                display:flex; align-items:center; gap:16px; transition:transform 0.2s;"
           onmouseover="this.style.transform='translateY(-3px)'"
           onmouseout="this.style.transform='translateY(0)'">
            <span style="font-size:40px;">👥</span>
            <div>
                <div style="font-weight:bold; color:#1A3C6E; font-size:16px;">Gérer les Utilisateurs</div>
                <div style="font-size:13px; color:#888; margin-top:4px;">Voir, suspendre ou supprimer des comptes</div>
            </div>
        </a>
        <a href="annonces.php" style="background:white; border-radius:14px; padding:24px;
                box-shadow:0 2px 10px rgba(0,0,0,0.07); text-decoration:none; color:#1c1c1c;
                display:flex; align-items:center; gap:16px; transition:transform 0.2s;"
           onmouseover="this.style.transform='translateY(-3px)'"
           onmouseout="this.style.transform='translateY(0)'">
            <span style="font-size:40px;">📢</span>
            <div>
                <div style="font-weight:bold; color:#1A3C6E; font-size:16px;">Gérer les Annonces</div>
                <div style="font-size:13px; color:#888; margin-top:4px;">Voir, suspendre ou supprimer des annonces</div>
            </div>
        </a>
    </div>

</div>

<?php include '../includes/footer.php'; ?>