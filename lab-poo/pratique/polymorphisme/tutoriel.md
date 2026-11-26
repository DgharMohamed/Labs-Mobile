# Tutorial: Polymorphism

## Objective

Call the exact same method across different types of objects and let each object supply its own specialized behavior.

## Files and Execution

- Example: [`exemple.php`](exemple.php)
- From `lab-poo\pratique`, run:

```powershell
php .\polymorphisme\exemple.php
```

Expected output:

```text
Catégorie : Matériel
Offre : Clavier (199 DH)
```

## Step-by-Step Code Walkthrough

1. `ElementCatalogue` declares the shared contract method `afficher(): string`.
2. Both `CategorieItem` and `OffreItem` implement this interface, each formatting output using its own fields.
3. `afficherElements(ElementCatalogue ...$elements)` accepts a variadic list of any objects implementing `ElementCatalogue`.
4. The loop calls `afficher()` without needing to check object types via `instanceof`. PHP resolves and invokes the appropriate class method dynamically.
5. The caller passes both objects; outputs differ according to each object's implementation.

## Project Context and Limitations

This decoupling allows adding new catalog items (e.g., Services, Subcategories) without altering the rendering loop.

## Next Steps

Add a third item class (e.g., `ServiceItem`) implementing `ElementCatalogue` without modifying `afficherElements()`.
