<?php
$titrePage = $titrePage ?? 'Médiathèque IPNET';
$pageActive = $pageActive ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Catalogue de livres de la Médiathèque IPNET.">
    <title><?= e($titrePage) ?> | Médiathèque IPNET</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="index.php" aria-label="Accueil Médiathèque IPNET">
            <span class="brand-mark">M</span>
            <span class="brand-text">IPNET<span> MÉDIATHÈQUE</span></span>
        </a>
        <nav class="main-nav" aria-label="Navigation principale">
            <a class="<?= $pageActive === 'accueil' ? 'active' : '' ?>" href="index.php">Accueil</a>
            <a class="<?= $pageActive === 'catalogue' ? 'active' : '' ?>" href="catalogue.php">Catalogue</a>
            <a class="<?= $pageActive === 'apropos' ? 'active' : '' ?>" href="apropos.php">À propos</a>
        </nav>
    </div>
</header>
<main>
