# Exercices pratiques · lab-poo

Les scripts sont autonomes et utilisent le modèle `Category` comme inspiration pédagogique. Ils ne sont pas intégrés à Laravel et ne nécessitent ni Composer ni base de données.

## Quick Start

Depuis la racine du dépôt, avec PHP 8.3 ou supérieur :

```powershell
php -v
Set-Location .\lab-poo\pratique
php .\demarrage\exemple.php
```

Résultat attendu :

```text
Hello World - lab-poo
```

## Exécuter les exemples

Depuis le dossier `lab-poo\pratique` :

```powershell
php .\classe-abstraite\exemple.php
php .\interface\exemple.php
php .\heritage\exemple.php
php .\polymorphisme\exemple.php
php .\encapsulation\exemple.php
php .\statique\exemple.php
```

## Parcours

- [Classe abstraite](classe-abstraite/tutoriel.md) : fournir une base et une méthode à définir dans la classe fille.
- [Interface](interface/tutoriel.md) : imposer une méthode de présentation.
- [Héritage](heritage/tutoriel.md) : spécialiser une classe de catégorie.
- [Polymorphisme](polymorphisme/tutoriel.md) : afficher différentes sortes d'éléments avec le même appel.
- [Encapsulation](encapsulation/tutoriel.md) : contrôler les changements d'une catégorie.
- [Membres statiques](statique/tutoriel.md) : partager un compteur entre des instances.

Les scripts s'inspirent des champs `nom_categorie` et `description` de `App\Models\Category`. Les exemples de classes de présentation, d'offres et de compteur restent simulés et ne remplacent pas les modèles Eloquent ou la base de données.
