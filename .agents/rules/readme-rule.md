---
trigger: always_on
---

# Lab README File Rule

- **Never create a README from scratch:** The AI must never invent or generate a lab's `README.md` file from nothing. The user always provides their raw content (notes, real problem, objectives, context).
- **Role of the AI:** Read the raw notes provided by the user and restructure them faithfully, without altering their intent or inventing facts.
- **Mandatory 3-Part Structure:**
  1. `## 1. Technical Project Need`: Concrete problem to solve, why this lab is necessary, and what it brings to the technical project.
  2. `## 2. Concepts and Techniques to Learn`: Key concepts explained simply with short, concrete examples in parentheses.
  3. `## 3. Expected Implementation`: Write the exact prompt intended for the AI to generate the hands-on lab examples (format, expected content, common thread, and constraints), instead of listing files already created.
- **Required Writing Style:**
  - **Compact:** Direct and concise bullet points, no long blocks of wordy text.
  - **Easy to understand:** Simple, accessible language that is easy to understand on first reading, without heavy theoretical jargon.
