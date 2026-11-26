# lab-code-solid — Discover SOLID Principles

Learn and apply the five SOLID principles in PHP (SRP, OCP, LSP, ISP, and DIP) through practical, runnable examples.

## 1. Technical Project Need

- **Established objective:** Discover the five SOLID principles (SRP, OCP, LSP, ISP, and DIP) and understand their role in building robust object-oriented code.
- **Concrete problem encountered in the project:** To be completed by the student. (The brief specifies a learning lab assigned by the instructor, with no specific project difficulty reported at this stage).
- **Proposed solution:** To be completed by the student. (The approach for direct project application remains to be detailed).
- **Intended benefit:** Write clean, flexible, and maintainable code where changes can be made without breaking existing features.

## 2. Concepts and Techniques to Learn

- **S — Single Responsibility (SRP):** A class should have only one job and one reason to change (an `Invoice` class calculates totals, while an `InvoiceRepository` class handles saving to the database).
- **O — Open / Closed (OCP):** A class should be open for extension but closed for direct modification (add a new discount type by creating a new class without modifying existing tested code).
- **L — Liskov Substitution (LSP):** A child class must be able to replace its parent class without breaking the program (a subclass must not disable or contradict parent methods).
- **I — Interface Segregation (ISP):** Prefer multiple small, targeted interfaces over one bloated interface (never force a class to implement methods it does not use).
- **D — Dependency Inversion (DIP):** Depend on abstractions (interfaces) rather than concrete classes (a service depends on `NotificationInterface` rather than directly on `EmailSender`).

## 3. Expected Implementation

Prompt to submit to the AI to generate the practical lab examples:

```text
Act as an expert PHP trainer.
Inside the "lab-code-solid/pratique/" folder, create short, simple, and executable examples in PHP 8.3 CLI to illustrate each of the 5 SOLID principles:

1. Single Responsibility Principle - SRP (pratique/01-srp/):
   - Separate business calculation logic from database persistence or display.

2. Open / Closed Principle - OCP (pratique/02-ocp/):
   - Calculate a discount or fee by adding a new class without modifying the main class.

3. Liskov Substitution Principle - LSP (pratique/03-lsp/):
   - Demonstrate a class hierarchy where child classes faithfully honor parent contracts.

4. Interface Segregation Principle - ISP (pratique/04-isp/):
   - Split a bloated interface into two clean interfaces (e.g., Printable and JsonExportable).

5. Dependency Inversion Principle - DIP (pratique/05-dip/):
   - Inject an interface into a service constructor to swap implementations without touching the service.

Strict constraints:
- Minimalist, educational, and immediately understandable code.
- declare(strict_types=1); in each file.
- No external dependencies or databases required.
- Provide PowerShell commands to run and verify each example.
- Include an executable Hello World script for a quick start.
```
