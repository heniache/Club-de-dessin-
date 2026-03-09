<?php
session_start();
include_once '../template/header.php';
include_once '../app/controller/userController.php';
include_once '../app/database/databaseConnection.php';
include_once '../app/enum/UserRole.php';

$msg = "";
requireLogin();
$userController = new userController();
$userData = $userController->getDataUser($_SESSION['role'],$_SESSION['userId']);
$roleEnum = UserRole::fromString($_SESSION['role']);

if (empty($userData)) {
    die('Utilisateur introuvable');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nom'     => $_POST['nom'] ?? '',
        'prenom'  => $_POST['prenom'] ?? '',
        'login'   => $_POST['login'] ?? '',
        'adresse' => $_POST['adresse'] ?? '',
    ];

	$dataRole = [];

    if ($roleEnum !== null) {
        foreach ($roleEnum->getRequiredFieldsUpdateProfils() as $field) {
            if (isset($_POST[$field])) {
                $dataRole[$field] = $_POST[$field];
            }
        }
    }
    if ($userController->updateUserProfil($_SESSION['role'],$_SESSION['userId'], $data,$dataRole)) {
		$msg = "Réussie modification";
	} else {
		$msg = "Erreur modification";
	}
	$userData = $userController->getDataUser($_SESSION['role'],$_SESSION['userId']);
}?>
<div class="profile-form">
<form action="#" method="post">
	<table>
		<tr><td colspan=2><div class='page-title'>Information de l'utilisateur</div></td></tr>
		<tr><td>
		<label for="nom">Nom</label>
		</td><td>
		<input type="text" name="nom" value="<?= htmlspecialchars($userData['nom'] ?? '') ?>" id="nom">
		</td></tr>
		<tr><td>
		<label for="prenom">Prénom</label>
		</td><td>
		<input type="text" name="prenom" value="<?= htmlspecialchars($userData['prenom'] ?? '') ?>" id="prenom">
		</td></tr>
		<tr><td>
		<label for="login">Identifiant</label>
		</td><td>
		<input type="text" name="login" value="<?= htmlspecialchars($userData['login'] ?? '') ?>" id="login">
		</td></tr>
		<tr><td>
		<label for="dateNaissance">Date de naissance</label>
		</td><td>
		<input type="date" name="dateNaissance" value="<?= htmlspecialchars($userData['dateNaissance'] ?? '') ?>" id="dateNaissance">
		</td></tr>
		<tr><td>
		<label for="adresse">Adresse</label>
		</td><td>
		<input type="text" name="adresse" value="<?= htmlspecialchars($userData['adresse'] ?? '') ?>" id="adresse">
		</td></tr>

		<?php if ($roleEnum !== null): ?>
			<?php foreach ($roleEnum->getRequiredFieldsUpdateProfilAffichage() as $field => $config): ?>
				<tr>
					<td>
						<label for="<?= $field ?>"><?= ucfirst($field) ?></label>
					</td>
					<td>
						<input
							type="<?= $config['type'] ?>"
							name="<?= $field ?>"
							id="<?= $field ?>"
							value="<?= htmlspecialchars($userData[$field] ?? '') ?>"
							<?= !empty($config['step']) ? 'step="'.$config['step'].'"' : '' ?>
							<?= $config['required'] ? 'required' : '' ?>
							<?= !empty($config['disabled']) && $config['disabled'] ? 'disabled' : '' ?>
						>
					</td>
				</tr>
			<?php endforeach; ?>
		<?php endif; ?>
		<tr><td colspan=2>
			<div class="form-actions-inline">
				<input type="submit" value="Mettre à jour" class="btn btn--outline btn--small btn--update">
				<a href="accueil.php" class="btn btn--secondary btn--small">Retour</a>
			</div>
		</td></tr>
	</table>
</form>
</div>
 
<?php 
	$js=array("../asset/js/inscription.js");
	include_once '../template/footer.php';
?>