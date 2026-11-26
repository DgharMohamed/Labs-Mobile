# Tutorial: Inheritance

## Objective

Reuse data and behavior from a base category class within a specialized child class.

## Files and Execution

- Example: [`exemple.php`](exemple.php)
- From `lab-poo\pratique`, run:

```powershell
php .\heritage\exemple.php
```

Expected output:

```text
Matériel : 3 offre(s)
```

## Step-by-Step Code Walkthrough

1. `Categorie` stores its name in a `protected readonly` property, readable by both the class and its subclasses.
2. `nom()` exposes the value without making the underlying property publicly mutable.
3. `CategorieAvecOffres extends Categorie` inherits this property and method, adding an offers count attribute.
4. Its constructor invokes `parent::__construct($nom)` to initialize inherited parent properties.
5. `resume()` combines the inherited category name with the offer count.

## Project Context and Limitations

In Laravel, categories link to multiple offers via Eloquent relationships. Here, the values are in-memory demonstrations to illustrate class inheritance.

## Next Steps

Add a helper method to check whether the category has active offers, and test it with zero and positive counts.
