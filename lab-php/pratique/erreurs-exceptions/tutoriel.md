# Tutorial: Errors and Exceptions

## Objective

Reject an article with an empty title and display an understandable message without crashing the script.

## Step-by-Step Explanation

Open [`exemple.php`](exemple.php) and follow the blocks in order:

1. `declare(strict_types=1)` enables strict typing for function calls in this file. The function requires a string argument (`string $titre`).
2. `publierArticle()` calls `trim()` on the title. For example, a string containing only spaces becomes an empty string.
3. `if ($titre === '')` detects this invalid input. `throw new InvalidArgumentException(...)` interrupts normal execution and passes an exception up to the caller.
4. If the title is not empty, `sprintf()` formats the confirmation message returned by `return`.
5. The `foreach` loop tests two values: a valid title, then a string of spaces. The `try` block calls the function and prints the result upon success.
6. On the second value, the function throws an exception. Execution jumps directly to `catch`, which prints the rejection message. The script then continues normally.

The business function validates the data; the entry point determines how to display the error. This clean separation keeps business rules independent of user interface output.

## Running the Example

From the `pratique` directory:

```powershell
php .\erreurs-exceptions\exemple.php
```

Expected output:

```text
Article publie : Les exceptions en PHP
Publication refusee : Le titre ne peut pas être vide.
```

## Key Takeaways

- An exception signals that an operation cannot complete its normal path.
- The `catch` block should be placed where decisions about how to handle the error can be made.
- These titles are in-memory demonstrations; no real Laravel database operations occur.

## Next Steps

Modify the test titles to include leading and trailing whitespace, and verify that `trim()` cleans them properly.
