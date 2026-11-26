# PHP Practical Exercises

Each concept has its own subfolder containing a runnable example (`exemple.php`, or `demo.php` for namespaces) and an accompanying tutorial (`tutoriel.md`). Article management serves as the guiding theme. The examples are standalone; the Laravel project in the workspace does not yet define an `Article` model.

The Laravel project declares PHP `^8.3` and maps the namespace `App\\` to the `app/` folder in Composer. The namespace example follows this convention. No framework or database is required to run these exercises.

## Running the Exercises

From this directory, using PHP 8.3 or higher:

```powershell
php .\erreurs-exceptions\exemple.php
php .\namespaces\demo.php
php .\traits\exemple.php
```

## Curriculum

- [Errors and Exceptions](erreurs-exceptions/tutoriel.md): Validate titles and handle `InvalidArgumentException` gracefully.
- [Namespaces](namespaces/tutoriel.md): Separate model and repository using standard `App\\` autoloading.
- [Traits](traits/tutoriel.md): Share timestamp behavior between an article and a comment.

All objects and data are simulated in memory as self-contained learning demonstrations.
