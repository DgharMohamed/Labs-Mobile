# Tutorial: Static Properties and Methods

## Objective

Observe a property shared across all instances of a class and invoke methods without creating an object.

## Files and Execution

- Example: [`exemple.php`](exemple.php)
- From `lab-poo\pratique`, run:

```powershell
php .\statique\exemple.php
```

Expected output:

```text
Catégories créées dans ce processus : 2
```

## Step-by-Step Code Walkthrough

1. `private static int $nombreCreees` belongs to the class itself, not to any individual instance.
2. Each constructor call increments this shared variable using `self::$nombreCreees`.
3. `public static function nombreCreees()` reads the shared count. The `static` keyword allows calling it via `CompteurCategories::nombreCreees()`.
4. Conversely, `nom()` is an instance method that returns the specific name of a given object.
5. The script creates two instances and reads the counter directly from the class.

## Project Context and Limitations

Static counters are stored in volatile script memory and reset on every execution; in Laravel, databases handle persistent record counts.

## Next Steps

Add a public class constant describing the catalog type, and print it using `CompteurCategories::CATALOG_TYPE`.
