# Tutoriel : héritage

## Objectif

Réutiliser les données et le comportement d'une classe de catégorie dans une classe plus spécialisée.

## Fichiers et exécution

- Exemple : [`exemple.php`](exemple.php)
- Depuis `lab-poo\pratique`, exécuter :

```powershell
php .\heritage\exemple.php
```

Résultat attendu :

```text
Matériel : 3 offre(s)
```

## Lire l'exemple dans l'ordre

1. `Categorie` stocke son nom dans une propriété `protected readonly`, afin que la classe elle-même et ses classes filles puissent le lire.
2. La méthode `nom()` expose le nom sans révéler la propriété à l'extérieur.
3. `CategorieAvecOffres extends Categorie` hérite de la propriété et de cette méthode, puis ajoute un nombre d'offres.
4. Son constructeur appelle `parent::__construct($nom)` pour initialiser la partie héritée de l'objet.
5. `resume()` combine le nom hérité et le nombre d'offres. Le script affiche le résumé de l'objet spécialisé.

## Lien avec le projet et limites

Le projet Laravel associe une catégorie à plusieurs offres, ce qui inspire le sujet. Ici, le nombre est une valeur simulée et la relation entre les classes PHP ne reproduit pas la relation Eloquent en base. L'héritage doit représenter une spécialisation de type, pas simplement relier deux objets qui travaillent ensemble.

## Pour aller plus loin

Ajoute une méthode qui indique si la catégorie contient des offres, puis teste-la avec zéro et plusieurs offres.
