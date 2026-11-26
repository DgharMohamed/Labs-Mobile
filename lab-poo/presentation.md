---
marp: true
theme: default
lang: en-US
paginate: true
size: 16:9
style: |
  section {
    box-sizing: border-box;
    padding: 48px 64px;
    font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
    background: #F8FAFC;
    color: #0F172A;
    font-size: 26px;
    line-height: 1.32;
  }
  h1 { color: #0F172A; font-size: 1.7em; font-weight: 750; border-bottom: 4px solid #14B8A6; padding-bottom: 0.2em; }
  h2 { color: #334155; font-size: 1.12em; font-weight: 650; }
  strong { color: #0F766E; }
  li { margin: 0.18em 0; }
  section.title { background: #F5F7FA; color: #1F2937; text-align: center; justify-content: center; padding: 48px 72px; }
  section.title h1 { color: #173B5E; font-size: 2.6em; border: 0; margin-bottom: 0.25em; }
  section.title h2 { color: #475569; font-size: 1.45em; margin-bottom: 1.2em; }
  section.title p { font-size: 1.15em; line-height: 1.65; }
  section.title strong { color: #087C79; }
  section.title .logo-ofppt { position: absolute; top: 28px; left: 36px; width: 110px; height: 110px; object-fit: contain; }
  section.title .logo-solicode { position: absolute; top: 48px; right: 36px; width: 240px; height: 66px; object-fit: contain; background: #fff; padding: 6px; border-radius: 5px; }
  section.problem h1 { color: #B45309; border-color: #F59E0B; }
  section.solution h1 { color: #0F766E; border-color: #14B8A6; }
  pre { font-size: 18px; line-height: 1.25; background: #0F172A; color: #F8FAFC; border-radius: 12px; padding: 18px; }
  code { font-size: 0.82em; }
---

<!-- _class: title -->

<img class="logo-ofppt" src="../assets/OFPPT.jpg" alt="OFPPT Logo">
<img class="logo-solicode" src="../assets/Solicode.png" alt="SoliCode Logo">

# lab-poo

## Advanced OOP in PHP

**Presented by:** Dghar Mohamed  
**Supervisor:** ES-SARRAJ Fouad

---

## Presentation Outline

1. Introduction & Technical Stack
2. Definitions
3. Problem
4. Solution

---

## Introduction & Technical Stack

- **Language:** PHP 8.3 or higher (`composer.json` declares `^8.3`).
- **Reference Model:** `App\Models\Category` from the Laravel project.
- **Exercises:** Standalone PHP scripts without framework or database requirements.
- **Goal:** Master six core OOP tools and recognize where to apply them.

---

<!-- _class: light -->

## Definitions

- **Abstract Class:** Incomplete base class that must be specialized.
- **Interface:** Method contract that implementing classes must satisfy.
- **Inheritance:** A child class reuses and extends a parent class.
- **Polymorphism:** Identical method call, customized output per object.
- **Encapsulation:** Data access controlled through internal class methods.
- **Static Members:** Shared properties or methods accessed at the class level.

---

<!-- _class: problem -->

## Problem

- The brief outlines an **educational goal**: explore OOP concepts not yet covered.
- It does not describe an experienced bug in the live Laravel application.
- **Problem experienced: To be completed by the student.**

---

<!-- _class: solution -->

## Solution & Approach

- **Proposed solution: To be completed by the student.**
- The following examples are self-contained exercises inspired by the `Category` model.
- They illustrate concepts without modifying the production Laravel application.
- Start with a quick Hello World, then compare the six examples.

---

## Quick Start · Hello World

From the repository root, in PowerShell:

```powershell
php -v
Set-Location .\lab-poo\pratique
php .\demarrage\exemple.php
```

```php
<?php
declare(strict_types=1);

echo "Hello World - lab-poo" . PHP_EOL;
```

Expected output: `Hello World - lab-poo`

---

## Abstract Class and Interface

```php
abstract class CatalogElement
{
    abstract public function summary(): string;
}

interface Presentable
{
    public function present(): string;
}
```

- An abstract class shares foundation logic and enforces a method on children.
- An interface defines a strict public contract.

---

## Inheritance

```php
class Category
{
    public function __construct(protected readonly string $name) {}
}

final class CategoryWithOptions extends Category
{
    public function __construct(string $name, private readonly int $offersCount)
    {
        parent::__construct($name);
    }
}
```

- The child class reuses parent attributes and adds specialized logic.

---

## Polymorphism and Encapsulation

```php
interface CatalogElement
{
    public function display(): string;
}
```

- Multiple objects implement `display()` and respond according to their type.
- Classes keep internal fields private, exposing controlled getters and setters.

---

## Static Members

```php
final class CategoryCounter
{
    private static int $createdCount = 0;

    public function __construct() { self::$createdCount++; }

    public static function count(): int { return self::$createdCount; }
}

new CategoryCounter();
echo CategoryCounter::count();
```

- Property is shared across instances; method can be called without an instance.

---

<!-- _class: solution -->

## Demonstration · Commands and Verification

From `lab-poo\pratique`, run:

```powershell
php .\classe-abstraite\exemple.php
php .\interface\exemple.php
php .\heritage\exemple.php
php .\polymorphisme\exemple.php
php .\encapsulation\exemple.php
php .\statique\exemple.php
```

- Verify the output displayed by each script in the console.
