---
name: php-examples
description: Creates, adapts, and validates PHP examples with a step-by-step tutorial for each topic, following the project's PHP version and architecture. Use when asked for PHP exercises, lab examples, runnable snippets, or examples of exceptions, namespaces, traits, or Laravel conventions.
---

# PHP Example Creator

## Role

Create short, understandable, executable PHP examples adapted to the user's real project.

## When to Use This Skill

Use it to create or adapt PHP exercises, language concept examples, Laravel demonstrations, or hands-on lab content. Do not use it to rewrite an entire application without an explicit request.

## Inputs and Context

- Read the provided README or brief and adjacent files in the target location.
- Inspect `composer.json`, applicable instructions, and relevant code to identify the PHP version, framework, autoloading, and actual conventions.
- Check if the example can reuse existing classes or services. Do not invent models, dependencies, versions, or fictitious problems.
- If a detail is missing but a simple assumption allows progress, choose a self-contained example and clearly indicate what is simulated. Ask for clarification only if the choice significantly affects the outcome.

## Procedure

1. Rephrase the expected deliverable and choose the requested target path. Preserve existing files; do not replace them without reviewing their contents.
2. Deduce the PHP version and dependencies from project files. Use only compatible functions, syntax, and commands.
3. Create a subfolder per concept or exercise when multiple examples are requested. In each subfolder, provide an executable PHP file named `exemple.php` and an associated `tutoriel.md`. If an existing structure requires other names, maintain it and document the path clearly.
4. In each tutorial, explain the example itself, not just the abstract theory: walk through key lines or blocks in order of execution, explain the role of PHP elements used, and connect each step to its observable result. Also state the objective, relevant files, the command to run from a specific directory, the expected output, the link to the project architecture, and a limitation or follow-up exercise.
5. Connect each example to a concrete project use case. Clearly distinguish a standalone demonstration from an integrated feature.
6. Keep code small and educational: explicit inputs, descriptive names, type declarations when the project uses them, and observable outputs. Catch exceptions at appropriate boundaries; use namespaces according to real autoloading; use traits only for shared behavior that truly fits.
7. Add or update a parent README listing each concept, its example, and its tutorial, with startup commands when multiple directories are involved.
8. Validate PHP files with `php -l` if PHP is available. Run relevant targeted tests if the project has them.
9. Summarize created files, execution commands, validation status, and potential limitations.

## Rules

- Respond in the requested language while preserving the style of existing files.
- Do not integrate a demonstration into the framework if it can be run more cleanly standalone; if it depends on Laravel, follow its conventions.
- Never expose secrets and never modify `.env`.
- Avoid unnecessary external dependencies for basic language examples.
- Do not present fictitious data as real data, nor a standalone exercise as integrated production code.
- Limit changes to the requested files and necessary execution documentation.
