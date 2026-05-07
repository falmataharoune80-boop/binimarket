<?php
session_start();
include 'config/db.php';

// Si déjà connecté, rediriger
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $mdp   = $_POST['mot_de_passe'];

    if (empty($email) || empty($mdp)) {
        $erreur = "Veuillez remplir tous les champs.";
    } else {
        $sql    = "SELECT * FROM users WHERE email='$email' AND statut='actif'";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) === 1) {
            $user = mysqli_fetch_assoc($result);

            if (password_verify($mdp, $user['mot_de_passe'])) {
                // Connexion réussie
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nom']     = $user['nom'];
                $_SESSION['prenom']  = $user['prenom'];
                $_SESSION['email']   = $user['email'];
                $_SESSION['role']    = $user['role'];

                header("Location: index.php");
                exit();
            } else {
                $erreur = "Mot de passe incorrect.";
            }
        } else {
            $erreur = "Email introuvable ou compte suspendu.";
        }
    }
}

include 'includes/header.php';
?>

<div class="form-container">
    <h2>🔐 Connexion</h2>

    <?php if ($erreur): ?>
        <div class="alert alert-error"><?= $erreur ?></div>
    <?php endif; ?>

    <form method="POST" action="connexion.php">
        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" placeholder="Votre email" required>
        </div>
        <div class="form-group">
            <label>Mot de passe *</label>
            <input type="password" name="mot_de_passe" placeholder="Votre mot de passe" required>
        </div>

        <button type="submit" class="btn-submit">🔑 Se connecter</button>

        <div class="form-link">
            Pas encore de compte ? <a href="inscription.php">S'inscrire</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>