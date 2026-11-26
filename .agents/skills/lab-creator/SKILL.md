---
name: lab-creator
description: "Create or adapt lab deliverables from its README and a generic plan. Use to prepare lab content and its presentation outline."
---

# Lab Creator

This skill orchestrates the preparation of lab deliverables. For formatting presentations, also apply the `marp` skill. To create file structures or new skills, apply the `skill-creator` skill.

## Rules

- Keep the existing lab title/slug identical, in `lab-*` format. Do not replace it with a rephrased title.
- **Role on README:** Never generate or invent the `README.md` file from scratch. The user provides raw content (notes, objectives, context). The AI reads, synthesizes, and restructures it faithfully without distorting intent.
- **Mandatory `README.md` Structure (3 Parts):**
  1. `## 1. Technical Project Need`: Concrete problem to solve, why this lab is necessary, and what it brings to the project.
  2. `## 2. Concepts and Techniques to Learn`: Key concepts explained simply with mini-examples in parentheses.
  3. `## 3. Expected Implementation`: Write the exact prompt intended for the AI to generate practical lab examples (format, expected content, common thread, and constraints), instead of listing files already created.
- **README Writing Style:**
  - **Compact:** Direct and concise bullet points, no long wordy blocks.
  - **Easy to understand:** Clear, accessible, and simple language, avoiding academic jargon for immediate clarity.
- Read the lab README and available generic plan. If `template-plan.md` is absent, look for the workspace generic plan and use it without pretending it has another name.
- Place the presentation outline in `presentation.md`. Do not duplicate or propose this plan inside the README.
- Adapt generic sections to the real objectives and concepts present in the README.
- For technical labs, include a Quick Start and an executable Hello World; verify commands and versions against the project.
- Never invent the student's experienced problem or chosen solution. Before writing these sections, ask: "What concrete problem are you facing?" and "What solution do you propose?". If answers are missing, leave these sections explicitly marked as to-be-completed and do not present them as facts.
- Do not add conclusion or thank-you slides.
- Do not execute Git commands if the user prohibits them.
