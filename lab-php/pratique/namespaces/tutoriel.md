# Tutorial: Namespaces

## Objective

Organize the `Article` model and `ArticleRepository` into distinct namespaces, then import the repository at the entry point.

## Step-by-Step Explanation

This example uses three files: [`app/Models/Article.php`](app/Models/Article.php), [`app/Repositories/ArticleRepository.php`](app/Repositories/ArticleRepository.php), and [`demo.php`](demo.php).

1. In `Article.php`, `namespace App\Models` establishes the fully qualified class name `App\Models\Article`. The constructor stores the title into a public readonly property.
2. In `ArticleRepository.php`, `namespace App\Repositories` places the repository into its own namespace. `use App\Models\Article` imports the model without repeating the full prefix.
3. `trouver(int $id): ?Article` takes an integer ID and specifies that it returns either an `Article` object or `null`. ID `1` returns an article; others return `null`.
4. `demo.php` uses `require __DIR__` to load both classes explicitly. `__DIR__` ensures reliable relative file paths regardless of the current terminal directory.
5. `use App\Repositories\ArticleRepository` imports the repository class. The script creates an instance and calls `trouver(1)`.
6. If the result is `null`, `exit(0)` ends execution. Otherwise, the title is printed.

Namespaces prevent name collisions and clarify responsibilities. Laravel maps `App\` to `app/` via Composer PSR-4 autoloading; this standalone demo uses `require` to remain fully executable without Composer setup.

## Running the Example

From the `pratique` directory:

```powershell
php .\namespaces\demo.php
```

Expected output:

```text
Decouvrir les namespaces
```

## Key Takeaways

- A namespace defines logical organization, rather than physical file inclusion.
- `use` imports a qualified name to simplify code readability.
- In Laravel, Composer handles class loading automatically via PSR-4.

## Next Steps

In `demo.php`, replace ID `1` with ID `2` and observe the "Article introuvable" message.
