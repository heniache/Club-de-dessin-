<?php
    session_start();
    require_once '../app/controller/concoursController.php';
    include_once '../template/header.php';
    $concoursController = new concoursController();

    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $concours = $concoursController->getDataConcours($id);
        $informationsGenerales = $concoursController->getDataConcoursInformationsGenerales($id);
        $participants = $concoursController->getDataConcoursCompetiteurs($id);
        $classement = $concoursController->getDataConcoursClassement($id);

        if (!$concours) {
            die("Concours introuvable");
        }
    } else {
        header('Location: accueil.php');
        exit();
    }
?>

<div class="concours-container">
    <header class="concours-header">
        <button id="backBtn" type="button" class="btn btn--secondary btn--small" onclick="retour()">Retour</button>        
        <div class="header-content">
            <h1><?= htmlspecialchars($concours['theme']) ?></h1>
            <span class="concours-status">
                <?= htmlspecialchars($concours['etat']) ?>
            </span>
        </div>
        <p class="concours-dates">Du <?= $concours['dateDebut'] ?> au <?= $concours['dateFin'] ?></p>
    </header>

    <div class="stats-container">
        <div class="stat-card">
            <span class="stat-value"><?= $informationsGenerales[0]['NbCompetiteurs'] ?? 0 ?></span>
            <span class="stat-label">Participants</span>
        </div>
        <div class="stat-card">
            <span class="stat-value"><?= $informationsGenerales[0]['NbDessinsPublies'] ?? 0 ?></span>
            <span class="stat-label">Dessins publiés</span>
        </div>
        <div class="stat-card">
            <span class="stat-value"><?= $informationsGenerales[0]['NbEvaluateurs'] ?? 0 ?></span> 
            <span class="stat-label">Évaluateurs</span>
        </div>
    </div>
    <div class="stats-container">
        <div class="stat-card">
            <span class="stat-value"><?= $informationsGenerales[0]['MoyenneNotes'] ?? 0 ?></span>
            <span class="stat-label">Moyenne des notes</span>
        </div>
        <div class="stat-card">
            <span class="stat-value"><?= $informationsGenerales[0]['NoteMinimale'] ?? 0 ?></span>
            <span class="stat-label">Note minimale</span>
        </div>
    </div>

    <div class="content-grid">
        
        <section class="card info-card">
            <h2>Informations générales</h2>
            <div class="info-item">
                <strong>Président du jury :</strong>
                <span><?= $informationsGenerales[0]['PrenomPresident'] ?? 'Non assigné' ?></span>
            </div>
            <div class="info-item">
                <strong>Thème :</strong>
                <span><?= htmlspecialchars($concours['theme']) ?></span>
            </div>
            <div class="info-item">
                <strong>Début :</strong>
                <span><?= $concours['dateDebut'] ?></span>
            </div>
            <div class="info-item">
                <strong>Fin :</strong>
                <span><?= $concours['dateFin'] ?></span>
            </div>
        </section>

        <section class="card participants-card">
            <h2>Participants</h2>
            <?php if (!empty($classement)): ?>
                <?php foreach ($participants as $participant): ?>
                        <div class="info-item">
                            <span><?= htmlspecialchars($participant['nom']) ?></span>
                            <span><?= htmlspecialchars($participant['prenom']) ?></span>
                        </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="placeholder-box">Aucun participant pour le moment</div>
            <?php endif; ?>
        </section>
        
    </div>

    <section class="card full-width">
        <h2>Résultats & Classement</h2>

        <div class="filters-toolbar">
            <div class="filter-group">
                <label for="filterName">Recherche</label>
                <input type="text" id="filterName" placeholder="Nom ou Prénom..." onkeyup="filterTable()">
            </div>
            
            <div class="filter-group">
                <label for="filterAge">Âge</label>
                <input type="number" id="filterAge" placeholder="Ex: 25" onkeyup="filterTable()">
            </div>

            <div class="filter-group">
                <label for="sortOrder">Classement</label>
                <select id="sortOrder" onchange="sortTable()">
                    <option value="asc">Croissant</option>
                    <option value="desc">Décroissant</option>
                </select>
            </div>
        </div>

        <?php if (empty($classement) || $concours['etat']=="en cours"): ?>
            <div class="placeholder-box">
                Le classement n'est pas encore disponible
            </div>
        <?php else: ?>
            <div class="div-classement">
                <table class="table-classement" id="tableClassement">
                    <thead>
                        <tr>
                            <th class="col-rank">#</th> <th class="col-img">Dessin</th>
                            <th>Participant</th>
                            <th>Âge</th>
                            <th>Note moyenne</th>
                            <th>Commentaire du jury</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($classement as $row): ?>
                            <tr class="rank-row rank-<?= $row['classement'] ?>">
                                
                                <td class="numero-classement">
                                    <span class="badge-rang"><?= $row['classement'] ?></span>
                                </td>

                                <td>
                                    <div>
                                        <a href="<?= htmlspecialchars($row['leDessin']) ?>" target="_blank">
                                            <img src="<?= htmlspecialchars($row['leDessin']) ?>" alt="Dessin de <?= htmlspecialchars($row['prenom']) ?>">
                                        </a>
                                    </div>
                                </td>

                                <td>
                                    <strong><?= htmlspecialchars($row['prenom']) ?> <?= htmlspecialchars($row['nom']) ?></strong>
                                </td>

                                <td>
                                    <?= (new DateTime($row['dateNaissance']))->diff(new DateTime())->y ?> ans
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['NoteMoyenne']) ?>
                                </td>

                                <td class="commentaire">
                                    <em>"<?= htmlspecialchars($row['commentaire'] ?? 'Aucun commentaire') ?>"</em>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>

<script src="/asset/js/filtreClassementConcours.js"></script>

<?php
	include_once '../template/footer.php';
?>