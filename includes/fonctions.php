<?php
/** Fonctions reutilisables du mini-site Mediatheque IPNET. */

/** Protege une valeur avant son insertion dans le HTML. */
function e(string|int|float|null $valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Retourne le code HTML d'une carte de livre. */
function afficherLivre(array $livre): string
{
    $id = (int) ($livre['id'] ?? 0);
    $titre = e($livre['titre'] ?? 'Titre non renseigné');
    $auteur = e($livre['auteur'] ?? 'Auteur non renseigné');
    $annee = e($livre['annee'] ?? '');
    $categorie = e($livre['categorie'] ?? 'Non classé');
    $prix = number_format((float) ($livre['prix'] ?? 0), 0, ',', ' ');
    $disponible = !empty($livre['disponible']);
    $statut = $disponible ? 'Disponible' : 'Indisponible';
    $classeStatut = $disponible ? 'status-available' : 'status-unavailable';

    return <<<HTML
    <article class="book-card">
        <div class="book-card-top">
            <span class="category-tag">{$categorie}</span>
            <span class="book-year">{$annee}</span>
        </div>
        <h3>{$titre}</h3>
        <p class="book-author">par {$auteur}</p>
        <div class="book-card-bottom">
            <strong class="book-price">{$prix} FCFA</strong>
            <span class="status {$classeStatut}">{$statut}</span>
        </div>
        <a class="text-link" href="detail.php?id={$id}">Voir le détail <span aria-hidden="true">&rarr;</span></a>
    </article>
    HTML;
}

/** Filtre les livres par categorie, sans modifier le tableau d'origine. */
function filtrerParCategorie(array $livres, string $categorie): array
{
    return array_values(array_filter(
        $livres,
        static fn (array $livre): bool => strcasecmp(
            trim((string) ($livre['categorie'] ?? '')),
            trim($categorie)
        ) === 0
    ));
}

/** Recherche un livre par son identifiant ou retourne null. */
function trouverLivreParId(array $livres, int $id): ?array
{
    foreach ($livres as $livre) {
        if ((int) ($livre['id'] ?? 0) === $id) {
            return $livre;
        }
    }

    return null;
}

/** Compte les livres actuellement disponibles. */
function compterLivresDisponibles(array $livres): int
{
    return count(array_filter(
        $livres,
        static fn (array $livre): bool => !empty($livre['disponible'])
    ));
}

/** Retourne la date courante au format francais, fuseau horaire de Lome. */
function dateDuJour(): string
{
    $date = new DateTimeImmutable('now', new DateTimeZone('Africa/Lome'));
    return $date->format('d/m/Y');
}
