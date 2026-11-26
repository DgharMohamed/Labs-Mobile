# Hands-on Exercises · lab-poo

These scripts are self-contained learning demonstrations inspired by the `Category` model. They are not integrated into Laravel and require neither Composer nor a database.

## Quick Start

From the repository root, using PHP 8.3 or higher:

```powershell
php -v
Set-Location .\lab-poo\pratique
php .\demarrage\exemple.php
```

Expected output:

```text
Hello World - lab-poo
```

## Running the Examples

From the `lab-poo\pratique` directory:

```powershell
php .\classe-abstraite\exemple.php
php .\interface\exemple.php
php .\heritage\exemple.php
php .\polymorphisme\exemple.php
php .\encapsulation\exemple.php
php .\statique\exemple.php
```

## Curriculum

- [Abstract Class](classe-abstraite/tutoriel.md): Provide a base class and enforce a method to be defined by child classes.
- [Interface](interface/tutoriel.md): Enforce a presentation method contract.
- [Inheritance](heritage/tutoriel.md): Specialize a category class.
- [Polymorphism](polymorphisme/tutoriel.md): Display different types of items using the exact same call.
- [Encapsulation](encapsulation/tutoriel.md): Control read and write access to category fields.
- [Static Members](statique/tutoriel.md): Share an instance counter across all objects in memory.
