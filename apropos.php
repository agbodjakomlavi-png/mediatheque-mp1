<?php
require_once __DIR__ . '/includes/fonctions.php';

$titrePage = 'À propos';
$pageActive = 'apropos';
$dateDuJour = dateDuJour();
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
    <div class="container">
        <span class="eyebrow">NOTRE MÉDIATHÈQUE</span>
        <h1>À propos</h1>
        <p>Un espace de découverte, de partage et de connaissance.</p>
    </div>
</section>
<section class="container about-section section-space">
    <div class="about-highlight"><span class="about-monogram">IP</span><span>LA CONNAISSANCE<br>EN PARTAGE</span></div>
    <div class="about-copy">
        <span class="eyebrow">MÉDIATHÈQUE IPNET</span>
        <h2>Lire pour comprendre le monde.</h2>
        <p>La Médiathèque IPNET propose un catalogue de livres destiné à encourager la lecture, l’apprentissage et la curiosité. Les visiteurs peuvent parcourir les ouvrages, découvrir leurs auteurs et consulter les informations pratiques de chaque référence.</p>
        <p>Ce mini-site est réalisé dans le cadre des travaux pratiques de l’UE IT 231 – Développement Web I. Il met en application les bases de PHP : tableaux, fonctions, conditions, boucles, inclusion de fichiers et génération dynamique de HTML.</p>
        <div class="date-box"><span>Date du jour</span><strong><?= e($dateDuJour) ?></strong></div>
        <a class="button button-primary" href="catalogue.php">Voir le catalogue <span aria-hidden="true">&rarr;</span></a>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
