# QA Checklist — ModelTweaking Brand Assets & Positioning Push (2026-12-25)

For **Muse** (`chrisluckey@muse.ai`) · Target repo: `Model-Tweaking/modeltweaking-site` (branch: `main`)

## Workflow Reminder (GitHub-First Flow)

1. Builds land in GitHub (`https://github.com/Model-Tweaking/modeltweaking-site`) first.
2. Muse verifies each changed file against this checklist.
3. Muse FTP-publishes **individual changed files** to `modeltweaking.com` — do **not** overwrite live files blindly.

## Individual Changed Files Added / Staged

| Path | Type | Dimensions / Size | Notes |
| --- | --- | --- | --- |
| `assets/modeltweaking-banner.jpg` | JPEG | 2048×512 · 646,520 bytes | Wide `MODELTWEAKING.COM` banner with analog tuning-dial mascot & ethernet cables (source: `im_ef572f6f26ad7100_0a4e5ffa.jpg`) |
| `assets/mascot-cutout.png` | PNG (RGBA) | 1024×1024 · 2,183,702 bytes | Transparent full-body analog tuning-dial mascot cutout (source: `watermarked_img_8247841927148189027.png`) |
| `assets/mascot-avatar.jpg` | JPEG | 1024×1024 · 576,842 bytes | 1:1 dark-slate (`#131722`) social avatar with `#6c4bf4` glow (source: `watermarked_img_3307267504410397913.jpg`) |
| `BRAND-COPY.md` | Markdown | — | Updated Full/About/Beehiiv blurb & Short/X/meta description (5–75 person companies, M365 / Google Workspace + AI agents) |
| `QA-CHECKLIST.md` | Markdown | — | This verification & publish checklist |

## Explicit Exclusion Rule

- **NO Christmas banner.** Do **NOT** include, link, or publish `christmas-2026.css`. Confirm no live HTML template references `christmas-2026.css`.

## Pre-Publish & Live Verification Checks

- [ ] Confirm `assets/modeltweaking-banner.jpg`, `assets/mascot-cutout.png`, and `assets/mascot-avatar.jpg` render cleanly on dark-slate (`#131722`) backgrounds and that `mascot-cutout.png` preserves alpha transparency.
- [ ] Confirm zero references to `christmas-2026.css` or any Christmas banner in staged or live files.
- [ ] Apply `BRAND-COPY.md` blurbs selectively where updated (meta descriptions, About page, Beehiiv footer/profile, X bio) without blindly overwriting unrelated live pages.
- [ ] Verify `/meta-enterprise-desai.mp4` returns HTTP **404** (removed / not lingering on server).
- [ ] Verify live **UTM 301 redirects** for both secondary domains:
  - `musetweaking.com` → `modeltweaking.com` (with UTM parameters preserved)
  - `claudetweaking.com` → `modeltweaking.com` (with UTM parameters preserved)
- [ ] Confirm repo baseline: `Model-Tweaking/modeltweaking-site` currently holds only `README.md` (`ac16420`), and `Model-Tweaking/saas-deprecator` holds only `README.md` (`7166861`). Push/sync the existing site source (`_templates/`, `_tools/sync_templates.py`, `styles.css`, root `*.html`) before running full template syncs.

## Suggested Git Commands (After Unpacking to Repo Root)

```bash
git checkout -b chore/brand-assets-and-copy-20261225
git add assets/modeltweaking-banner.jpg assets/mascot-cutout.png assets/mascot-avatar.jpg BRAND-COPY.md QA-CHECKLIST.md
git commit -m "Add approved brand assets, updated 5-75 company copy, and QA checklist"
git push -u origin chore/brand-assets-and-copy-20261225
```
