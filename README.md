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

```bash
php -S localhost:8000
```

Puis ouvrir `http://localhost:8000`.

## 4. Fonctionnalités

- `index.php` : accueil, message de bienvenue, lien vers le catalogue, nombre de livres disponibles.
- `catalogue.php` : liste des livres, compteur, filtres par catégorie via `?categorie=Roman`, contrôle des catégories inconnues et retour à la liste complète.
- `detail.php?id=3` : fiche complète d'un livre et gestion des identifiants absents, invalides ou inconnus.
- `apropos.php` : présentation de la médiathèque et date du jour calculée par une fonction PHP.
- `includes/fonctions.php` : fonctions imposées par le sujet (`afficherLivre`, `filtrerParCategorie`, `trouverLivreParId`, `compterLivresDisponibles`) et fonction d'échappement `e`.

## 5. Structure

```text
mediatheque-mp1/
├── index.php
├── catalogue.php
├── detail.php
├── apropos.php
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── fonctions.php
├── data/
│   └── livres.php
├── css/
│   └── style.css
└── README.md
```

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
