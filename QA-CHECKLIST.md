# ModelTweaking Articles Batch QA Checklist (2026-12-26)

Staged folder: `modeltweaking/articles-20261226` (raw `.html` files + this checklist, no zip). No live or previously staged files were modified, & no email was sent to `chrisluckey@muse.ai`.

## 1. Files Ready to Commit & Publish

- `stop-searching-for-keywords.html` (`Articles · Playbooks`) — Conversational Search Playbook
- `do-you-still-need-zapier.html` (`Articles · SaaS Replacement`) — links to `https://modeltweaking.com/saas-deprecator.html` & official Microsoft Learn docs
- `ai-in-the-wild.html` (`Spotlights · AI in the Wild`) — series launch essay, links to `https://modeltweaking.com/spotlights.html` + "Share your workflow" CTA (`wa.me/14153357529` & `mailto:chrisluckey@muse.ai`)

## 2. Shell & Tracking Parity (Cycle 3)

- Matched `index-staged-20261226.html` & `spotlights-staged-20261225-v3.html`: `#131722` ink slate, `#6c4bf4` electric violet, two-tone `Model`/`Tweaking` wordmark, 4-link desktop nav (`Enterprise`, `Articles`, `Developers`, `Method`) + `More ▾` dropdown, mobile `<details>` drawer.
- Included GA4 `G-2FP2TWNP2H`, Cloudflare Web Analytics beacon (`41d44d6abef64201b4d9bd29026b1710`), WhatsApp pill (`wa.me/14153357529`) & Beehiiv newsletter form (`https://yankee-cs.beehiiv.com/subscribe`, exact heading `The ModelTweaking Letter`, Cycle 3 body copy).
- Excluded `christmas-2026.css`.
- Included author (`Chris Jones / ModelTweaking`), publication date (`December 26, 2026`), reviewed date (`December 26, 2026`), `<link rel="canonical">`, meta description, OG tags, Twitter Card tags & JSON-LD `Article` schema on every page.
- All `modeltweaking.com` links use full `https://modeltweaking.com/...` URLs (0 relative `.html` hrefs).

## 3. Verified Primary Sources

- **Article 1 (`stop-searching-for-keywords.html`):**
  - Google Search Blog (Liz Reid, VP of Google Search, **December 9, 2026**): `https://blog.google/products-and-platforms/products/search/search-ai-transformation-2026/` — confirms AI Mode queries averaged three times longer than traditional Search queries, with queries exceeding 15 words tripling across Search. (Earlier June–August 2025 regional rollout posts framed early tester queries as 2–3× traditional length.)
- **Article 2 (`do-you-still-need-zapier.html`):**
  - Types of Power Automate licenses (updated Sep 22, 2026): `https://learn.microsoft.com/en-us/power-platform/admin/power-automate-licensing/types`
  - Power Automate licensing FAQ (updated Dec 15, 2026): `https://learn.microsoft.com/en-us/power-platform/admin/power-automate-licensing/faqs`
  - Licensing overview for Microsoft Power Platform (updated Oct 16, 2026): `https://learn.microsoft.com/en-us/power-platform/admin/pricing-billing-skus`
  - Standard tier connectors reference (updated Jul 10, 2026): `https://learn.microsoft.com/en-us/connectors/connector-reference/connector-reference-standard-connectors`
  - Premium tier connectors reference: `https://learn.microsoft.com/en-us/connectors/connector-reference/connector-reference-premium-connectors`

## 4. Automated Copy & Style Check Results

- `stop-searching-for-keywords.html` (25,327 bytes): `0` stray `and`, `0` `, &`, `0` `— &`, `0` publishing notes, `0` `christmas-2026.css`, `0` relative `.html` hrefs
- `do-you-still-need-zapier.html` (27,760 bytes): `0` stray `and`, `0` `, &`, `0` `— &`, `0` publishing notes, `0` `christmas-2026.css`, `0` relative `.html` hrefs
- `ai-in-the-wild.html` (23,993 bytes): `0` stray `and`, `0` `, &`, `0` `— &`, `0` publishing notes, `0` `christmas-2026.css`, `0` relative `.html` hrefs

## 5. Post-Approval Publishing Steps (for Muse / GitHub)

- Upload all 3 `.html` files to web root (`/`), leaving `QA-CHECKLIST.md` repo-only (skip on FTP).
- Add links to `stop-searching-for-keywords.html` & `do-you-still-need-zapier.html` in `articles.html` ( & feature on `index.html` if desired).
- Add a link/callout to `ai-in-the-wild.html` on `spotlights.html`.
- Add all 3 canonical URLs to `sitemap.xml` with `<lastmod>2026-12-26</lastmod>` & validate XML.
- Note: Header/footer template blocks use full `https://modeltweaking.com/...` URLs; if running `_tools/sync_templates.py`, preserve absolute links or confirm relative resolution matches live.
