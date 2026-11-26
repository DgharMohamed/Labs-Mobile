# Tutoriel : polymorphisme

## Objectif

Appeler une même méthode sur plusieurs types d'objets et laisser chaque objet fournir son propre résultat.

## Fichiers et exécution

- Exemple : [`exemple.php`](exemple.php)
- Depuis `lab-poo\pratique`, exécuter :

```powershell
php .\polymorphisme\exemple.php
```

Résultat attendu :

```text
Catégorie : Matériel
Offre : Clavier (199 DH)
```

## Lire l'exemple dans l'ordre

1. `ElementCatalogue` déclare la méthode commune `afficher(): string`.
2. `CategorieItem` et `OffreItem` implémentent l'interface, mais chacune prépare son texte avec ses propres données.
3. `afficherElements(ElementCatalogue ...$elements)` accepte plusieurs objets, à condition qu'ils respectent le contrat. Les trois points indiquent un paramètre variadique.
4. La boucle appelle `afficher()` sans vérifier si l'objet est une catégorie ou une offre. PHP exécute la méthode de la classe réelle de chaque objet.
5. L'appel final passe les deux types d'objets; leurs sorties diffèrent malgré le même appel.

## Lien avec le projet et limites

Les catégories et offres font écho au domaine du projet Laravel. Ici, leurs objets sont des données de démonstration en mémoire, et non les modèles Eloquent ou des résultats de requêtes.

## Pour aller plus loin

Ajoute un troisième type simulé, par exemple une sous-catégorie, qui implémente `ElementCatalogue` sans modifier `afficherElements()`.
