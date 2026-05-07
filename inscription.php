<?php
session_start();
include 'config/db.php';

$erreur = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom      = mysqli_real_escape_string($conn, trim($_POST['nom']));
    $prenom   = mysqli_real_escape_string($conn, trim($_POST['prenom']));
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $tel      = mysqli_real_escape_string($conn, trim($_POST['telephone']));
    $mdp      = $_POST['mot_de_passe'];
    $mdp2     = $_POST['mot_de_passe2'];

    // Vérifications
    if (empty($nom) || empty($prenom) || empty($email) || empty($mdp)) {
        $erreur = "Veuillez remplir tous les champs obligatoires.";
    } elseif ($mdp !== $mdp2) {
        $erreur = "Les deux mots de passe ne correspondent pas.";
    } elseif (strlen($mdp) < 6) {
        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
    } else {
        // Vérifier si email déjà utilisé
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $erreur = "Cet email est déjà utilisé.";
        } else {
            // Hash du mot de passe
            $mdp_hash = password_hash($mdp, PASSWORD_DEFAULT);

            // Insertion
            $sql = "INSERT INTO users (nom, prenom, email, telephone, mot_de_passe)
                    VALUES ('$nom', '$prenom', '$email', '$tel', '$mdp_hash')";

            if (mysqli_query($conn, $sql)) {
                $succes = "Compte créé avec succès ! Vous pouvez vous connecter.";
            } else {
                $erreur = "Erreur lors de la création du compte.";
            }
        }
    }
}

include 'includes/header.php';
?>

<div class="form-container">
    <h2>📝 Créer un compte</h2>

    <?php if ($erreur): ?>
        <div class="alert alert-error"><?= $erreur ?></div>
    <?php endif; ?>

    <?php if ($succes): ?>
        <div class="alert alert-success"><?= $succes ?></div>
    <?php endif; ?>

    <form method="POST" action="inscription.php">
        <div class="form-group">
            <label>Nom *</label>
            <input type="text" name="nom" placeholder="Votre nom" required>
        </div>
        <div class="form-group">
            <label>Prénom *</label>
            <input type="text" name="prenom" placeholder="Votre prénom" required>
        </div>
        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" placeholder="Votre email" required>
        </div>
        <div class="form-group">
            <label>Téléphone</label>
            <input type="text" name="telephone" placeholder="Ex: 6XXXXXXXX">
        </div>
        <div class="form-group">
            <label>Mot de passe *</label>
            <input type="password" name="mot_de_passe" placeholder="Minimum 6 caractères" required>
        </div>
        <div class="form-group">
            <label>Confirmer le mot de passe *</label>
            <input type="password" name="mot_de_passe2" placeholder="Répéter le mot de passe" required>
        </div>

        <button type="submit" class="btn-submit">✅ Créer mon compte</button>

        <div class="form-link">
            Déjà un compte ? <a href="connexion.php">Se connecter</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>