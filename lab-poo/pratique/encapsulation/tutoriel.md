# Tutorial: Encapsulation

## Objective

Protect internal category state and only allow modifications through methods that validate incoming values.

## Files and Execution

- Example: [`exemple.php`](exemple.php)
- From `lab-poo\pratique`, run:

```powershell
php .\encapsulation\exemple.php
```

Expected output:

```text
Informatique : Équipements disponibles
```

## Step-by-Step Code Walkthrough

1. `$nom` and `$description` are marked `private`: outside code cannot modify them directly.
2. The constructor initializes the object through `renommer()` and `modifierDescription()`, enforcing validation immediately.
3. `nom()` and `description()` provide controlled getter access.
4. Mutation methods ensure strings are not empty after `trim()`. Invalid inputs throw an `InvalidArgumentException`.
5. The script creates an instance, renames it via the setter method, and outputs the updated fields.

## Project Context and Limitations

While the properties echo the project's category domain, this class does not replace `App\Models\Category` and does not write to the database.

## Next Steps

Wrap an invalid empty rename attempt in a `try ... catch` block to display a user-friendly error without terminating execution.
