<?php
session_start();
include_once '../template/header.php';
?>

<section class="hero">
    <div class="hero-card">
        <div class="hero-logo">Draw'<span class="purple-text">It</span></div>
        <h1>À propos</h1>

        <p>Bienvenue sur notre plateforme dédiée aux concours de dessins 🎨
        Ce site a été imaginé et développé dans le cadre d'un projet en Bases de données relationnelles et applications web, avec pour ambition de proposer un outil clair, structuré et fonctionnel pour organiser et suivre des concours artistiques.</p>

        <p>Grâce à cette plateforme, les clubs de dessin peuvent participer à des concours, les compétiteurs déposer leurs œuvres, les évaluateurs attribuer des notes, et tous les utilisateurs consulter les résultats et classements.
        Le projet repose sur une base de données solide et une interface web intuitive, combinant rigueur technique et simplicité d’utilisation.</p>

        <h2>Qui sommes-nous ?</h2>
        <p>Nous sommes une équipe de quatre étudiants passionnés par l'informatique :</p>

        <ul class="team-list">
            <li>Henia Cherifi</li>
            <li>Hugo Blanchet</li>
            <li>Gradie-Xavier Yambu</li>
            <li>Quentin Kimppienne</li>
        </ul>

        <div class="hero-actions">
            <a href="listeConcours.php" class="btn btn--primary btn--small">Voir les concours</a>
            <?php if (empty($_SESSION['userId'])): ?>
                <a href="inscription.php" class="btn btn--outline btn--small">S'inscrire</a>
            <?php else: ?>
                <a href="consultations" class="btn btn--outline btn--small">Consulter les dessins</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include_once '../template/footer.php';


?>
