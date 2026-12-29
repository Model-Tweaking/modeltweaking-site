# modeltweaking-site

Source for https://modeltweaking.com — Muse for enterprise, deployed with a human quarterback.

## What this is

A static site built & maintained with AI help & human direction. Pages share one header & footer through the templates in `_templates/`, kept in sync by `_tools/sync_templates.py`. Content covers Muse deployment, agents, connectors & governance for business teams, plus the Claude discipline: careful writing, analysis & long-form work.

## Layout

- Root `*.html` — the public pages
- `_templates/` — canonical header, footer & article template
- `_tools/` — the template sync utility
- `styles.css` — the shared stylesheet

## Built with the ModelTweaking Methodology

This site is built & maintained with the Three-Lane AI Publishing Pipeline:

- **Lane 1 · Dev — Gem (Gemini)** researches, drafts, designs & stages raw files with previews.
- **Lane 2 · QA — Chris, with free ChatGPT & Grok** red-teams claims, framing & blind spots. Chris holds the final sign-off gate.
- **Lane 3 · Production — Muse** verifies every file line by line, commits to GitHub & ships to Cloudflare Pages.

No single AI researches, writes, critiques & deploys its own work. Each lane checks the one before it. A human holds the gate.

- The methodology: https://modeltweaking.com/how-we-do-it
- The whitepaper: https://modeltweaking.com/three-lane-ai-publishing-pipeline
