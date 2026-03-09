<?php
session_start();
require_once '../app/security/auth.php';
requireLogin();
require_once __DIR__ . '/../app/database/databaseConnection.php';
include_once '../template/header.php';

$pdo = databaseConnection::getConnection();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: dessins.php');
    exit;
}

// Fetch dessin with related info
$stmt = $pdo->prepare("SELECT d.*, con.theme, con.annee, ucomp.numClub, ucomp.nom AS compNom, ucomp.prenom AS compPrenom, cl.nomClub
    FROM Dessin d
    JOIN Competiteur comp ON d.numCompetiteur = comp.numCompetiteur
    JOIN Utilisateur ucomp ON comp.numCompetiteur = ucomp.numUtilisateur
    JOIN Concours con ON d.numConcours = con.numConcours
    LEFT JOIN Club cl ON ucomp.numClub = cl.numClub
    WHERE d.numDessin = ?");
$stmt->execute([$id]);
$dessin = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$dessin) {
    echo "<div class=\"hero-card\"><p>Dessin introuvable.</p></div>";
    include_once '../template/footer.php';
    exit;
}

// Access control: mirror dessins.php rules
$currentUserId = $_SESSION['userId'] ?? null;
$currentRole = $_SESSION['role'] ?? null;
$allowed = false;
if ($currentRole === 'Administrateur') $allowed = true;
elseif ($currentRole === 'Competiteur' && (int)$dessin['numCompetiteur'] === (int)$currentUserId) $allowed = true;
elseif ($currentRole === 'Evaluateur') {
    $j = $pdo->prepare('SELECT 1 FROM Jury WHERE numDessin = ? AND numEvaluateurs = ?');
    $j->execute([$id, $currentUserId]);
    $allowed = (bool)$j->fetchColumn();
} elseif ($currentRole === 'Directeur' || $currentRole === 'President') {
    $stmt2 = $pdo->prepare('SELECT numClub FROM Utilisateur WHERE numUtilisateur = ?');
    $stmt2->execute([$currentUserId]);
    $ur = $stmt2->fetch();
    $userClub = $ur['numClub'] ?? null;
    if ($userClub && $userClub == $dessin['numClub']) $allowed = true;
}

if (!$allowed) {
    echo "<div class=\"hero-card\"><p>Accès refusé.</p></div>";
    include_once '../template/footer.php';
    exit;
}

function resolveDessinUrl(?string $filename): ?string {
    if (empty($filename)) return null;
    // Normalise les chemins Windows/relatifs et accepte les valeurs
    // générées par les scripts (ex: '../drawings/icons/...').
    $filename = str_replace('\\', '/', $filename);
    if (($pos = strpos($filename, 'drawings/icons/')) !== false) {
        return '/' . substr($filename, $pos);
    }

    $uploadsDir =  __DIR__ .'drawings/uploads/';
    $iconsDir =   __DIR__ .'drawings/icons/';
    $uploadsWeb = 'drawings/uploads/';
    $iconsWeb = 'drawings/icons/';
    if (preg_match('#^https?://#i', $filename) || strpos($filename, '/') === 0) return $filename;
    if (file_exists($uploadsDir . $filename)) return $uploadsWeb . $filename;
    if (file_exists($iconsDir . $filename)) return $iconsWeb . $filename;
    if (file_exists(__DIR__ . '/../' . $filename)) return '/' . ltrim($filename, '/');
    return null;
}

$imgUrl = resolveDessinUrl($dessin['leDessin']);
// If a thumbnail URL was passed via ?thumb=..., prefer it (decoded then resolved)
if (!empty($_GET['thumb'])) {
    $thumbRaw = urldecode($_GET['thumb']);
    $thumbResolved = resolveDessinUrl($thumbRaw);
    if ($thumbResolved) {
        $imgUrl = $thumbResolved;
    }
}

?>

<section class="hero">
    <div class="hero-card">
        <div class="hero-logo">Draw'<span class="purple-text">It</span></div>
        <h1>Dessin #<?= htmlspecialchars($dessin['numDessin']) ?></h1>

        <div style="display:flex;gap:1.5rem;flex-wrap:wrap;justify-content:center;align-items:flex-start;">
            <div style="flex:0 0 560px;">
                <?php if ($imgUrl): ?>
                    <img id="main-dessin-img" src="<?= htmlspecialchars($imgUrl) ?>" alt="dessin" style="width:100%;border-radius:8px;box-shadow:0 8px 28px rgba(0,0,0,0.08);" />
                <?php else: ?>
                    <div style="width:560px;height:360px;background:#f0f0f0;display:flex;align-items:center;justify-content:center;color:#999;border-radius:8px;">Pas d'image</div>
                <?php endif; ?>
            </div>

            <div style="max-width:420px;flex:1;">
                <h2 style="margin-top:0"><?= htmlspecialchars($dessin['compPrenom'] . ' ' . $dessin['compNom']) ?></h2>
                <p><strong>Club :</strong> <?= htmlspecialchars($dessin['nomClub'] ?? '-') ?></p>
                <p><strong>Concours :</strong> <?= htmlspecialchars($dessin['theme'] . ' (' . $dessin['annee'] . ')') ?></p>
                <p><strong>Date de remise :</strong> <?= htmlspecialchars($dessin['dateRemise']) ?></p>
                <p><strong>Classement :</strong> <?= htmlspecialchars($dessin['classement'] ?? '-') ?></p>
                <?php if (!empty($dessin['commentaire'])): ?>
                    <p><strong>Commentaire :</strong><br><?= nl2br(htmlspecialchars($dessin['commentaire'])) ?></p>
                <?php endif; ?>

                <div style="margin-top:1rem;display:flex;gap:0.5rem;">
                    <a href="dessins.php" class="btn btn--outline btn--small">Retour</a>
                    <?php if ($currentRole === 'Evaluateur'): ?>
                        <a href="#" class="btn btn--primary btn--small">Evaluer</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</section>

<?php include_once '../template/footer.php';
