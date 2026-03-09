<?php if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../app/enum/UserRole.php'; ?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<link rel="stylesheet" href="/asset/css/MainTemplate.css">
		<link rel="stylesheet" href="/asset/css/FormConnexion.css">
		<link rel="stylesheet" href="/asset/css/ConcoursDetails.css">
		<link rel="stylesheet" href="/asset/css/Concours.css">
		<title>Draw'It - Plateforme concours de dessins</title>
	</head>
	<body>
		<header class="site-header">
			<div id="logo-accueil" class="logo">
				Draw'<span class="purple-text">It</span>
			</div>

			<nav class="main-nav">
				<ul>
					<li><a href="listeConcours.php">Concours</a></li>
					<li><a href="listeClubs.php">Clubs</a></li>
					<li><a href="profil.php">Profil</a></li>
					<?php if(isset($_SESSION['role']) && $_SESSION['role'] ===  UserRole::ADMIN->value | $_SESSION['role'] === UserRole::DIRECTEUR->value): ?>
					<li><a href="listeUtilisateurs.php">Membre</a></li>
					<?php endif;?>
					<?php if(isset($_SESSION['role']) && $_SESSION['role'] ===  UserRole::COMPETITEUR->value): ?>
					<li><a href="soumettreDessin.php">Soumettre</a></li>
					<?php endif;?>
					<li><a href="consultations">Consultations</a></li>
					<li><a href="apropos.php">A propos</a></li>
				</ul>
			</nav>

			<div class="header-actions">
				<?php if (!empty($_SESSION['userId'])): ?>
					<?php
						require_once __DIR__ . '/../app/controller/userController.php';
						$uc = new userController();
						$uData = $uc->getDataUser($_SESSION['role'], $_SESSION['userId']);
						$displayName = trim(($uData['prenom'] ?? '') . ' ' . ($uData['nom'] ?? '')) ?: ($uData['login'] ?? '');
						// Determine role badge (letter + class)
						$userRoleStr = $_SESSION['role'] ?? '';
						$roleLetter = 'U';
						$roleClass = 'role-U';
						switch ($userRoleStr) {
							case UserRole::ADMIN->value:
								$roleLetter = 'A'; $roleClass = 'role-A'; break;
							case UserRole::EVALUATEUR->value:
								$roleLetter = 'E'; $roleClass = 'role-E'; break;
							case UserRole::DIRECTEUR->value:
								$roleLetter = 'D'; $roleClass = 'role-D'; break;
							case UserRole::COMPETITEUR->value:
								$roleLetter = 'C'; $roleClass = 'role-C'; break;
							case UserRole::PRESIDENT->value:
								$roleLetter = 'P'; $roleClass = 'role-P'; break;
							default:
								$roleLetter = 'U'; $roleClass = 'role-U';
						}
					?>
					<span class="role-badge <?= $roleClass ?>"><?= htmlspecialchars($roleLetter) ?></span>
					<span class="header-username"><?= htmlspecialchars($displayName) ?></span>
					<a href="logout.php" class="btn btn--outline">Se déconnecter</a>
				<?php else: ?>
					<a href="connexion.php" class="btn btn--outline">Se connecter</a>
				<?php endif; ?>
			</div>

		</header>

		<main class="main-content">
			<div class="page-container">
