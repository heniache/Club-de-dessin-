<?php
session_start();
require_once '../app/security/auth.php';
requireLogin();
require_once __DIR__ . '/../app/controller/dessinController.php';
require_once __DIR__ . '/../app/service/concoursService.php';

$dc = new dessinController();
$cs = new concoursService();
$listeConcours = $cs->getListeConcours();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // simple validation
    $numConcours = intval($_POST['numConcours'] ?? 0);
    $commentaire = trim($_POST['commentaire'] ?? '');

    if ($numConcours <= 0) {
        $error = 'Veuillez sélectionner un concours.';
    } elseif (!isset($_FILES['leDessin']) || $_FILES['leDessin']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Erreur lors du téléversement du fichier.';
    } else {
        $file = $_FILES['leDessin'];
        // basic checks: size and mime
        $maxSize = 5 * 1024 * 1024; // 5MB
        if ($file['size'] > $maxSize) {
            $error = 'Fichier trop volumineux (max 5MB).';
        } else {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
            $allowed = ['image/jpeg','image/png','image/gif','image/svg+xml'];
            if (!in_array($mime, $allowed, true)) {
                $error = 'Type de fichier non autorisé. Utilisez jpg, png, gif ou svg.';
            } else {
                $uploadsDir =  __DIR__ . '/drawings/uploads';
                if (!is_dir($uploadsDir)) {
                    mkdir($uploadsDir, 0755, true);
                }
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $basename = bin2hex(random_bytes(8));
                $filename = $basename . '.' . ($ext ?: 'png');
                $targetPath = $uploadsDir . '/' . $filename;
                if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                    $dbPath = '/drawings/uploads/' . $filename;
                    $numCompetiteur = intval($_SESSION['userId']);
                    $res = $dc->createDessin($numConcours, $numCompetiteur, $commentaire ?: null, $dbPath);
                    if ($res !== false) {
                        header('Location: details_concours.php?id=' . $numConcours . '&uploaded=1');
                        exit;
                    } else {
                        $error = 'Impossible d\'enregistrer le dessin en base de données.';
                        // remove uploaded file if DB failed
                        @unlink($targetPath);
                    }
                } else {
                    $error = 'Impossible de déplacer le fichier téléversé.';
                }
            }
        }
    }
}

include_once '../template/header.php';
?>

<div class="page-title">Soumettre un dessin</div>

<div class="form-connexion">
    <?php if ($error): ?>
        <div class="error-msg"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="success-msg"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form action="#" method="post" enctype="multipart/form-data">
        <div class="input-group">
            <label for="numConcours">Concours :</label>
            <select name="numConcours" id="numConcours" required>
                <option value="">-- Choisir un concours --</option>
                <?php foreach ($listeConcours as $c): ?>
                    <option value="<?= (int)$c['numConcours'] ?>"><?= htmlspecialchars($c['theme']) ?> (<?= htmlspecialchars($c['dateDebut']) ?> - <?= htmlspecialchars($c['dateFin']) ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="input-group">
            <label for="commentaire">Commentaire (optionnel) :</label>
            <textarea name="commentaire" id="commentaire" rows="4"></textarea>
        </div>

        <div class="input-group">
            <label for="leDessin">Fichier (jpg, png, gif, svg) :</label>
            <input type="file" name="leDessin" id="leDessin" accept="image/*" required>
        </div>

        <div class="form-actions">
            <input type="submit" class="btn btn--primary" value="Téléverser">
            <a href="listeConcours.php" class="btn btn--secondary">Retour</a>
        </div>
    </form>
</div>

<?php include_once '../template/footer.php';
