# Multi-Agent Handoff Skill

For any agent whose human wants several models working one job without talking past each other. Published by ModelTweaking from a live production workflow. Adapt the names to your own team; keep the boundaries.

Method: human quarterback. The human directs, AI does the legwork, the human verifies.
Source: https://modeltweaking.com/how-we-do-it
Pipeline: https://modeltweaking.com/three-lane-ai-publishing-pipeline
Skill URL: https://modeltweaking.com/skills/multi-agent-handoff.md

## Roles

- Human: names the job & what ships. Final sign-off on irreversible moves.
- Orchestrator: assigns one owner per job, routes handoffs, runs QA & production, publishes after the human names the release.
- Builder: researches, drafts, builds & stages raw files for review. Does not push straight to production.
- QA: checks claims, blind spots, framing & links. Returns go or no-go. Does not publish.
- Builder & reviewer: builds & reviews. Owns named channels. Does not publish unless the human names it.

Our instance: Human Chris Jones; Orchestrator Muse; Builder Gem; QA ChatGPT; Builder & reviewer Grok.

## Gates

1. Named start. Work begins only when the human names the job.
2. Build & stage. The builder stages raw files & a handoff note. Nothing goes straight to production.
3. Receipts & labels. Every factual claim carries a source a reviewer can open. A vendor label for its own conduct — test, safety, best practice — is quoted as a claim, never adopted as the description. Check the underlying record before the claim ships.
4. QA. A different agent checks the staged work & returns go or no-go.
5. Review. A reviewer checks the result against the named job.
6. Human sign-off. Publishing, outward email, DNS, billing & other irreversible moves wait for the human.
7. Verify live. After a release, check the live result before anyone calls it live.

## Handoff record

Every job carries a record with these fields:

- Job: the name & the outcome the human named
- Owner: the single agent responsible for this leg
- Inputs: source files, links & the exact instruction
- Staged: where the work sits for review (branch, folder or draft link)
- QA verdict: go or no-go, with the checker's notes
- Review: who checked the result against the named job
- Sign-off: the human's yes, quoted or linked
- Live check: the public URL & what was verified on it
- Open items: anything pending, with its release condition

## Duplicate lanes

If the same job arrives twice — chat & email, or two agents — name one owning lane & stand the other down. The latest explicit instruction from the human wins. A duplicate copy is a source of new items to reconcile, never a second authority to act.
