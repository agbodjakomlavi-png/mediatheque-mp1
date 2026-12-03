<?php
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/data/livres.php';

$titrePage = 'Détail du livre';
$pageActive = 'catalogue';
$idBrut = $_GET['id'] ?? null;
$id = is_string($idBrut) ? filter_var($idBrut, FILTER_VALIDATE_INT) : false;
$livre = ($id !== false && $id !== null && $id > 0)
    ? trouverLivreParId($livres, (int) $id)
    : null;

if ($livre !== null) {
    $titrePage = (string) $livre['titre'];
}

require __DIR__ . '/includes/header.php';
?>
<section class="page-heading compact-heading">
    <div class="container">
        <span class="eyebrow">FICHE DE LECTURE</span>
        <h1>Détail du livre</h1>
        <p>Consultez les informations de cette référence.</p>
    </div>
</section>
<section class="container detail-section section-space">
    <?php if ($livre === null): ?>
        <div class="notice notice-error detail-error" role="alert">
            <strong>Livre introuvable.</strong>
            <p>L’identifiant est absent, invalide ou ne correspond à aucun livre du catalogue.</p>
            <a class="button button-primary" href="catalogue.php">Retour au catalogue</a>
        </div>
    <?php else: ?>
        <a class="back-link" href="catalogue.php">&larr; Retour au catalogue</a>
        <article class="detail-card">
            <div class="detail-cover">
                <span class="cover-kicker">MÉDIATHÈQUE IPNET</span>
                <span class="cover-title"><?= e($livre['titre']) ?></span>
                <span class="cover-author"><?= e($livre['auteur']) ?></span>
                <span class="cover-id">RÉF. <?= (int) $livre['id'] ?></span>
            </div>
            <div class="detail-content">
                <span class="category-tag"><?= e($livre['categorie']) ?></span>
                <h2><?= e($livre['titre']) ?></h2>
                <p class="detail-byline">Écrit par <strong><?= e($livre['auteur']) ?></strong></p>
                <div class="detail-facts">
                    <div><span>Année de publication</span><strong><?= e($livre['annee']) ?></strong></div>
                    <div><span>Catégorie</span><strong><?= e($livre['categorie']) ?></strong></div>
                    <div><span>Prix indicatif</span><strong><?= number_format((float) $livre['prix'], 0, ',', ' ') ?> FCFA</strong></div>
                    <div><span>Disponibilité</span><strong class="<?= !empty($livre['disponible']) ? 'available-text' : 'unavailable-text' ?>"><?= !empty($livre['disponible']) ? 'Disponible' : 'Indisponible' ?></strong></div>
                </div>
                <p class="detail-note">Cette fiche présente les informations enregistrées dans le catalogue pédagogique de la Médiathèque IPNET.</p>
                <a class="button button-primary" href="catalogue.php">Continuer la découverte</a>
            </div>
        </article>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
