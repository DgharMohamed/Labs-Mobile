---
marp: true
theme: default
lang: en-US
paginate: true
header: Lab Planning · Designing a Technical Lab
footer: OFPPT · SoliCode
size: 16:9
---

<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
  <img src="../assets/OFPPT.jpg" alt="OFPPT Logo" width="64" height="64" style="width:64px; height:64px; object-fit:contain;">
  <img src="../assets/Solicode.png" alt="SoliCode Logo" width="160" height="42" style="width:160px; height:42px; object-fit:contain; background:#fff; padding:4px; border-radius:4px;">
</div>

# Designing a Technical Lab

### From User Need to Verifiable Result

**Student:** Mohamed Dghar<br>
**Supervisor:** ES-SARRAJ FOUAD

---

## Presentation Outline

1. Technical Stack and Tool Selection
2. Core Definitions
3. Problem and Need
4. Solution and Practical Implementation
5. Results, Validation, and Deliverable

---

## Technical Stack · Select According to the Lab

| Domain | Possible Technologies | Example Role |
|---|---|---|
| Server | Laravel, PHP | Process a form submission |
| Data | MySQL, JSON | Persist data or return API response |
| UI | Blade, Tailwind CSS, Preline UI | Build and style web pages |
| Interactivity | JavaScript, Alpine.js | Handle DOM events or API calls |
| Tooling | VS Code, Git, Marp | Develop, version control, and present |

**These are examples:** Select only the technologies necessary for the task and match project conventions.

---

## Core Definitions

- **Need:** Functional feature requested by a user.
- **Problem:** Specific obstacle preventing that need from being met.
- **Technical Lab:** Focused, scoped exercise to learn by completing a concrete task.
- **Deliverable:** Expected working result (e.g., page, API route, test suite).
- **Validation Criteria:** Observable result proving that the deliverable works.

**A good lab connects a real need to a scoped, verifiable deliverable.**

---

## Problem and Need · Example

### Context: A Blog Application

**Need:** Readers want to react to articles.

**Problem:** It is currently impossible to submit a comment on an article.

**Lab Objectives:**

- Add a comment form to the article detail page.
- Reject empty inputs with a clear user message.
- Save and render the comment associated with the article.

---

## Solution and Practical Steps

1. **Scope:** Define the user, the need, and the problem.
2. **Select:** Choose the minimal necessary technologies.
3. **Build:** Create the form, validate inputs, and persist comments.
4. **Test:** Verify valid inputs, empty fields, and linked articles.
5. **Present:** Demonstrate the deliverable and explain the steps.

**Expected Validation:** The comment displays cleanly under the correct article; empty submissions are rejected.

---

## Results and Demonstration

### What to Demonstrate

- A scoped objective and a functional deliverable.
- Verified validation criteria.
- One challenge encountered and how it was resolved.
- One potential future improvement (outside the current scope).

### Practice Prompt

Select a real need in your project, then specify: **need · problem · steps · technology · deliverable · validation criteria**.
