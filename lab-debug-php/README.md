# lab-debug-php — PHP Debugging

Learn to quickly find and fix PHP bugs using simple built-in tools and Xdebug.

## 1. Technical Project Need

- **Concrete problem encountered:** Searching for bugs manually takes too much time, especially when a script shows a blank screen or fails silently.
- **Why this lab is needed:** Instantly pinpoint the exact file and line number causing the problem.
- **Intended benefit:** Stop wasting time guessing, understand errors clearly, and ensure code is reliable before integrating it into Laravel.

## 2. Concepts and Techniques to Learn

- **Displaying errors (`display_errors`):** Force PHP to show the error message on screen instead of a blank page (`ini_set('display_errors', '1');`).
- **Inspecting variables (`var_dump`):** View the real type and exact content of a variable (`var_dump($user);`).
- **Tracing execution (`Stack Trace`):** View the list of function calls that led up to the failure line (`debug_print_backtrace();`).
- **Step-by-step debugging (`Xdebug`):** Pause execution on a specific line to inspect memory without modifying source code (`xdebug.mode=debug`).

## 3. Expected Implementation

Prompt to submit to the AI to generate the practical lab examples:

```text
Act as a PHP trainer.
Inside the "lab-debug-php/pratique/" folder, create short, simple, and executable examples in PHP 8.3 CLI:

1. Displaying errors (pratique/01-configuration-erreurs/):
   - Show the difference between a silent failure and a clear error message using display_errors and error_reporting(E_ALL).

2. Inspecting variables (pratique/02-inspection-variables/):
   - Compare echo and var_dump() on a boolean false, an array, and a null value.

3. Pinpointing the line (pratique/03-stack-trace/):
   - Two small functions calling each other, using debug_print_backtrace() to trace back to the initial caller line.

4. Debugging with Xdebug (pratique/04-xdebug/):
   - A simple script to run with php -dxdebug.mode=debug to test breakpoints inside the code editor.

Constraints:
- Minimalist code that is easy to read at a glance.
- declare(strict_types=1); on each file.
- Direct PowerShell commands to test every script.
- Include an executable Hello World script for quick startup.
```
