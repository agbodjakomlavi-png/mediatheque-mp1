<?php
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/data/livres.php';

$titrePage = 'Accueil';
$pageActive = 'accueil';
$nombreDisponibles = compterLivresDisponibles($livres);
$nombreTotal = count($livres);
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <span class="eyebrow"><span class="eyebrow-dot"></span> VOTRE ESPACE DE LECTURE</span>
            <h1>Chaque livre ouvre<br>une <em>nouvelle porte.</em></h1>
            <p class="hero-description">Explorez le catalogue de la Médiathèque IPNET, découvrez de nouveaux auteurs et trouvez votre prochaine lecture.</p>
            <div class="hero-actions">
                <a class="button button-primary" href="catalogue.php">Explorer le catalogue <span aria-hidden="true">&rarr;</span></a>
                <a class="button button-quiet" href="apropos.php">Découvrir la médiathèque</a>
            </div>
            <div class="hero-stats">
                <div><strong><?= $nombreDisponibles ?></strong><span>livres disponibles</span></div>
                <div class="stat-separator"></div>
                <div><strong><?= $nombreTotal ?></strong><span>références au catalogue</span></div>
            </div>
        </div>
        <div class="hero-art" aria-label="Illustration décorative de livres">
            <div class="art-orbit orbit-one"></div>
            <div class="art-orbit orbit-two"></div>
            <div class="book-stack">
                <div class="book book-back"><span>CONNAISSANCE</span></div>
                <div class="book book-middle"><span>IMAGINATION</span></div>
                <div class="book book-front"><span>LE SAVOIR<br>EN PARTAGE</span><small>IPNET LIBRARY</small></div>
            </div>
            <div class="art-note note-top">Lire · Apprendre · Grandir</div>
            <div class="art-note note-bottom">Depuis IPNET, avec passion.</div>
        </div>
    </div>
</section>
<section class="container home-intro section-space">
    <div>
        <span class="eyebrow">BIENVENUE</span>
        <h2>La lecture à portée de main.</h2>
    </div>
    <p>Parcourez une sélection de romans, d’ouvrages informatiques, de récits africains et de contes. Utilisez les catégories pour trouver rapidement un livre.</p>
</section>
<section class="category-strip">
    <div class="container category-strip-inner">
        <div><span class="category-icon">01</span><span><strong>Romans &amp; récits</strong><small>Des histoires à découvrir</small></span></div>
        <div><span class="category-icon">02</span><span><strong>Informatique</strong><small>Apprendre et progresser</small></span></div>
        <div><span class="category-icon">03</span><span><strong>Littérature africaine</strong><small>Des voix et des cultures</small></span></div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
