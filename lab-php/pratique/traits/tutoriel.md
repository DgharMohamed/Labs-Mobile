# Tutorial: Traits

## Objective

Share timestamping behavior between two independent content classes without duplicating identical properties and methods.

## Step-by-Step Explanation

Open [`exemple.php`](exemple.php) and inspect the code in order:

1. `trait HasTimestamps` declares two `DateTimeImmutable` properties to store creation and update timestamps.
2. `initialiserHorodatages()` accepts an optional date. The `??=` null-coalescing assignment creates the current timestamp if none is provided.
3. `dateCreation()` and `dateMiseAJour()` provide clean read-only accessors for these timestamps.
4. `Article` and `Commentaire` include the trait using `use HasTimestamps`. Each calls `initialiserHorodatages()` in its constructor.
5. The script creates an article and a comment, then reads `dateCreation()` on each. `format('Y-m-d H:i:s')` converts dates to readable text.

A trait is suitable here because both classes need the exact same timestamp behavior without sharing an inheritance relationship.

## Running the Example

From the `pratique` directory:

```powershell
php .\traits\exemple.php
```

Expected output: Two lines displaying the article title and comment with their creation timestamps.

## Key Takeaways

- A trait injects methods and properties into a class at compile time.
- It prevents code duplication for cross-cutting concerns.
- In Laravel, Eloquent models provide built-in timestamps; this lab demonstrates native PHP syntax.

## Next Steps

Add an `updateTimestamp()` method to the trait and call it after simulating a content edit.
