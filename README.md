<<<<<<< HEAD
# Médiathèque IPNET - TP1 PHP (IT 231)

**Étudiant :** Delson  
**Filière :** GL - Génie Logiciel  
**Niveau :** Licence 2, Semestre 3  
**Année académique :** 2026-2027

## 1. Description

Mini-site de consultation d'un catalogue de livres réalisé en PHP 8 sans framework et sans base de données. Les livres sont conservés dans un tableau associatif déclaré dans `data/livres.php`.

## 2. Prérequis

- PHP 8.0 ou supérieur.
- XAMPP, WAMP, MAMP ou serveur PHP natif.
- Un navigateur web récent.
- Aucune base de données et aucune bibliothèque externe ne sont nécessaires.

## 3. Installation et lancement avec XAMPP

1. Décompresser le dossier du projet.
2. Copier le dossier `mediatheque-mp1` dans `C:\xampp\htdocs\`.
3. Démarrer Apache depuis le panneau de contrôle XAMPP.
4. Ouvrir `http://localhost/mediatheque-mp1/` dans le navigateur.

Aucun import SQL n'est requis : les données sont dans `data/livres.php`.

### Lancement avec le serveur PHP intégré

Depuis le dossier `mediatheque-mp1`, exécuter :
=======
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
>>>>>>> 8dfd73ff56e3a2b79ab7a05de9668c0b6dd9496c

```bash
php -S localhost:8000
```

<<<<<<< HEAD
Puis ouvrir `http://localhost:8000`.

## 4. Fonctionnalités

- `index.php` : accueil, message de bienvenue, lien vers le catalogue, nombre de livres disponibles.
- `catalogue.php` : liste des livres, compteur, filtres par catégorie via `?categorie=Roman`, contrôle des catégories inconnues et retour à la liste complète.
- `detail.php?id=3` : fiche complète d'un livre et gestion des identifiants absents, invalides ou inconnus.
- `apropos.php` : présentation de la médiathèque et date du jour calculée par une fonction PHP.
- `includes/fonctions.php` : fonctions imposées par le sujet (`afficherLivre`, `filtrerParCategorie`, `trouverLivreParId`, `compterLivresDisponibles`) et fonction d'échappement `e`.

## 5. Structure
=======
Puis ouvrir :

```text
http://localhost:8000
```

## Structure du projet
>>>>>>> 8dfd73ff56e3a2b79ab7a05de9668c0b6dd9496c

```text
mediatheque-mp1/
├── index.php
├── catalogue.php
├── detail.php
├── apropos.php
<<<<<<< HEAD
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── fonctions.php
├── data/
│   └── livres.php
=======
├── data/
│   └── livres.php
├── includes/
│   ├── fonctions.php
│   ├── header.php
│   └── footer.php
>>>>>>> 8dfd73ff56e3a2b79ab7a05de9668c0b6dd9496c
├── css/
│   └── style.css
└── README.md
```

<<<<<<< HEAD
## 6. Tests manuels conseillés

- Ouvrir la page d'accueil et vérifier le nombre de livres disponibles.
- Ouvrir le catalogue complet.
- Tester `catalogue.php?categorie=Roman`.
- Tester une catégorie inexistante, par exemple `catalogue.php?categorie=Science`.
- Ouvrir `detail.php?id=3`.
- Tester `detail.php?id=999`, `detail.php?id=abc` et `detail.php`.
- Ouvrir la page À propos et vérifier l'affichage de la date.

## 7. Sécurité et qualité

Les valeurs issues des tableaux et des paramètres GET sont validées avant utilisation et échappées à l'affichage avec `htmlspecialchars()` via la fonction `e()`. Les identifiants de détail sont contrôlés avec `FILTER_VALIDATE_INT`. Les pages réutilisent les fichiers communs via `require`/`require_once`.

## 8. Git (exemple)

Depuis le dossier parent du projet :

```bash
git init
git add .
git commit -m "Initialiser le projet Mediatheque IPNET TP1"
```

Pour publier le dépôt, créer un dépôt distant personnel puis ajouter son URL :

```bash
git remote add origin URL_DU_DEPOT
 git branch -M main
git push -u origin main
```

Remplacer `URL_DU_DEPOT` par l'adresse réelle du dépôt Git.
=======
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
