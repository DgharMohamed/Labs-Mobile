---
marp: true
theme: default
paginate: true
size: 16:9
---

<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
  <img src="../assets/OFPPT.jpg" alt="OFPPT Logo" width="64" height="64" style="width:64px; height:64px; object-fit:contain;">
  <img src="../assets/Solicode.png" alt="SoliCode Logo" width="160" height="42" style="width:160px; height:42px; object-fit:contain; background:#fff; padding:4px; border-radius:4px;">
</div>

# Lab: JavaScript Debugging

**Supervisor:** ES-SARRAJ FOUAD

## Objective

Learn how to understand an error, locate its root cause, and verify a fix.

In this lab, we debug five common problems in a blog web page.

---

## Lab Plan

1. Introduction
2. Problems Encountered
3. Solutions Implemented

---

## A Simple Method

For each issue:

1. Read the error message in the **Console** and locate the file and line number.
2. Inspect the variable or network request involved.
3. Fix the cause, then repeat the same action to verify.

For network errors, use the **Network** tab to check HTTP status codes and responses.

---

## 1. `Cannot read properties of null`

The form does not respond: the script attempts to add an event listener to an element that does not exist in the DOM.

**Exercise:** [Open HTML/JS Exercise](./exercices/erreur-1-dom/index.html)

---

## 2. `Unexpected token '<'`

Reading with `response.json()` fails: the API returns HTML (such as a 404 or error page) instead of the expected JSON.

**Exercise:** [Open HTML/JS Exercise](./exercices/erreur-2-reponse-api/index.html)

---

## 3. `posts.forEach is not a function`

Articles are received, but rendering crashes: the value being looped over is an object or string, not an array.

**Exercise:** [Open HTML/JS Exercise](./exercices/erreur-3-format-donnees/index.html)

---

## 4. `Failed to fetch`

The fetch request receives no usable response. Check the local server status, the URL path, and any CORS error messages.

**Exercise:** [Open HTML/JS Exercise](./exercices/erreur-4-reseau/index.html)

---

## 5. `ReferenceError: displayArticles is not defined`

Clicking the reload button triggers an error: the function is not yet loaded when it is called due to script order.

**Exercise:** [Open HTML/JS Exercise](./exercices/erreur-5-ordre-scripts/index.html)

---

## Solutions Implemented

- Read the console message and identify the exact file and line number.
- Inspect the DOM, network request, or payload using browser DevTools.
- Apply the fix, then rerun the user action to verify the result.

---

## Hands-On Practice

Open the five exercise HTML pages and edit their JavaScript or HTML files directly. For each error, reproduce the bug, fix the code, and confirm everything works.

**Remember: Observe → Understand → Fix → Verify**

To test exercises using `fetch()`, start a local PHP web server from the `lab-erreur-js` directory:

```bash
php -S localhost:8000
```
