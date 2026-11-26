---
name: marp
description: "Write, structure, or fix Marp Markdown presentations with readable slides and valid frontmatter."
---

# Marp Presentations

Use this skill to create or modify a Marp presentation file (`.md`).

## Structure

- Start with a valid YAML frontmatter containing `marp: true`, a theme, pagination, and `16:9` size.
- Separate each slide with `---`.
- For a lab, follow this order:
  1. Lab title and identification of student and supervisor.
  2. Presentation outline.
  3. Introduction and technical stack.
  4. Key definitions.
  5. Real problem provided by the student.
  6. Solution and demonstrations; add practical slides as needed.
- For a lab outline, use the sections: Introduction & Technical Stack, Definitions, Problem, Solution.
- Do not add conclusion or thank-you slides; end with the solution or practical deliverable.

## Accuracy and Content

- Adapt the content to the lab sources.
- Never invent the student's problem or solution. Ask for this information before writing the corresponding slides; otherwise, leave explicit placeholders to be completed.
- For a technical lab, include a Quick Start and a functional Hello World. Declare the code language for every code block and ensure commands and examples match the actual environment.
- Explain technical terms clearly; do not assume the audience already knows them.

## Readability

- Maintain consistent visual hierarchy, high contrast, and an appropriate amount of text per slide.
- Alternate dark and light slides when the theme allows; use `<!-- _class: light -->` for a light slide.
- Declare the language of code blocks (`bash`, `php`, `html`, etc.) and align Markdown table columns explicitly.
