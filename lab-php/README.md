# lab-php

This lab explains three essential PHP concepts using a simple example (article management) before moving to Laravel.

## 1. Technical Project Need
- **The Problem:**
  - The application crashes abruptly when received data is invalid.
  - Classes risk name conflicts without a clear directory and namespace system.
  - Duplicate code is copied across unrelated classes without inheritance.
- **Why this lab:** Understand native PHP 8.3 features with simple, isolated examples without Laravel framework overhead.
- **Intended Benefit:** A stable application that handles errors cleanly, organized PSR-4 code structure, and easy maintenance without duplication.

## 2. Concepts and Techniques to Learn
- **1. Errors and Exceptions:**
  - Signal an issue when a validation rule is violated (`throw new InvalidArgumentException(...)`).
  - Catch errors to react gracefully without crashing the script (`try ... catch`).
- **2. Namespaces:**
  - Organize classes into folders (e.g., `App\Models`, `App\Repositories`) to avoid name collisions.
  - Import and use classes cleanly using the `use` keyword.
- **3. Traits:**
  - Share methods (e.g., created timestamp helpers) between multiple independent classes without code duplication (`use Timestampable;`).

## 3. Expected Implementation

Prompt to submit to the AI to generate the practical lab examples:

```text
Act as an expert PHP developer.
Inside the "pratique/" folder, create three self-contained, executable examples in PHP 8.3 CLI with an accompanying "tutoriel.md" for each concept:

1. Errors and Exceptions (folder: pratique/erreurs-exceptions/):
   - Create an Article class with basic validation.
   - Throw an InvalidArgumentException if the title is empty or invalid.
   - Catch the exception with try...catch displaying a clean message without crashing.

2. Namespaces (folder: pratique/namespaces/):
   - Structure code under the root namespace "App\".
   - Separate the business model (App\Models\Article) and repository (App\Repositories\ArticleRepository).
   - Implement a simple PSR-4 compliant autoloader and import with "use".

3. Traits (folder: pratique/traits/):
   - Define a shared trait (e.g., HasTimestamps) managing creation and update dates.
   - Apply this trait to two independent classes (Article and Comment).

Constraints:
- Lightweight code, no external frameworks or database.
- Strict typing enabled: declare(strict_types=1);.
- Provide PowerShell commands to test every example in the terminal.
```
