<?php
session_start();
require_once '../app/security/auth.php';
require_once '../app/controller/clubController.php';
require_once '../app/enum/UserRole.php';

requireRole(
    UserRole::ADMIN,
    UserRole::COMPETITEUR,
    UserRole::DIRECTEUR,
    UserRole::PRESIDENT,
    UserRole::EVALUATEUR,
    UserRole::SANS_ROLE
);

$clubController = new clubController();
$listeClubs = $clubController->getListeClubs();

include_once '../template/header.php';
?>

<link rel="stylesheet" href="/asset/css/inputGroup.css">

<div class="page-title">Liste des clubs</div>

<form id="clubFiltersForm" style="width:100%;max-width:1100px;margin:0 auto;margin-top:1rem;">
    <div style="display:flex;gap:0.75rem;flex-wrap:wrap;justify-content:center;align-items:flex-end;">
        <div class="inputGroup">
            <input type="text" id="filterNom" required>
            <label for="filterNom">Nom du club</label>
        </div>
        <div class="inputGroup">
            <input type="text" id="filterVille" required>
            <label for="filterVille">Ville</label>
        </div>
        <div class="inputGroup">
            <input type="text" id="filterDepartement" required>
            <label for="filterDepartement">Département</label>
        </div>
        <div class="inputGroup">
            <input type="text" id="filterRegion" required>
            <label for="filterRegion">Région</label>
        </div>
        <div class="inputGroup">
            <input type="number" id="filterAdherentsMin" min="0" required>
            <label for="filterAdherentsMin">Adhérents (min)</label>
        </div>

        <div style="display:flex;gap:0.5rem;align-items:center;margin-bottom:1em;">
            <a href="index.php" class="btn btn--primary btn--small">Retour</a>
            <button id="resetFilters" class="btn btn--outline btn--small" type="button">Réinitialiser</button>
        </div>
    </div>
</form>

<table class="concours-table" cellpadding="8">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Téléphone</th>
            <th>Adresse</th>
            <th>Ville</th>
            <th>Département</th>
            <th>Région</th>
            <th>Adhérents</th>
        </tr>
    </thead>
    <tbody id="tableClubs">
        <?php foreach ($listeClubs as $club): ?>
            <?php
                $nomClub = strtolower(trim((string)($club['nomClub'] ?? '')));
                $ville = strtolower(trim((string)($club['ville'] ?? '')));
                $departement = strtolower(trim((string)($club['departement'] ?? '')));
                $region = strtolower(trim((string)($club['region'] ?? '')));
                $adherents = (string)($club['nombreAdherents'] ?? '0');
            ?>
            <tr data-nom="<?= htmlspecialchars($nomClub, ENT_QUOTES) ?>"
                data-ville="<?= htmlspecialchars($ville, ENT_QUOTES) ?>"
                data-departement="<?= htmlspecialchars($departement, ENT_QUOTES) ?>"
                data-region="<?= htmlspecialchars($region, ENT_QUOTES) ?>"
                data-adherents="<?= htmlspecialchars($adherents, ENT_QUOTES) ?>">
                <td><?= htmlspecialchars($club['nomClub'] ?? '') ?></td>
                <td><?= htmlspecialchars($club['numTelephone'] ?? '') ?></td>
                <td><?= htmlspecialchars($club['adresse'] ?? '') ?></td>
                <td><?= htmlspecialchars($club['ville'] ?? '') ?></td>
                <td><?= htmlspecialchars($club['departement'] ?? '') ?></td>
                <td><?= htmlspecialchars($club['region'] ?? '') ?></td>
                <td><?= htmlspecialchars((string)($club['nombreAdherents'] ?? '')) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<script src="/asset/js/filtreListeClubs.js"></script>

<?php include_once '../template/footer.php'; ?>
