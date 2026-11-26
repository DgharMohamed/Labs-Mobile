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
    line-height: 1.4;
  }
  h1 { color: #0F172A; font-size: 1.7em; font-weight: 750; border-bottom: 4px solid #14B8A6; padding-bottom: 0.2em; }
  h2 { color: #1E293B; font-size: 1.15em; font-weight: 650; }
  strong { color: #0F766E; }
  li { margin: 0.3em 0; }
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
    font-size: 23px;
    line-height: 1.45;
    background: #0B132B !important;
    color: #F8FAFC !important;
    border: 1.5px solid #1E293B;
    border-radius: 12px;
    padding: 20px 24px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  }
  code {
    font-family: Consolas, "Cascadia Code", "Fira Code", monospace;
    font-size: 0.92em;
  }

  .hljs { color: #F8FAFC !important; background: transparent !important; }
  .hljs-string { color: #38BDF8 !important; }
  .hljs-keyword { color: #FB7185 !important; font-weight: 700; }
  .hljs-meta { color: #C084FC !important; font-weight: 600; }
  .hljs-number { color: #FBBF24 !important; }
  .hljs-built_in { color: #34D399 !important; font-weight: 600; }
  .hljs-literal { color: #60A5FA !important; }
  .hljs-title { color: #FDE047 !important; }
  .hljs-comment { color: #94A3B8 !important; font-style: italic; }
  .hljs-variable { color: #E2E8F0 !important; }
---

<!-- _class: title -->

<img class="logo-ofppt" src="../assets/OFPPT.jpg" alt="OFPPT Logo">
<img class="logo-solicode" src="../assets/Solicode.png" alt="SoliCode Logo">

# lab-debug-php

## PHP Debugging: Finding and Fixing Errors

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

- **PHP 8.3+:** Direct execution via command-line interface (CLI).
- **Built-in Tools:** `display_errors`, `var_dump()`, and stack traces.
- **Xdebug:** Interactive step-by-step debugging in the editor.
- **Goal:** Instantly understand where and why a script fails.

---

<!-- _class: light -->

## Definitions

- **Bug:** An error that crashes a script or produces an incorrect result.
- **display_errors:** Enables visible error messages on screen.
- **var_dump:** Displays the exact type and internal value of a variable.
- **Stack Trace:** Traces the full sequence of function calls up to the error.
- **Xdebug:** Pauses code execution on breakpoints to inspect memory.

---

<!-- _class: problem -->

## Problem

- **Slow Manual Search:** Scanning hundreds of lines of code manually wastes time.
- **Invisible Line Numbers:** Hard to tell which function or file triggered the failure.
- **Blank Screen of Death:** PHP sometimes halts silently without any error message.

---

<!-- _class: solution -->

## Solution

- **1. Make Errors Visible:** Turn on error reporting with `display_errors`.
- **2. Verify Data:** Inspect variable values with `var_dump()`.
- **3. Trace the Call Stack:** Read the exact file and line from the stack trace.
- **4. Step-by-Step:** Set breakpoints in the IDE using Xdebug.

---

## Quick Start · PowerShell Commands

From the repository root:

```powershell
# 1. Navigate to the practice directory
Set-Location .\lab-debug-php\pratique

# 2. Run the Hello World script
php .\demarrage\hello.php
```

---

## Hello World · Startup Script

File `demarrage/hello.php`:

```php
<?php
declare(strict_types=1);

echo "Hello World - lab-debug-php functional!" . PHP_EOL;
```

Expected terminal output:
```text
Hello World - lab-debug-php functional!
```

---

## 1. Showing Hidden Errors

```php
<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

$user = ['name' => 'Alice'];

// Displays clear warning and exact line (line 8)
echo $user['email'];
```

- No more blank screen: PHP clearly identifies missing keys and lines.

---

## 2. Inspecting Variables

```php
<?php
$status = false;

// echo $status;      // echo prints nothing at all!
var_dump($status);    // Output: bool(false)
```

- `var_dump()` reveals the actual value and data type without string casting.

---

## 3. Finding the Exact Line (Trace)

```php
<?php
function calculate(): void {
    debug_print_backtrace(); // Prints the entire call stack
}

function start(): void {
    calculate();
}

start();
```

- Directly prints the exact file and line that initiated the call.

---

## 4. Xdebug · Step-by-Step Debugging

```ini
; php.ini
xdebug.mode = debug
xdebug.start_with_request = yes
```

- **Breakpoint:** Pauses execution at the chosen line in VS Code.
- **Live Memory Inspection:** Watch all local and global variables.
- **Clean Code:** No need to write and clean up temporary `var_dump()` calls.

---

<!-- _class: solution -->

## Demonstration · Commands to Test

From `lab-debug-php\pratique`:

```powershell
php .\01-configuration-erreurs\exemple.php
php .\02-inspection-variables\exemple.php
php .\03-stack-trace\exemple.php
php -dxdebug.mode=debug .\04-xdebug\exemple.php
```

- 4 focused, self-contained examples to master PHP debugging.
