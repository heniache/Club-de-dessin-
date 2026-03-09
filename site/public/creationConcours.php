<?php
session_start();
include_once '../app/controller/concoursController.php';
include_once '../app/controller/userController.php';
include_once '../app/database/databaseConnection.php';
require_once '../app/enum/UserRole.php';
require_once '../app/enum/saison.php';

$msg = "";
$concoursController = new concoursController();
$userController = new userController();
$listePresident = $userController->getListUserByRole(UserRole::PRESIDENT->value);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$theme =  trim($_POST['theme'] ?? '');
	$dateDebut = trim($_POST['dateDebut'] ?? '');
	$dateFin = trim($_POST['dateFin'] ?? '');
	$saison =  trim($_POST['saison'] ?? '');
	$numPresident = trim($_POST['numPresident'] ?? '');

	if (empty($theme) ||empty($dateDebut) ||empty($dateFin) ||empty($saison) || empty($numPresident)) {
		$msg = "Tous les champs ne sont pas remplie.";
	}else{
		$data = [
			'theme' => $theme,
			'dateDebut' => $dateDebut,
			'dateFin' => $dateFin,
			'saison' => $saison,
			'numPresident' => $numPresident,
			'etat' => 'pas commence'
		];
		if($concoursController->createConcours($data)){
			$msg = "Concours crée";
		}else {
			$msg = "Erreur lors de la création de concours : ";
		}
	}
}
include_once '../template/header.php'; ?>

<div class="form-connexion">
	<p class="form-title">Nouveau Concours</p>
	<form action="#" method="post">
				<div class="error-msg">
            <?php echo $msg; ?>
        </div>

		<div class="input-group">
            <label for="theme">Thème</label>
            <input type="text" name="theme" id="theme" required>
        </div>

		<div class="input-group">
			<label for="dateDebut">Date de début</label>
			<input type="date" name="dateDebut" id="dateDebut" required>
		</div>

		<div class="input-group">
			<label for="dateFin">Date de fin</label>
			<input type="date" name="dateFin" id="dateFin" required>
		</div>

		<div class="input-group" id="group-saison">
			<label for="saison">Saison</label>
			<select name="saison" id="saison">
				<option value="">-- Sélectionner une saison --</option>
				<?php foreach (saison::cases() as $saison): ?>
					<option value="<?= $saison->value ?>">
						<?= $saison->value ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="input-group">
			<label for="numPresident">Président</label>
			<select name="numPresident" id="numPresident">
				<option value="">-- Sélectionner un président --</option>
				<?php
				foreach ($listePresident as $president): ?>
					<option value="<?= htmlspecialchars((string)$president['numUtilisateur']) ?>">
						<?= htmlspecialchars($president['nom'] . ' ' . $president['prenom']) ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="form-actions">
			<input type="submit" id="idSubConcours" class="btn btn--primary btn--small" value="Créer le concours">
        </div>

	</form>
</div>
 
 <script src="/asset/js/creationConcours.js"></script>
<?php
	include_once '../template/footer.php';
?>