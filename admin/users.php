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
    mysqli_query($conn, "UPDATE users SET statut='suspendu' WHERE id=$id AND role!='admin'");
    header("Location: users.php");
    exit();
}
if (isset($_GET['activer'])) {
    $id = intval($_GET['activer']);
    mysqli_query($conn, "UPDATE users SET statut='actif' WHERE id=$id");
    header("Location: users.php");
    exit();
}
if (isset($_GET['supprimer'])) {
    $id = intval($_GET['supprimer']);
    mysqli_query($conn, "DELETE FROM users WHERE id=$id AND role!='admin'");
    header("Location: users.php");
    exit();
}

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY date_inscription DESC");

include '../includes/header.php';
?>

<div style="max-width:1000px; margin:30px auto; padding:0 20px;">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2 style="color:#1A3C6E;">👥 Gestion des Utilisateurs</h2>
        <a href="index.php" style="color:#2E86C1; font-size:14px;">← Retour au dashboard</a>
    </div>

    <div style="background:white; border-radius:14px; box-shadow:0 2px 10px rgba(0,0,0,0.07); overflow:hidden;">
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#1A3C6E; color:white;">
                    <th style="padding:14px 16px; text-align:left; font-size:13px;">ID</th>
                    <th style="padding:14px 16px; text-align:left; font-size:13px;">Nom & Prénom</th>
                    <th style="padding:14px 16px; text-align:left; font-size:13px;">Email</th>