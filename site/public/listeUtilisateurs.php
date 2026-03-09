<?php
session_start();
require_once '../app/security/auth.php';
require_once '../app/controller/userController.php';
require_once '../app/enum/UserRole.php';

requireRole(UserRole::ADMIN,UserRole::DIRECTEUR, UserRole::PRESIDENT);

$userController = new userController();
$listeData = $userController->getListUser();
include_once '../template/header.php';
?>

<h1 class="page-title" >Liste des membres</h1>
    <table class="concours-table">
        <thead>
            <th>Nom</th>
            <th>Prenom</th>
            <th>Adresse</th>
            <th>dateNaissance</th>
            <th>dateDebut</th>
            <th>specialite</th>
            <th>prime</th>
            <?php if($_SESSION['role'] !== UserRole::DIRECTEUR->value):?>
                <th>Club</th>
            <?php endif ?>
        </thead>
        
        <?php 
        foreach ($listeData as $c):
                if(isset($c['dateNaissance']) && isset($c['dateDebut']) ){
                    $dateNaiss = new DateTime($c['dateNaissance']);
                    $dateDebut = new DateTime($c['dateDebut']);
                }
            ?>
            <tr>
                <td><?= htmlspecialchars($c['nom'] ?? '') ?></td>
                <td><?= htmlspecialchars($c['prenom'] ?? '') ?></td>
                <td><?= htmlspecialchars($c['adresse'] ?? '') ?></td>
                <td><?= $dateNaiss->format('d/m/Y') ?></td>
                <td><?= $dateDebut->format('d/m/Y') ?></td>
                <td><?= htmlspecialchars($c['specialite'] ?? '') ?></td>
                <td><?= htmlspecialchars($c['prime'] ?? '') ?></td>
                <?php if($_SESSION['role'] != UserRole::DIRECTEUR->value):?>
                    <td><?= htmlspecialchars($c['nomClub'] ?? '') ?></td>
                <?php endif ?>

            </tr>
        <?php endforeach; ?>
    </table>
    <?php if ($_SESSION['role'] === UserRole::ADMIN->value): ?>
    	<input type="submit" id="idBtnCreateConcour" class="btn btn--primary btn--small" value="Créez un concours"> 
    <?php endif?>
<?php include_once '../template/footer.php'; ?>