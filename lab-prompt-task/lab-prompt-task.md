---
marp: true
theme: default
paginate: true
size: 16:9
---

<!-- _class: lead -->

<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
  <img src="../assets/OFPPT.jpg" alt="OFPPT Logo" width="64" height="64" style="width:64px; height:64px; object-fit:contain;">
  <img src="../assets/Solicode.png" alt="SoliCode Logo" width="160" height="42" style="width:160px; height:42px; object-fit:contain; background:#fff; padding:4px; border-radius:4px;">
</div>

# Writing Clear Prompts

**Supervisor:** ES-SARRAJ FOUAD

## Lab Objective

Learn how to formulate clear instructions, verify AI responses, and refine prompts iteratively.

---

## Lab Plan

1. Introduction
2. Problems Encountered
3. Solutions Implemented

---

## A Simple Method: C-G-R-F

A powerful prompt clearly defines:

- **Context**: What is the background and who is the audience?
- **Goal**: What specific task should the AI accomplish?
- **Rules**: What constraints, limits, or instructions must it follow?
- **Format**: How should the output be structured (table, bullets, code)?

Only include details that are directly useful for the task.

---

## Example: Improving a Prompt

### Vague Prompt

> Explain how to secure an API.

This prompt lacks audience level, technology stack, and desired output format.

### Clear Prompt

- **Context:** Beginner in Node.js and Express.
- **Goal:** Give five essential practices to secure a REST API.
- **Rules:** Keep explanations concise; do not invent fictional libraries.
- **Format:** A markdown table listing each practice and a short summary.

---

## Testing and Refining

1. Send the initial prompt.
2. Verify that the response addresses the goal and follows the format.
3. Identify what is missing, incomplete, or ambiguous.
4. Adjust one constraint or rule, then test again.

Always verify critical technical facts: AI outputs can contain hallucinations.

---

## Hands-on Challenge

Improve this vague request using Context, Goal, Rules, and Format:

> Make me a task management program.

Specify the language, features, constraints, and presentation format.

### Checklist

- Is the goal specific and measurable?
- Are the constraints necessary and clear?
- Is the expected output format easy to recognize?

---

## Key Takeaway

**A good prompt clearly defines the task, necessary constraints, and expected format.**

Review the response, verify technical facts, and refine instructions as needed.
