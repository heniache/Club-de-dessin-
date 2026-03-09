<?php
session_start();
require_once '../app/security/auth.php';
requireLogin();
require_once __DIR__ . '/../app/database/databaseConnection.php';

include_once '../template/header.php';

$pdo = databaseConnection::getConnection();

// Collect filters from GET
$searchName = trim($_GET['nomCompetiteur'] ?? '');
$searchNameEvaluateur = trim($_GET['nomEvaluateur'] ?? '');
$filterClub = trim($_GET['club'] ?? '');
$filterConcours = trim($_GET['concours'] ?? '');
$mode = isset($_GET['mode']) && in_array($_GET['mode'] ?? 'table', ['table','list','tree']) ? $_GET['mode'] : 'table';

$currentUserId = $_SESSION['userId'] ?? null;
$currentRole = $_SESSION['role'] ?? null;

function resolveDessinUrl(?string $filename): ?string
{
    if (empty($filename)) {
        return null;
    }

    // Normalisation
    $filename = str_replace('\\', '/', $filename);
    $filename = ltrim($filename, '/');

    // On retourne un URL web
    return '/' . $filename;
}



$select = "SELECT d.numDessin, d.leDessin, d.commentaire, d.dateRemise, d.classement,
           con.numConcours, con.theme, con.annee,
           ucomp.numUtilisateur AS numCompetiteur, ucomp.nom AS compNom, ucomp.prenom AS compPrenom,
           GROUP_CONCAT(CONCAT(ueval.prenom, ' ', ueval.nom) SEPARATOR ', ') AS listeEvaluateurs,
           cl.nomClub";
$from = " FROM Dessin d
    JOIN Evaluation e ON d.numDessin = e.numDessin
    JOIN Evaluateur eval ON e.numEvaluateurs = eval.numEvaluateur
    JOIN Utilisateur ueval ON eval.numEvaluateur = ueval.numUtilisateur
    JOIN Competiteur comp ON d.numCompetiteur = comp.numCompetiteur
    JOIN Utilisateur ucomp ON comp.numCompetiteur = ucomp.numUtilisateur
    JOIN Concours con ON d.numConcours = con.numConcours
    LEFT JOIN Club cl ON ucomp.numClub = cl.numClub";

$where = [];
$params = [];

// Gestion des rôles
if ($currentRole === null) {
    $where[] = '1=0';
} elseif ($currentRole === 'Administrateur') {
    // Tous les droits
}
elseif ($currentRole === 'Directeur' || $currentRole === 'President') {
    // Restreint au même club que l'utilisateur
    $stmt = $pdo->prepare('SELECT numClub FROM Dirige WHERE numDirecteur = ?');
    $stmt->execute([$currentUserId]);
    $userRow = $stmt->fetch();
    $userClub = $userRow['numClub'] ?? null;
    if ($userClub) {
        $where[] = 'ucomp.numClub = ?';
        $params[] = $userClub;
    } else {
        $where[] = '1=0';
    }
} elseif ($currentRole === 'Evaluateur') {
    $where[] = 'd.numDessin IN (SELECT d.numDessin FROM Jury j inner join Dessin d on j.numConcours = d.numConcours WHERE numEvaluateurs = ?)';
    $params[] = $currentUserId;
} elseif ($currentRole === 'Competiteur') {
    $where[] = 'd.numCompetiteur = ?';
    $params[] = $currentUserId;
} else {
    $where[] = '1=0';
}

// Filtres de recherche
if ($searchName !== '') {
    $where[] = '(ucomp.nom LIKE ? OR ucomp.prenom LIKE ? OR CONCAT(ucomp.prenom, " ", ucomp.nom) LIKE ?)';
    $like = "%" . $searchName . "%";
    $params[] = $like; $params[] = $like; $params[] = $like;
}

if ($searchNameEvaluateur !== '') {
    $where[] = 'd.numDessin IN (
        SELECT sub_e.numDessin 
        FROM Evaluation sub_e
        JOIN Evaluateur sub_eval ON sub_e.numEvaluateurs = sub_eval.numEvaluateur
        JOIN Utilisateur sub_ueval ON sub_eval.numEvaluateur = sub_ueval.numUtilisateur
        WHERE sub_ueval.nom LIKE ? 
        OR sub_ueval.prenom LIKE ? 
        OR CONCAT(sub_ueval.prenom, " ", sub_ueval.nom) LIKE ?
    )';
    
    $like = "%" . $searchNameEvaluateur . "%";
    $params[] = $like; 
    $params[] = $like; 
    $params[] = $like;
}

if ($filterClub !== '') {
    $where[] = 'cl.nomClub LIKE ?';
    $params[] = "%" . $filterClub . "%";
}

if ($filterConcours !== '') {
    $where[] = 'con.theme LIKE ? OR con.annee = ?';
    $params[] = "%" . $filterConcours . "%";
    $params[] = $filterConcours;
}

$whereSql = '';
if (!empty($where)) {
    $whereSql = ' WHERE ' . implode(' AND ', $where);
}

$groupBy = " GROUP BY d.numDessin ";

// Pagination
$perOptions = [25,50,100];
$per = isset($_GET['per']) && in_array((int)$_GET['per'], $perOptions) ? (int)$_GET['per'] : 25;
$page = max(1, intval($_GET['page'] ?? 1));
$offset = ($page - 1) * $per;

$countSql = "SELECT COUNT(*) as cnt" . $from . $whereSql;
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $per));

// Requête Finale
$orderBy = ' ORDER BY con.annee DESC, con.theme, ucomp.nom, d.dateRemise DESC';
$sql = $select . $from . $whereSql . $groupBy . $orderBy . ' LIMIT ' . intval($per) . ' OFFSET ' . intval($offset);
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$drawings = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Vue arborescence
$grouped = [];
foreach ($drawings as $row) {
    $cKey = $row['numConcours'] . ' - ' . $row['theme'] . ' (' . $row['annee'] . ')';
    $compKey = $row['numCompetiteur'] . ' - ' . ($row['compPrenom'] . ' ' . $row['compNom']);
    if (!isset($grouped[$cKey])) $grouped[$cKey] = [];
    if (!isset($grouped[$cKey][$compKey])) $grouped[$cKey][$compKey] = [];
    $grouped[$cKey][$compKey][] = $row;
}
?>

<link rel="stylesheet" href="/asset/css/inputGroup.css">

<section class="hero">
    <div class="hero-card">
        <div class="hero-logo">Draw'<span class="purple-text">It</span></div>
        <h1>Consultation des dessins</h1>

        <form id="dessinsFiltersForm" style="width:100%;max-width:1100px;margin-top:1rem;">
            <div style="display:flex;gap:0.75rem;flex-wrap:wrap;justify-content:center;align-items:flex-end;">
                <div class="inputGroup">
                    <input type="text" id="filterCompetiteur" required>
                    <label for="filterCompetiteur">Compétiteur</label>
                </div>
                <div class="inputGroup">
                    <input type="text" id="filterEvaluateur" required>
                    <label for="filterEvaluateur">Évaluateur</label>
                </div>
                <!-- <input type="text" name="nomEvaluateur" placeholder="Nom de l'évaluateur..." value="<?= htmlspecialchars($searchNameEvaluateur) ?>" /> -->
                <div class="inputGroup">
                    <input type="text" id="filterClub" required>
                    <label for="filterClub">Club</label>
                </div>
                <div class="inputGroup">
                    <input type="text" id="filterConcours" required>
                    <label for="filterConcours">Thème / année</label>
                </div>
                <div class="inputGroup">
                    <select name="mode" onchange="window.location.href='?mode='+this.value">
                        <option value="table" <?= $mode === 'table' ? 'selected' : '' ?>>Tableau</option>
                        <option value="list" <?= $mode === 'list' ? 'selected' : '' ?>>Liste</option>
                        <option value="tree" <?= $mode === 'tree' ? 'selected' : '' ?>>Arborescence</option>
                    </select>
                </div>
                <div style="display:flex;gap:0.5rem;align-items:center;margin-bottom:1em;">
                    <button id="resetFilters" class="btn btn--outline btn--small" type="button">Réinitialiser</button>
                    <a href="index.php" class="btn btn--primary btn--small">Retour</a>
                </div>
            </div>
        </form>

        <div style="width:100%;margin-top:1.5rem;">
            <?php if (empty($drawings)): ?>
                <p>Aucun dessin trouvé pour ces critères.</p>
            <?php else: ?>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.75rem;">
                <div style="color:#555;font-size:0.95rem;">Affichage <?= ($offset+1) ?> - <?= min($offset + $per, $total) ?> sur <?= $total ?> résultats</div>
                <div style="display:flex;gap:0.5rem;align-items:center;">
                    <?php if ($page > 1): ?>
                        <a class="btn btn--outline btn--small" href="?<?= http_build_query(array_merge($_GET,['page'=>$page-1,'per'=>$per])) ?>">&laquo; Prev</a>
                    <?php endif; ?>
                    <span style="font-size:0.95rem;color:#333;">Page <?= $page ?> / <?= $totalPages ?></span>
                    <?php if ($page < $totalPages): ?>
                        <a class="btn btn--outline btn--small" href="?<?= http_build_query(array_merge($_GET,['page'=>$page+1,'per'=>$per])) ?>">Next &raquo;</a>
                    <?php endif; ?>
                </div>
            </div>

                <?php if ($mode === 'table'): ?>
                    <table class="concours-table">
                        <thead>
                            <tr>
                                <th>Dessin</th>
                                <th>Compétiteur</th>
                                <th>Club</th>
                                <th>Concours</th>
                                <th>Date</th>
                                <th>Classement</th>
                                <th>Évaluateurs</th>
                                <th>Commentaire</th>
                            </tr>
                        </thead>
                        <tbody id="tableDessins">
                            <?php foreach ($drawings as $d): ?>
                                <tr data-competiteur="<?= htmlspecialchars(strtolower($d['compPrenom'] . ' ' . $d['compNom']), ENT_QUOTES) ?>"
                                    data-evaluateur="<?= htmlspecialchars(strtolower($d['listeEvaluateurs'] ?? ''), ENT_QUOTES) ?>"
                                    data-club="<?= htmlspecialchars(strtolower($d['nomClub'] ?? ''), ENT_QUOTES) ?>"
                                    data-concours="<?= htmlspecialchars(strtolower($d['theme'] . ' ' . $d['annee']), ENT_QUOTES) ?>">
                                    <td style="width:220px;">
                                        <?php $imgUrl = resolveDessinUrl($d['leDessin']); ?>
                                        <?php if ($imgUrl): ?>
                                                        <a href="voirDessin.php?id=<?= urlencode($d['numDessin']) ?>&thumb=<?= urlencode($imgUrl) ?>">
                                                            <?php $ext = strtolower(pathinfo(parse_url($imgUrl, PHP_URL_PATH), PATHINFO_EXTENSION)); ?>
                                                            <?php if ($ext === 'svg'): ?>
                                                                <img src="<?= htmlspecialchars($imgUrl) ?>" alt="dessin" style="max-width:200px;max-height:120px;object-fit:contain;border-radius:6px;background:#fff;padding:6px;" />
                                                            <?php else: ?>
                                                                <img src="<?= htmlspecialchars($imgUrl) ?>" alt="dessin" style="max-width:200px;max-height:120px;object-fit:cover;border-radius:6px;" />
                                                            <?php endif; ?>
                                                        </a>
                                        <?php else: ?>
                                            <div style="width:200px;height:120px;background:#f0f0f0;display:flex;align-items:center;justify-content:center;color:#999;border-radius:6px;">Pas d'image</div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($d['compPrenom'] . ' ' . $d['compNom']) ?></td>
                                    <td><?= htmlspecialchars($d['nomClub'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($d['theme'] . ' (' . $d['annee'] . ')') ?></td>
                                    <td><?= htmlspecialchars($d['dateRemise']) ?></td>
                                    <td><?= htmlspecialchars($d['classement'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($d['listeEvaluateurs']) ?></td>
                                    <td><?= htmlspecialchars($d['commentaire'] ?? '') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                <?php elseif ($mode === 'list'): ?>
                    <ul id="listeDessins" style="list-style:none;padding:0;display:flex;flex-direction:column;gap:1rem;">
                        <?php foreach ($drawings as $d): ?>
                            <li style="background:#fff;padding:1rem;border-radius:8px;box-shadow:0 4px 12px rgba(0,0,0,0.04);display:flex;gap:1rem;align-items:center;"
                                data-competiteur="<?= htmlspecialchars(strtolower($d['compPrenom'] . ' ' . $d['compNom']), ENT_QUOTES) ?>"
                                data-evaluateur="<?= htmlspecialchars(strtolower($d['listeEvaluateurs'] ?? ''), ENT_QUOTES) ?>"
                                data-club="<?= htmlspecialchars(strtolower($d['nomClub'] ?? ''), ENT_QUOTES) ?>"
                                data-concours="<?= htmlspecialchars(strtolower($d['theme'] . ' ' . $d['annee']), ENT_QUOTES) ?>">
                                <div style="width:160px;height:120px;flex-shrink:0;">
                                    <?php $imgUrl = resolveDessinUrl($d['leDessin']); ?>
                                    <?php if ($imgUrl): ?>
                                        <a href="voirDessin.php?id=<?= urlencode($d['numDessin']) ?>&thumb=<?= urlencode($imgUrl) ?>">
                                            <?php $ext = strtolower(pathinfo(parse_url($imgUrl, PHP_URL_PATH), PATHINFO_EXTENSION)); ?>
                                            <?php if ($ext === 'svg'): ?>
                                                <img src="<?= htmlspecialchars($imgUrl) ?>" alt="dessin" style="width:100%;height:100%;object-fit:contain;border-radius:6px;background:#fff;padding:6px;" />
                                            <?php else: ?>
                                                <img src="<?= htmlspecialchars($imgUrl) ?>" alt="dessin" style="width:100%;height:100%;object-fit:cover;border-radius:6px;" />
                                            <?php endif; ?>
                                        </a>
                                    <?php else: ?>
                                        <div style="width:100%;height:100%;background:#f0f0f0;display:flex;align-items:center;justify-content:center;color:#999;border-radius:6px;">Pas d'image</div>
                                    <?php endif; ?>
                                </div>
                                <div style="flex:1;">
                                    <div style="font-weight:700;"><?= htmlspecialchars($d['compPrenom'] . ' ' . $d['compNom']) ?> — <?= htmlspecialchars($d['theme']) ?> (<?= htmlspecialchars($d['annee']) ?>)</div>
                                    <div style="color:#555;font-size:0.95rem;">Club: <?= htmlspecialchars($d['nomClub'] ?? '-') ?> · Remis: <?= htmlspecialchars($d['dateRemise']) ?> · Classement: <?= htmlspecialchars($d['classement'] ?? '-') ?> · Évaluateurs: <?= htmlspecialchars($d['listeEvaluateurs'] ?? '-') ?></div>
                                    <?php if (!empty($d['commentaire'])): ?>
                                        <div style="margin-top:0.5rem;color:#333;"><?= htmlspecialchars($d['commentaire']) ?></div>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                <?php else: /* tree */ ?>
                    <div id="arborescenceDessins" style="text-align:left;">
                        <?php foreach ($grouped as $concours => $comps): ?>
                            <details open class="tree-concours" data-concours="<?= htmlspecialchars(strtolower($concours), ENT_QUOTES) ?>" style="margin-bottom:0.75rem;background:#fff;padding:0.75rem;border-radius:8px;box-shadow:0 4px 12px rgba(0,0,0,0.03);">
                                <summary style="font-weight:700;"><?= htmlspecialchars($concours) ?></summary>
                                <div style="margin-left:1rem;margin-top:0.5rem;">
                                    <?php foreach ($comps as $comp => $dessins): ?>
                                        <?php 
                                        $firstDessin = $dessins[0] ?? [];
                                        $clubName = strtolower($firstDessin['nomClub'] ?? '');
                                        ?>
                                        <details class="tree-competiteur" data-competiteur="<?= htmlspecialchars(strtolower($comp), ENT_QUOTES) ?>" data-club="<?= htmlspecialchars($clubName, ENT_QUOTES) ?>" style="margin-bottom:0.5rem;">
                                            <summary><?= htmlspecialchars($comp) ?></summary>
                                            <ul style="list-style: none; padding-left:1rem; margin-top:0.5rem;">
                                                <?php foreach ($dessins as $d): ?>
                                                    <li style="margin-bottom:0.5rem;display:flex;gap:0.75rem;align-items:center;">
                                                        <div style="width:100px;height:70px;flex-shrink:0;">
                                                            <?php 
                                                            $imgUrl = resolveDessinUrl($d['leDessin']); ?>
                                                            <?php if ($imgUrl): ?>
                                                                            <a href="voirDessin.php?id=<?= urlencode($d['numDessin']) ?>&thumb=<?= urlencode($imgUrl) ?>">
                                                                                <?php $ext = strtolower(pathinfo(parse_url($imgUrl, PHP_URL_PATH), PATHINFO_EXTENSION)); ?>
                                                                                <?php if ($ext === 'svg'): ?>
                                                                                    <img src="<?= htmlspecialchars($imgUrl) ?>" alt="dessin" style="width:100%;height:100%;object-fit:contain;border-radius:6px;background:#fff;padding:6px;" />
                                                                                <?php else: ?>
                                                                                    <img src="<?= htmlspecialchars($imgUrl) ?>" alt="dessin" style="width:100%;height:100%;object-fit:cover;border-radius:6px;" />
                                                                                <?php endif; ?>
                                                                            </a>
                                                                        <?php else: ?>
                                                                            <div style="width:100%;height:100%;background:#f0f0f0;display:flex;align-items:center;justify-content:center;color:#999;border-radius:6px;">No</div>
                                                                        <?php endif; ?>
                                                        </div>
                                                        <div>
                                                            <div style="font-weight:600;">Dessin #<?= htmlspecialchars($d['numDessin']) ?> — <?= htmlspecialchars($d['dateRemise']) ?></div>
                                                            <div style="font-size:0.9rem;color:#555;">Classement: <?= htmlspecialchars($d['classement'] ?? '-') ?> · <?= htmlspecialchars($d['commentaire'] ?? '') ?></div>
                                                        </div>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </details>
                                    <?php endforeach; ?>
                                </div>
                            </details>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            <?php endif; ?>
        </div>

    </div>
</section>

<script src="/asset/js/filtreListeDessins.js"></script>

<?php include_once '../template/footer.php'; ?>
