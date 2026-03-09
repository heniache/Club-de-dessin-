<?php
	session_start();
	require_once '../app/controller/userController.php';
	require_once '../app/database/databaseConnection.php';
	$msg = "";

	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$userController = new userController();
		$login = trim($_POST['login'] ?? '');
		$mdp = $_POST['mdp'] ?? '';
		if ($userController->login(['login'=>$login, 'password'=>$mdp])) {
			header("Location: accueil.php");
			exit;
		} else {
			$msg = "Identifiants incorrects";
		}
	}
	include_once '../template/header.php'
?>

<div class="form-connexion">
    <p class="form-title">Connexion</p>
    
    <form action="#" method="post">
        
        <div class="error-msg">
            <?php echo $msg; ?>
        </div>

        <div class="input-group">
            <label for="login">Identifiant :</label>
            <input type="text" name="login" id="login">
        </div>

        <div class="input-group">
            <label for="mdp">Mot de passe :</label>
            <input type="password" name="mdp" id="mdp">
        </div>

        <div class="form-actions">
            <input type="submit" id="idSub" class="btn btn--outline btn--small" value="Se connecter">
            <a href="inscription.php" class="btn btn--primary btn--small">Inscription</a>
        </div>

    </form>
</div>

<?php include_once '../template/footer.php'; ?>	