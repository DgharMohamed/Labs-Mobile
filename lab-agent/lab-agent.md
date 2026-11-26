---
marp: true
theme: default
lang: en-US
paginate: true
size: 16:9
---

<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
  <img src="../assets/OFPPT.jpg" alt="OFPPT Logo" width="64" height="64" style="width:64px; height:64px; object-fit:contain;">
  <img src="../assets/Solicode.png" alt="SoliCode Logo" width="160" height="42" style="width:160px; height:42px; object-fit:contain; background:#fff; padding:4px; border-radius:4px;">
</div>

# lab-agent

**Supervisor:** ES-SARRAJ FOUAD

---

<!-- _class: light -->

## Lab Plan

1. Introduction
2. Problems Encountered
3. Solutions Implemented

---

<!-- _class: light -->

## Introduction

A **Skill** is a reusable set of instructions, examples, and resources that guides an AI agent to accomplish a specific task accurately.

In this lab, you will build a custom Skill for a real-world task, then test and verify it in **Antigravity** and **GitHub Copilot for VS Code**.

### Objectives

- Define a specific task and its expected output.
- Create a clean, reusable `SKILL.md` file.
- Test, compare, and refine the Skill across both AI agent tools.

---

<!-- _class: light -->

## Problems Encountered

- Vaguely defined tasks produce inconsistent or incomplete AI outputs.
- Overly verbose instructions make the Skill difficult for the agent to follow.
- Skills placed in non-standard directories are not discovered by the agent.
- A discovered Skill may still hallucinate or omit essential constraints.

---

<!-- _class: light -->

## Solutions Implemented

- Define a precise task, sequential steps, and unambiguous deliverables.
- Keep the `SKILL.md` concise, specialized, and easily testable.
- Store Skills in `.agents/skills/`, the standard directory recognized by modern agents.
- Test with identical prompts, review results, and refine prompt instructions iteratively.

---

## 1. Choose a Task

Pick a concrete task you perform regularly, for example:

- Drafting study summary sheets from lecture notes.
- Summarizing technical documents into a specific markdown format.
- Checking a list of files against compliance criteria.

Define:

1. Required context and inputs.
2. Step-by-step instructions.
3. Strict constraints and rules.
4. Expected format and verification criteria.

---

## 2. Create the Skill

In your repository, create a dedicated folder with a `SKILL.md` file:

```text
.agents/
└── skills/
    └── skill-name/
        └── SKILL.md
```

Use a short, lowercase folder name. Start the file with YAML frontmatter containing the skill name and description.

---

## 3. Write Useful Instructions

Example structure to adapt to your task:

```markdown
---
name: study-guide
description: Creates concise revision sheets from study notes. Use to organize and summarize notes.
---

# Study Guide Creator

## Steps
1. Identify key ideas and vocabulary in the provided notes.
2. Group points by topic without adding unmentioned information.
3. Add a few quick self-test questions at the end.

## Expected Output
- Markdown document with clear headings and bullet lists.
- Final review questions section.
- Explicitly flag missing data instead of guessing.
```

---

## 4. Test in Antigravity

1. Open the project containing `.agents/skills/skill-name/SKILL.md`.
2. Start a chat session and trigger the skill by name.
3. Provide a realistic sample input.
4. Verify that the agent follows all instructions and produces the expected output.

If the Skill is not detected, check the path, folder name, and frontmatter syntax.

---

## 5. Test in GitHub Copilot for VS Code

1. Open the same project in VS Code.
2. Verify that the Skill is recognized under available customizations.
3. Run the exact same task with the exact same input.
4. Compare Copilot's response to Antigravity's response.

VS Code documents `.agents/skills/` as a project-level Skill location.

---

## 6. Evaluate and Improve

For each tool, check:

- Was the Skill automatically discovered or invoked?
- Were all steps and constraints respected?
- Is the output format correct?
- Did the model invent facts or skip instructions?

Fix any ambiguous rules in `SKILL.md`, then retest in **both tools**.

---

## Hands-on Exercise

Create a custom Skill for a real-world task you perform.

### Deliverables

1. A skill folder containing `SKILL.md`.
2. Sample input and expected deliverable.
3. Documented test in Antigravity.
4. Documented test in GitHub Copilot for VS Code.
5. One improvement made after comparing results.

---

## Key Takeaway

An effective Skill is **specialized, clear, reusable, and verifiable**.

Build targeted Skills, test them across both Antigravity and Copilot, and refine them iteratively.

### Documentation

- [Antigravity Skills](https://antigravity.google/docs/skills)
- [Agent Skills in VS Code](https://code.visualstudio.com/docs/agent-customization/agent-skills)
