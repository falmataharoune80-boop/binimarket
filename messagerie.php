<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit();
}

$user_id        = $_SESSION['user_id'];
$annonce_id     = isset($_GET['annonce_id'])     ? intval($_GET['annonce_id'])     : 0;
$destinataire_id = isset($_GET['destinataire_id']) ? intval($_GET['destinataire_id']) : 0;

// Envoi d'un message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['contenu'])) {
    $contenu         = mysqli_real_escape_string($conn, trim($_POST['contenu']));
    $dest_id         = intval($_POST['destinataire_id']);
    $ann_id          = intval($_POST['annonce_id']);

    if ($dest_id != $user_id && !empty($contenu)) {
        mysqli_query($conn, "INSERT INTO messages (expediteur_id, destinataire_id, annonce_id, contenu)
                             VALUES ('$user_id', '$dest_id', '$ann_id', '$contenu')");
    }
    // Recharger la page
    header("Location: messagerie.php?annonce_id=$ann_id&destinataire_id=$dest_id");
    exit();
}

// Récupérer toutes les conversations de l'utilisateur
$conv_sql = "SELECT DISTINCT
                CASE WHEN m.expediteur_id = $user_id THEN m.destinataire_id ELSE m.expediteur_id END AS interlocuteur_id,
                m.annonce_id,
                a.titre AS annonce_titre,
                u.nom, u.prenom,
                MAX(m.date_envoi) AS dernier_message
             FROM messages m
             JOIN users u ON u.id = CASE WHEN m.expediteur_id = $user_id THEN m.destinataire_id ELSE m.expediteur_id END
             JOIN annonces a ON a.id = m.annonce_id
             WHERE m.expediteur_id = $user_id OR m.destinataire_id = $user_id
             GROUP BY interlocuteur_id, m.annonce_id
             ORDER BY dernier_message DESC";
$conv_result = mysqli_query($conn, $conv_sql);

// Récupérer les messages d'une conversation spécifique
$messages = [];
$destinataire = null;
$annonce_titre = '';

if ($annonce_id > 0 && $destinataire_id > 0) {
    // Marquer comme lus
    mysqli_query($conn, "UPDATE messages SET lu=1
                         WHERE annonce_id=$annonce_id
                         AND expediteur_id=$destinataire_id
                         AND destinataire_id=$user_id");

    $msg_sql = "SELECT m.*, u.nom, u.prenom FROM messages m
                JOIN users u ON u.id = m.expediteur_id
                WHERE m.annonce_id=$annonce_id
                AND ((m.expediteur_id=$user_id AND m.destinataire_id=$destinataire_id)
                OR   (m.expediteur_id=$destinataire_id AND m.destinataire_id=$user_id))
                ORDER BY m.date_envoi ASC";
    $msg_result = mysqli_query($conn, $msg_sql);
    while ($msg = mysqli_fetch_assoc($msg_result)) {
        $messages[] = $msg;
    }

    // Infos destinataire
    $dest_result = mysqli_query($conn, "SELECT * FROM users WHERE id=$destinataire_id");
    $destinataire = mysqli_fetch_assoc($dest_result);

    // Titre annonce
    $ann_result = mysqli_query($conn, "SELECT titre FROM annonces WHERE id=$annonce_id");
    $ann = mysqli_fetch_assoc($ann_result);
    $annonce_titre = $ann ? $ann['titre'] : '';
}

include 'includes/header.php';
?>

<div style="max-width:1000px; margin:30px auto; padding:0 20px;">
    <h2 style="color:#1A3C6E; margin-bottom:20px;">💬 Messagerie</h2>

    <div style="display:grid; grid-template-columns:300px 1fr; gap:20px;">

        <!-- LISTE DES CONVERSATIONS -->
        <div style="background:white; border-radius:14px; box-shadow:0 2px 10px rgba(0,0,0,0.07); overflow:hidden;">
            <div style="background:#1A3C6E; color:white; padding:14px 16px; font-weight:bold; font-size:14px;">
                📋 Conversations
            </div>

            <?php if ($conv_result && mysqli_num_rows($conv_result) > 0): ?>
                <?php while ($conv = mysqli_fetch_assoc($conv_result)): ?>
                    <?php
                    $actif = ($conv['interlocuteur_id'] == $destinataire_id && $conv['annonce_id'] == $annonce_id);
                    ?>
                    <a href="messagerie.php?annonce_id=<?= $conv['annonce_id'] ?>&destinataire_id=<?= $conv['interlocuteur_id'] ?>"
                       style="display:block; padding:14px 16px; border-bottom:1px solid #f0f0f0;
                              background:<?= $actif ? '#f0f4ff' : 'white' ?>;
                              text-decoration:none; color:#1c1c1c;">
                        <div style="font-weight:bold; font-size:13px; color:#1A3C6E;">
                            👤 <?= htmlspecialchars($conv['prenom'].' '.$conv['nom']) ?>
                        </div>
                        <div style="font-size:11px; color:#888; margin-top:3px;">
                            📢 <?= htmlspecialchars(substr($conv['annonce_titre'], 0, 30)) ?>...
                        </div>
                        <div style="font-size:11px; color:#aaa; margin-top:2px;">
                            <?= date('d/m/Y H:i', strtotime($conv['dernier_message'])) ?>
                        </div>
                    </a>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="padding:24px; text-align:center; color:#888; font-size:13px;">
                    Aucune conversation.<br>
                    Contactez un vendeur depuis une annonce.
                </div>
            <?php endif; ?>
        </div>

        <!-- ZONE DE CHAT -->
        <div style="background:white; border-radius:14px; box-shadow:0 2px 10px rgba(0,0,0,0.07); overflow:hidden; display:flex; flex-direction:column;">

            <?php if ($destinataire && $annonce_id > 0): ?>

                <!-- En-tête chat -->
                <div style="background:#1A3C6E; color:white; padding:14px 20px;">
                    <div style="font-weight:bold;">
                        👤 <?= htmlspecialchars($destinataire['prenom'].' '.$destinataire['nom']) ?>
                    </div>
                    <div style="font-size:12px; opacity:0.8; margin-top:2px;">
                        📢 <?= htmlspecialchars($annonce_titre) ?>
                    </div>
                </div>

                <!-- Messages -->
                <div id="messages-box" style="flex:1; padding:16px; overflow-y:auto; max-height:400px; display:flex; flex-direction:column; gap:10px;">
                    <?php if (empty($messages)): ?>
                        <div style="text-align:center; color:#aaa; font-size:13px; margin-top:40px;">
                            Démarrez la conversation !
                        </div>
                    <?php else: ?>
                        <?php foreach ($messages as $msg): ?>
                            <?php $estMoi = $msg['expediteur_id'] == $user_id; ?>
                            <div style="display:flex; justify-content:<?= $estMoi ? 'flex-end' : 'flex-start' ?>;">
                                <div style="max-width:70%; padding:10px 14px; border-radius:<?= $estMoi ? '14px 14px 0 14px' : '14px 14px 14px 0' ?>;
                                            background:<?= $estMoi ? '#1A3C6E' : '#f0f4ff' ?>;
                                            color:<?= $estMoi ? 'white' : '#1c1c1c' ?>; font-size:14px;">
                                    <?= nl2br(htmlspecialchars($msg['contenu'])) ?>
                                    <div style="font-size:10px; opacity:0.6; margin-top:4px; text-align:right;">
                                        <?= date('H:i', strtotime($msg['date_envoi'])) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Formulaire envoi -->
                <form method="POST" action="messagerie.php"
                      style="padding:14px 16px; border-top:1px solid #f0f0f0; display:flex; gap:10px;">
                    <input type="hidden" name="destinataire_id" value="<?= $destinataire_id ?>">
                    <input type="hidden" name="annonce_id"      value="<?= $annonce_id ?>">
                    <input type="text" name="contenu" placeholder="Écrivez votre message..."
                           style="flex:1; padding:10px 14px; border:1px solid #ddd; border-radius:24px;
                                  font-size:14px; outline:none;"
                           autocomplete="off" required>
                    <button type="submit"
                            style="background:#1A3C6E; color:white; border:none; padding:10px 20px;
                                   border-radius:24px; cursor:pointer; font-weight:bold;">
                        Envoyer ➤
                    </button>
                </form>

            <?php else: ?>
                <div style="flex:1; display:flex; align-items:center; justify-content:center;
                            flex-direction:column; color:#aaa; padding:40px;">
                    <p style="font-size:48px; margin-bottom:10px;">💬</p>
                    <p>Sélectionnez une conversation</p>
                    <p style="font-size:13px; margin-top:8px;">
                        ou contactez un vendeur depuis une annonce.
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    // Scroll automatique vers le bas
    const box = document.getElementById('messages-box');
    if (box) box.scrollTop = box.scrollHeight;
</script>

<?php include 'includes/footer.php'; ?>