# Tutorial: Interface

## Objective

Define a presentation contract that any implementing class must satisfy.

## Files and Execution

- Example: [`exemple.php`](exemple.php)
- From `lab-poo\pratique`, run:

```powershell
php .\interface\exemple.php
```

Expected output:

```text
Matériel : Équipements disponibles
```

## Step-by-Step Code Walkthrough

1. `interface Presentable` defines the contract `presenter(): string`. It declares method names and return types without providing an implementation.
2. `CategoriePresentable implements Presentable` confirms that the class will implement the required method.
3. The constructor receives name and description, storing them in private readonly properties.
4. `presenter()` concatenates both values into a formatted string. PHP enforces this method definition at compile time.
5. The script creates an instance and invokes the method.

## Project Context and Limitations

An interface is useful when different classes need to provide uniform behavior, even if their underlying data models differ completely.

## Next Steps

Create an `OfferPresentation` class and have it implement the `Presentable` interface.
