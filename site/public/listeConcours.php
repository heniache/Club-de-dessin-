<?php
    session_start();
    require_once '../app/security/auth.php';
    require_once '../app/controller/concoursController.php';
    require_once '../app/enum/UserRole.php';
    require_once '../app/enum/etatConcours.php';

    requireRole(
        UserRole::ADMIN,
        UserRole::COMPETITEUR,
        UserRole::DIRECTEUR,
        UserRole::PRESIDENT,
        UserRole::EVALUATEUR,
        UserRole::SANS_ROLE
    );

    $concoursController = new concoursController();
    $listeData = $concoursController->getListeConcours();
    include_once '../template/header.php';
?>

<link rel="stylesheet" href="/asset/css/inputGroup.css">

<div class="page-title">Liste des concours</div>

<form id="concoursFiltersForm" style="width:100%;max-width:1100px;margin:0 auto;margin-top:1rem;">
    <div style="display:flex;gap:0.75rem;flex-wrap:wrap;justify-content:center;align-items:flex-end;">
        <div class="inputGroup">
            <input type="text" id="filterTheme" required>
            <label for="filterTheme">Thème</label>
        </div>
        <div class="inputGroup">
            <select id="filterDateMode">
                <option value="">Mode date</option>
                <option value="avant">Avant</option>
                <option value="apres">Après</option>
                <option value="entre">Entre</option>
            </select>
        </div>
        <div class="inputGroup">
            <input type="date" id="filterDateStart" class="filterDateStart">
        </div>
        <span id="filterAnd" class="filterAnd">et</span>
        <div class="inputGroup" id="inputGroupDateEnd" style="display:none;">
            <input type="date" id="filterDateEnd" class="filterDateEnd">
            <label for="filterDateEnd">Date fin</label>
        </div>
        <div class="inputGroup">
            <select id="filterEtat">
                <option value="">État</option>
                <?php foreach (etatConcours::cases() as $etat): ?>
                    <option value="<?= $etat->jsValue() ?>">
                        <?= $etat->label() ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="display:flex;gap:0.5rem;align-items:center;margin-bottom:1em;">
            <a href="index.php" class="btn btn--primary btn--small">Retour</a>
            <button id="resetFilters" class="btn btn--outline btn--small" type="button">Réinitialiser</button>
            <?php if(isset($_SESSION['role']) && $_SESSION['role'] ===  UserRole::ADMIN->value): ?>
                <a href="creationConcours.php" class="btn btn--primary btn--small">Créez un nouveau concours</a>
            <?php endif ?>
        </div>
    </div>
</form>

<table class="concours-table">
    <thead>
        <tr>
            <th>Thème</th>
            <th>Date début</th>
            <th>Date fin</th>
            <th>Durée (jours)</th>
            <th>État</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody id="tableConcours">
        <?php foreach ($listeData as $c): ?>
            <?php
                $dateDebut = new DateTime($c['dateDebut']);
                $dateFin   = new DateTime($c['dateFin']);
                $duration  = $dateDebut->diff($dateFin)->days;
                $etatNormalise = strtolower(str_replace('_', ' ', trim($c['etat'])));?>
            <tr data-theme="<?= strtolower(trim($c['theme'])) ?>"
                data-etat="<?= $etatNormalise ?>"
                data-date-start="<?= $c['dateDebut'] ?>"
                data-date-end="<?= $c['dateFin'] ?>">
                <td><?= htmlspecialchars($c['theme']) ?></td>
                <td><?= $dateDebut->format('d/m/Y') ?></td>
                <td><?= $dateFin->format('d/m/Y') ?></td>
                <td><?= $duration ?></td>
                <td><?= htmlspecialchars($c['etat']) ?></td>
                <td>
                    <a href="concours-<?= $c['numConcours'] ?>.php" class="btn btn--outline btn--small">Voir +</a>
                <td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
 <script src="/asset/js/filtreListeConcours.js"></script>
<?php include_once '../template/footer.php'; ?>
