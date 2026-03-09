<?php
session_start();
require_once '../app/security/auth.php';
requireLogin();
include_once '../template/header.php';
?>

<section class="hero">
	<div class="hero-card">
		<div class="hero-logo">Draw'<span class="purple-text">It</span></div>
		<h2 class="hero-subtitle">Concours en cours</h2>
		<p class="hero-desc">Consultez les concours actifs, participez en soumettant vos dessins et suivez les évaluations.</p>
		<div class="hero-actions">
			<a href="listeConcours.php" class="btn btn--primary btn--small">Voir les concours</a>
			<?php if (!empty($_SESSION['userId'])): ?>
				<a href="profil.php" class="btn btn--outline btn--small">Mon profil</a>
			<?php else: ?>
				<a href="connexion.php" class="btn btn--outline btn--small">Se connecter</a>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php include_once '../template/footer.php';

