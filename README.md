# modeltweaking-site

Source for https://modeltweaking.com — Muse for enterprise, deployed with a human quarterback.

## What this is

A static site built & maintained with AI help & human direction. Pages share one header & footer through the templates in `_templates/`, kept in sync by `_tools/sync_templates.py`. Content covers Muse deployment, agents, connectors & governance for business teams, plus the Claude discipline: careful writing, analysis & long-form work.

## Layout

- Root `*.html` — the public pages
- `_templates/` — canonical header, footer & article template
- `_tools/` — the template sync utility
- `styles.css` — the shared stylesheet

## Workflow

Gemini builds, Muse verifies & publishes. Changes land here first, then go live at modeltweaking.com.
