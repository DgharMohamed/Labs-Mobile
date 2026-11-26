# Tutorial: Abstract Class

## Objective

Create a common foundation for catalog elements while requiring each concrete subclass to implement its own summary method.

## Files and Execution

- Example: [`exemple.php`](exemple.php)
- From `lab-poo\pratique`, run:

```powershell
php .\classe-abstraite\exemple.php
```

Expected output:

```text
Catégorie : Matériel — Équipements disponibles
```

## Step-by-Step Code Walkthrough

1. `abstract class ElementCatalogue` defines an abstract class. Objects cannot be instantiated directly from this class.
2. Its constructor stores the name in a `protected readonly` property, accessible to child classes but immutable once set.
3. `abstract public function resume(): string` enforces a method on concrete classes without prescribing its internal logic.
4. `CategorieCatalogue extends ElementCatalogue` inherits this base and appends description logic. Its constructor calls `parent::__construct($nom)`.
5. The implemented `resume()` method fulfills the abstract contract. The script instantiates a category and displays its summary.

## Project Context and Limitations

The theme reflects fields in `App\Models\Category`. However, these are standalone pedagogical exercises, not Eloquent models connected to a database.

## Next Steps

Create a concrete `OffreCatalogue` class that extends `ElementCatalogue` and provides an alternative summary format.
