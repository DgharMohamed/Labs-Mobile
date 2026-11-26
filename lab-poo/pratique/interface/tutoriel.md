# Tutoriel : interface

## Objectif

Définir une méthode de présentation que toute classe qui adopte le contrat doit fournir.

## Fichiers et exécution

- Exemple : [`exemple.php`](exemple.php)
- Depuis `lab-poo\pratique`, exécuter :

```powershell
php .\interface\exemple.php
```

Résultat attendu :

```text
Matériel : Équipements disponibles
```

## Lire l'exemple dans l'ordre

1. `interface Presentable` déclare le contrat `presenter(): string`. Elle indique le nom de la méthode et son type de retour, sans écrire son fonctionnement.
2. `CategoriePresentable implements Presentable` annonce que la classe respecte ce contrat.
3. Le constructeur reçoit le nom et la description, puis les garde dans des propriétés privées et en lecture seule.
4. `presenter()` assemble ces deux valeurs et renvoie une chaîne de caractères. PHP exige cette méthode parce que la classe implémente l'interface.
5. Le script crée une catégorie et appelle la méthode par l'objet.

## Lien avec le projet et limites

L'exemple reprend les données de catégorie du projet, mais la classe est autonome et n'est pas le modèle Laravel. Une interface est utile quand plusieurs classes doivent offrir la même opération, même si leurs détails internes diffèrent.

## Pour aller plus loin

Crée une classe de présentation pour une offre simulée et fais-lui implémenter `Presentable`.
