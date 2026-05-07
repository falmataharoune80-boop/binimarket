<?php
session_start();
include 'config/db.php';

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit();
}

$erreur  = '';
$succes  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre       = mysqli_real_escape_string($conn, trim($_POST['titre']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $categorie   = mysqli_real_escape_string($conn, $_POST['categorie']);
    $prix        = floatval($_POST['prix']);
    $negociable  = isset($_POST['negociable']) ? 1 : 0;
    $localisation = mysqli_real_escape_string($conn, trim($_POST['localisation']));
    $user_id     = $_SESSION['user_id'];

    if (empty($titre) || empty($description) || empty($categorie) || $prix <= 0) {
        $erreur = "Veuillez remplir tous les champs obligatoires.";
    } else {
        // Insérer l'annonce
        $sql = "INSERT INTO annonces (user_id, titre, description, categorie, prix, negociable, localisation)
                VALUES ('$user_id', '$titre', '$description', '$categorie', '$prix', '$negociable', '$localisation')";

        if (mysqli_query($conn, $sql)) {
            $annonce_id = mysqli_insert_id($conn);

            // Gérer les photos
            if (!empty($_FILES['photos']['name'][0])) {
                $ordre = 1;
                foreach ($_FILES['photos']['tmp_name'] as $key => $tmp) {
                    if ($_FILES['photos']['error'][$key] === 0) {
                        $nom_fichier = time() . '_' . $key . '_' . basename($_FILES['photos']['name'][$key]);
                        $destination = 'uploads/annonces/' . $nom_fichier;

                        // Vérifier taille et type
                        $type = $_FILES['photos']['type'][$key];
                        $taille = $_FILES['photos']['size'][$key];

                        if (in_array($type, ['image/jpeg', 'image/png', 'image/jpg', 'image/webp']) && $taille <= 2097152) {
                         if (!is_dir('uploads/annonces/')) {
                             mkdir('uploads/annonces/', 0777, true);}   
                            if (move_uploaded_file($tmp, $destination)) {
                                $nom_escape = mysqli_real_escape_string($conn, $nom_fichier);
                                mysqli_query($conn, "INSERT INTO photos_annonces (annonce_id, chemin_photo, ordre)
                                                     VALUES ('$annonce_id', '$nom_escape', '$ordre')");
                                $ordre++;
                            }
                        }
                    }
                }
            }

            $succes = "Annonce publiée avec succès !";
        } else {
            $erreur = "Erreur lors de la publication.";
        }
    }
}

include 'includes/header.php';
?>

<div class="form-container" style="max-width:650px;">
    <h2>📢 Publier une Annonce</h2>

    <?php if ($erreur): ?>
        <div class="alert alert-error"><?= $erreur ?></div>
    <?php endif; ?>

    <?php if ($succes): ?>
        <div class="alert alert-success">
            <?= $succes ?> <a href="index.php">Voir les annonces</a>
        </div>
    <?php endif; ?>

    <form method="POST" action="publier.php" enctype="multipart/form-data">

        <div class="form-group">
            <label>Titre de l'annonce *</label>
            <input type="text" name="titre" placeholder="Ex: Vente de riz importé" required>
        </div>

        <div class="form-group">
            <label>Description *</label>
            <textarea name="description" rows="4" placeholder="Décrivez votre produit ou service en détail..." required></textarea>
        </div>

        <div class="form-group">
            <label>Catégorie *</label>
            <select name="categorie" required>
                <option value="">-- Choisir une catégorie --</option>
                <option value="Alimentaire">🍔 Alimentaire</option>
                <option value="Vêtements">👗 Vêtements</option>
                <option value="Électronique">📱 Électronique</option>
                <option value="Services">🔧 Services</option>
                <option value="Autre">📦 Autre</option>
            </select>
        </div>

        <div class="form-group">
            <label>Prix (FCFA) *</label>
            <input type="number" name="prix" placeholder="Ex: 5000" min="1" required>
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" name="negociable"> 
                Prix négociable
            </label>
        </div>

        <div class="form-group">
            <label>Localisation dans Bini-Dang</label>
            <input type="text" name="localisation" placeholder="Ex: Campus, Marché, Résidence...">
        </div>

        <div class="form-group">
            <label>Photos (max 5, JPG/PNG, max 2Mo chacune)</label>
            <input type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/jpg">
        </div>

        <button type="submit" class="btn-submit">📢 Publier l'annonce</button>

        <div class="form-link">
            <a href="index.php">← Retour à l'accueil</a>
        </div>

    </form>
</div>

<?php include 'includes/footer.php'; ?>