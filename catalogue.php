<?php
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/data/livres.php';

$titrePage = 'Catalogue';
$pageActive = 'catalogue';
$categories = array_values(array_unique(array_map(
    static fn (array $livre): string => (string) $livre['categorie'],
    $livres
)));
sort($categories, SORT_NATURAL | SORT_FLAG_CASE);

$parametrePresent = array_key_exists('categorie', $_GET);
$categorieDemandee = '';
$livresAffiches = $livres;
$erreurCategorie = '';

if ($parametrePresent) {
    $valeurBrute = $_GET['categorie'];
    if (!is_string($valeurBrute)) {
        $erreurCategorie = 'Le format de la catégorie est invalide.';
        $livresAffiches = [];
    } else {
        $categorieDemandee = trim($valeurBrute);
        $categorieValide = false;
        foreach ($categories as $categorie) {
            if (strcasecmp($categorie, $categorieDemandee) === 0) {
                $categorieDemandee = $categorie;
                $categorieValide = true;
                break;
            }
        }

        if ($categorieDemandee === '' || !$categorieValide) {
            $erreurCategorie = 'Cette catégorie n’existe pas dans le catalogue.';
            $livresAffiches = [];
        } else {
            $livresAffiches = filtrerParCategorie($livres, $categorieDemandee);
        }
    }
}

require __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
    <div class="container">
        <span class="eyebrow">LA COLLECTION IPNET</span>
        <h1>Le catalogue</h1>
        <p>Des livres pour nourrir votre curiosité et faire grandir vos idées.</p>
    </div>
</section>
<section class="container catalogue-section section-space">
    <div class="catalogue-toolbar">
        <div>
            <h2><?= $parametrePresent && $erreurCategorie === '' ? 'Catégorie : ' . e($categorieDemandee) : 'Tous les livres' ?></h2>
            <p><?= count($livresAffiches) ?> livre(s) affiché(s)</p>
        </div>
        <div class="filter-links" aria-label="Filtrer par catégorie">
            <a class="filter-chip <?= !$parametrePresent ? 'selected' : '' ?>" href="catalogue.php">Tout voir</a>
            <?php foreach ($categories as $categorie): ?>
                <a class="filter-chip <?= $parametrePresent && $erreurCategorie === '' && strcasecmp($categorieDemandee, $categorie) === 0 ? 'selected' : '' ?>"
                   href="catalogue.php?categorie=<?= rawurlencode($categorie) ?>"><?= e($categorie) ?></a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if ($erreurCategorie !== ''): ?>
        <div class="notice notice-error" role="alert">
            <strong>Filtre non reconnu.</strong> <?= e($erreurCategorie) ?>
            <a href="catalogue.php">Afficher tous les livres</a>
        </div>
    <?php elseif ($livresAffiches === []): ?>
        <div class="empty-state"><span class="empty-icon">⌕</span><h3>Aucun livre trouvé</h3><p>Cette catégorie ne contient aucun livre pour le moment.</p></div>
    <?php else: ?>
        <div class="book-grid">
            <?php foreach ($livresAffiches as $livre): ?>
                <?= afficherLivre($livre) ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
