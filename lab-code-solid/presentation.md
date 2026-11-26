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
    line-height: 1.45;
  }
  h1 { color: #0F172A; font-size: 1.7em; font-weight: 750; border-bottom: 4px solid #14B8A6; padding-bottom: 0.2em; }
  h2 { color: #1E293B; font-size: 1.15em; font-weight: 650; }
  strong { color: #0F766E; }
  li { margin: 0.35em 0; }
  section.title { background: #F5F7FA; color: #1F2937; text-align: center; justify-content: center; padding: 48px 72px; }
  section.title h1 { color: #173B5E; font-size: 2.6em; border: 0; margin-bottom: 0.25em; }
  section.title h2 { color: #475569; font-size: 1.45em; margin-bottom: 1.2em; }
  section.title p { font-size: 1.15em; line-height: 1.65; }
  section.title strong { color: #087C79; }
  section.title .logo-ofppt { position: absolute; top: 28px; left: 36px; width: 110px; height: 110px; object-fit: contain; }
  section.title .logo-solicode { position: absolute; top: 48px; right: 36px; width: 240px; height: 66px; object-fit: contain; background: #fff; padding: 6px; border-radius: 5px; }
  section.problem h1 { color: #B45309; border-color: #F59E0B; }
  section.solution h1 { color: #0F766E; border-color: #14B8A6; }

  pre {
    font-family: Consolas, "Cascadia Code", "Fira Code", monospace;
    font-size: 22px;
    line-height: 1.45;
    background: #0B132B !important;
    color: #F8FAFC !important;
    border: 1.5px solid #1E293B;
    border-radius: 12px;
    padding: 18px 24px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  }
  code {
    font-family: Consolas, "Cascadia Code", "Fira Code", monospace;
    font-size: 0.92em;
  }
  .hljs-string { color: #38BDF8 !important; }
  .hljs-keyword { color: #FB7185 !important; font-weight: 700; }
  .hljs-comment { color: #94A3B8 !important; font-style: italic; }
---

<!-- _class: title -->

<img class="logo-ofppt" src="../assets/OFPPT.jpg" alt="OFPPT Logo">
<img class="logo-solicode" src="../assets/Solicode.png" alt="SoliCode Logo">

# lab-code-solid

## The Five SOLID Principles in PHP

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

- **Environment:** PHP 8.3+ command line interface (CLI).
- **Structure:** All executable examples are organized inside the `pratique/` directory.
- **Role of SOLID:** Core object-oriented design principles to build modular, maintainable software.
- **Objective:** Understand each principle clearly and know how to verify it in code.

---

<!-- _class: light -->

## Definitions

- **SRP (Single Responsibility):** A class handles only one specific job.
- **OCP (Open / Closed):** Open for extension, closed for direct modification.
- **LSP (Liskov Substitution):** A subclass can seamlessly replace its parent class.
- **ISP (Interface Segregation):** Multiple small, specialized interfaces are better than one fat interface.
- **DIP (Dependency Inversion):** Depend on abstractions (interfaces) rather than concrete classes.

---

<!-- _class: problem -->

## Problem

- The brief outlines a **learning objective** assigned by the instructor.
- Goal: Discover and apply the 5 SOLID principles in practice.
- **Concrete problem experienced in the project: To be completed by the student.**

---

<!-- _class: solution -->

## Solution & Approach

- **Proposed solution: To be completed by the student.**
- **Chosen Approach:**
  - Explain each principle on a dedicated, focused slide.
  - Separate executable scripts into subfolders under `lab-code-solid/pratique/`.
  - Test and verify each script directly via the console.

---

## Quick Start · Hands-on Folder

All practical code examples are stored and executed from the `pratique/` directory:

```powershell
# 1. Navigate to the practice directory
Set-Location .\lab-code-solid\pratique

# 2. Run the startup script
php .\demarrage\hello.php
```

- Each principle has its own autonomous subfolder ready for testing.

---

## S · Single Responsibility (SRP)

- **Core Rule:** A class must have only one job and only one reason to change.
- **Practical Rule:** Never mix business calculations, database queries, and UI rendering in the same class.
- **Concrete Example:** An `Invoice` class handles calculation, while an `InvoiceRepository` handles database persistence.
- **Runnable Script:** Available in `pratique/01-srp/`.

---

## O · Open / Closed (OCP)

- **Core Rule:** A class should be open for extension, but closed for modification.
- **Practical Rule:** Add new features by creating new classes, rather than altering working, tested code.
- **Concrete Example:** To add a seasonal discount, create a new discount class without touching the core payment class.
- **Runnable Script:** Available in `pratique/02-ocp/`.

---

## L · Liskov Substitution (LSP)

- **Core Rule:** Child classes must be able to replace parent classes without breaking program behavior.
- **Practical Rule:** A subclass must respect the parent contract (arguments, return types, and exceptions).
- **Concrete Example:** If a service handles a `Message`, it must accept an `Email` or a `SMS` without unexpected crashes.
- **Runnable Script:** Available in `pratique/03-lsp/`.

---

## I · Interface Segregation (ISP)

- **Core Rule:** Prefer several small, targeted interfaces over one large, bloated interface.
- **Practical Rule:** A class should never be forced to implement methods it does not need.
- **Concrete Example:** Separate `Printable` and `JsonExportable` rather than forcing every class to support both.
- **Runnable Script:** Available in `pratique/04-isp/`.

---

## D · Dependency Inversion (DIP)

- **Core Rule:** High-level modules should not depend on low-level modules; both must depend on abstractions.
- **Practical Rule:** Inject interfaces into service constructors instead of instantiating concrete classes directly.
- **Concrete Example:** An order service depends on `NotifierInterface`, allowing e-mail or SMS alerts to be swapped easily.
- **Runnable Script:** Available in `pratique/05-dip/`.

---

<!-- _class: solution -->

## Demonstration · Commands to Run

To run and verify each principle's script, run from `lab-code-solid\pratique`:

```powershell
php .\01-srp\exemple.php
php .\02-ocp\exemple.php
php .\03-lsp\exemple.php
php .\04-isp\exemple.php
php .\05-dip\exemple.php
```

- Every script is clean, commented, and self-contained in its folder.
