<?php
session_start();
include_once '../app/controller/userController.php';
include_once '../app/database/databaseConnection.php';

$msg = "";
$userController = new userController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (($_POST['password'] ?? '') !== ($_POST['passwordConfirm'] ?? '')) {
		$msg = "Les mots de passe ne correspondent pas";
	} else {
		unset($_POST['passwordConfirm']);
		$data = [
			'nom' => trim($_POST['nom'] ?? ''),
			'prenom' => trim($_POST['prenom'] ?? ''),
			'login' => trim($_POST['login'] ?? ''),
			'dateNaissance' => $_POST['dateNaissance'] ?? null,
			'adresse' => trim($_POST['adresse'] ?? ''),
			'password' => $_POST['password'] ?? ''
		];
		$result = $userController->createUser($data);

		if ($result === true) {
			$login = trim($_POST['login'] ?? '');
			$mdp = $_POST['password'] ?? '';
			if ($userController->login(['login'=>$login, 'password'=>$mdp])) {
				header("Location: accueil.php");
				exit;
			} else {
				$msg = "Identifiants incorrects";
			}
		} else {
			$msg = "Erreur lors de l'inscription : " . $result;
		}
	}
}
include_once '../template/header.php'; ?>

<div class="form-connexion">
	<p class="form-title">Inscription</p>
	<form action="#" method="post">

		<div class="error-msg">
            <?php echo $msg; ?>
        </div>

		<div class="input-group">
            <label for="nom">Nom</label>
            <input type="text" name="nom" id="nom" required>
        </div>

		<div class="input-group">
            <label for="prenom">Prénom</label>
            <input type="text" name="prenom" id="prenom" required>
        </div>

		<div class="input-group">
            <label for="login">Identifiant</label>
            <input type="text" name="login" id="login" required>
        </div>

		<div class="input-group">
			<label for="dateNaissance">Date de naissance</label>
			<input type="date" name="dateNaissance" id="dateNaissance" required>
		</div>

		<div class="input-group">
            <label for="adresse">Adresse</label>
			<input type="text" name="adresse" id="adresse" required>
		</div>

		<div class="input-group">
            <label for="password">Mot de passe</label>
			<input type="password" name="password" id="password" required>
		</div>

		<div class="input-group">
            <label for="passwordConfirm">Confirmation du mot de passe</label>
			<input type="password" name="passwordConfirm" id="passwordConfirm" required>
		</div>

		<div class="form-actions">
			<input type="submit" id="idSub" class="btn btn--primary btn--small" value="Créer mon compte">
        </div>

	</form>
</div>
 
<?php
	include_once '../template/footer.php';
?>