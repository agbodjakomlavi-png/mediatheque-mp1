# Médiathèque IPNET — TP1 PHP (IT 231)

Mini-site de consultation d'un catalogue de livres réalisé en PHP 8 dans le cadre de l'UE **IT 231 – Développement Web I**. Le projet permet de parcourir les ouvrages, de filtrer le catalogue par catégorie et de consulter la fiche détaillée d'un livre. Les données sont stockées dans un tableau PHP : aucune base de données n'est utilisée.

## Informations pédagogiques

- **Étudiant :** Delson
- **Filière :** GL – Génie Logiciel
- **Niveau :** Licence 2 – Semestre 3
- **Année académique :** 2026–2027
- **UE :** IT 231 – Développement Web I

## Fonctionnalités

- **Page d'accueil (`index.php`)** : message de bienvenue, accès au catalogue et affichage du nombre total de livres et du nombre de livres disponibles.
- **Catalogue (`catalogue.php`)** : affichage des livres sous forme de cartes, nombre de livres affichés et filtrage par catégorie à l'aide d'un paramètre GET.
- **Fiche détaillée (`detail.php`)** : affichage du titre, de l'auteur, de l'année, de la catégorie, du prix et de la disponibilité d'un livre identifié par son ID.
- **Page À propos (`apropos.php`)** : présentation de la médiathèque et affichage de la date du jour selon le fuseau horaire `Africa/Lome`.
- **Données (`data/livres.php`)** : stockage des 10 livres dans un tableau PHP.
- **Fonctions réutilisables (`includes/fonctions.php`)** : génération des cartes de livres, filtrage par catégorie, recherche par ID, comptage des livres disponibles et échappement des valeurs affichées.
- **Éléments communs (`includes/header.php` et `includes/footer.php`)** : en-tête, navigation et pied de page partagés entre les pages.

## Technologies et notions utilisées

- PHP 8 (PHP procédural)
- HTML5
- CSS3
- Tableaux associatifs
- Variables, conditions et boucles
- Fonctions personnalisées et fonctions natives de PHP
- Paramètres URL avec `$_GET`
- Inclusion de fichiers avec `require` et `require_once`
- Validation des identifiants avec `filter_var()` et `FILTER_VALIDATE_INT`
- Protection des sorties HTML avec `htmlspecialchars()`
- Date et fuseau horaire avec `DateTimeImmutable` et `DateTimeZone`

## Prérequis

- PHP 8.0 ou une version ultérieure.
- XAMPP, WAMP, MAMP ou le serveur Web intégré de PHP.
- Un navigateur Web récent.

Aucune base de données, aucun framework et aucune dépendance Composer ne sont nécessaires.

## Installation et exécution avec XAMPP

1. Cloner le dépôt ou télécharger le projet.
2. Placer le dossier du projet dans `C:\xampp\htdocs\`.
3. Démarrer **Apache** depuis le panneau de contrôle XAMPP.
4. Ouvrir l'adresse suivante dans le navigateur :

```text
http://localhost/mediatheque-mp1/
```

Si le dossier du projet porte un autre nom, remplacer `mediatheque-mp1` dans l'adresse par le nom correspondant.

### Exécution avec le serveur PHP intégré

Depuis le dossier contenant `index.php`, exécuter :

```bash
php -S localhost:8000
```

Puis ouvrir :

```text
http://localhost:8000
```

## Structure du projet

```text
mediatheque-mp1/
├── index.php
├── catalogue.php
├── detail.php
├── apropos.php
├── data/
│   └── livres.php
├── includes/
│   ├── fonctions.php
│   ├── header.php
│   └── footer.php
├── css/
│   └── style.css
└── README.md
```

## Scénarios de test

Après avoir lancé le serveur, vérifier les cas suivants :

1. Ouvrir la page d'accueil et vérifier les compteurs du catalogue.
2. Ouvrir `catalogue.php` pour afficher tous les livres.
3. Tester le filtre `catalogue.php?categorie=Roman`.
4. Tester une catégorie inconnue, par exemple `catalogue.php?categorie=Science`.
5. Ouvrir une fiche avec `detail.php?id=3`.
6. Tester un identifiant inexistant avec `detail.php?id=999`.
7. Tester un identifiant invalide avec `detail.php?id=abc` et un identifiant absent avec `detail.php`.
8. Ouvrir la page À propos et vérifier l'affichage de la date.

## Sécurité et bonnes pratiques

- Les paramètres reçus par l'URL sont vérifiés avant leur utilisation.
- Les identifiants de livres sont validés avec `filter_var()` et `FILTER_VALIDATE_INT`.
- Les valeurs insérées dans le HTML sont échappées avec `htmlspecialchars()` via la fonction `e()`.
- Les traitements réutilisables sont regroupés dans `includes/fonctions.php`.
- Les parties communes du site sont centralisées dans `header.php` et `footer.php`.

## Objectif pédagogique

Ce TP met en pratique les bases de PHP : manipulation de tableaux, création de fonctions, conditions, boucles, transmission de paramètres par URL, inclusion de fichiers et génération de contenu HTML dynamique.
