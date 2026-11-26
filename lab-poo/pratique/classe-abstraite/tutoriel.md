# Tutoriel : classe abstraite

## Objectif

Créer une base commune pour les éléments d'un catalogue, tout en obligeant chaque type concret à produire son propre résumé.

## Fichiers et exécution

- Exemple : [`exemple.php`](exemple.php)
- Depuis `lab-poo\pratique`, exécuter :

```powershell
php .\classe-abstraite\exemple.php
```

Résultat attendu :

```text
Catégorie : Matériel — Équipements disponibles
```

## Lire l'exemple dans l'ordre

1. `abstract class ElementCatalogue` déclare une classe abstraite. On ne peut pas créer directement un objet de cette classe.
2. Son constructeur garde le nom dans une propriété `protected readonly`. `protected` permet à la classe fille de lire la propriété; `readonly` empêche de la remplacer après initialisation.
3. `abstract public function resume(): string` impose une méthode aux classes concrètes. La classe abstraite ne choisit pas elle-même le texte du résumé.
4. `CategorieCatalogue extends ElementCatalogue` hérite de cette base et ajoute sa description. Son constructeur appelle `parent::__construct($nom)` pour initialiser le nom commun.
5. La méthode `resume()` satisfait le contrat abstrait. Le script crée une catégorie, appelle cette méthode et affiche son résultat.

## Lien avec le projet et limites

Le thème reprend les champs de `App\Models\Category`, mais ces classes sont des exercices autonomes : elles ne sont pas des modèles Eloquent et ne lisent pas la base de données. Le modèle Laravel hérite de `Illuminate\Database\Eloquent\Model`, ce qui répond à une autre responsabilité.

## Pour aller plus loin

Ajoute une classe concrète `OffreCatalogue` qui hérite de `ElementCatalogue` et définit un résumé différent.
