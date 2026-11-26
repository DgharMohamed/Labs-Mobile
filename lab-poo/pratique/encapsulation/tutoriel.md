# Tutoriel : encapsulation

## Objectif

Protéger l'état d'une catégorie et n'autoriser les modifications qu'à travers des méthodes qui vérifient les valeurs.

## Fichiers et exécution

- Exemple : [`exemple.php`](exemple.php)
- Depuis `lab-poo\pratique`, exécuter :

```powershell
php .\encapsulation\exemple.php
```

Résultat attendu :

```text
Informatique : Équipements disponibles
```

## Lire l'exemple dans l'ordre

1. `$nom` et `$description` sont `private` : le code extérieur ne peut pas les modifier directement.
2. Le constructeur initialise l'objet en passant par `renommer()` et `modifierDescription()`, plutôt qu'en assignant des valeurs sans contrôle.
3. `nom()` et `description()` donnent un accès en lecture. Elles ne rendent pas les propriétés modifiables.
4. Les méthodes de modification vérifient que le texte n'est pas vide après `trim()`. Une valeur invalide provoque une `InvalidArgumentException`; une valeur correcte est enregistrée.
5. Le script crée une catégorie, la renomme via la méthode, puis lit et affiche les valeurs.

## Lien avec le projet et limites

Les champs correspondent aux données de catégorie du projet, mais la classe ne remplace pas `App\Models\Category` et ne persiste aucune modification. La validation métier réelle doit être adaptée aux règles et aux points d'entrée de l'application.

## Pour aller plus loin

Entoure une tentative de renommage vide par `try ... catch` dans le script et affiche un message explicite sans interrompre le reste de l'exécution.
