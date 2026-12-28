<?php
$f="developers.html";
$s=file_get_contents($f);
if(strpos($s,"<h2>Model detail")!==false){echo "ALREADY";exit;}
$anchor="<h2>How ModelTweaking can help</h2>";
if(strpos($s,$anchor)===false){echo "ANCHOR MISSING";exit;}
$add=<<<HTML
<h2>Model detail: context &amp; pricing</h2>
<p>Rates below are per 1M tokens unless noted. Check current Meta docs before quoting a rate.</p>
<ul>
<li><strong>Muse Wonder</strong> — flagship, 256K context. Input $4.00, cached input $0.20, output $20.00. Best for: deep reasoning, large codebases, complex research, multi-step agents.</li>
<li><strong>Muse Spark</strong> — 1M context. Input $1.25, cached $0.15, output $4.25. Best for: long docs, large repos, retrieval, high-volume work with strong quality.</li>
<li><strong>Muse Ember</strong> — 256K context. Input $0.07, cached $0.002, output $0.35. Best for: high-volume classification, extraction, summarization, triage.</li>
<li><strong>Muse Glimmer</strong> — self-hosted, open-weight. Best for: private deployment, custom fine-tuning, offline use.</li>
<li><strong>Muse Spark Open</strong> — open-weight, cloud-hosted option. Best for: teams that want open weights with managed hosting.</li>
</ul>
<p>Use Wonder for hard problems, Spark for long context at scale, Ember for routine high-volume tasks. Route by task, not by habit.</p>
<h2>Media, voice &amp; segmentation pricing</h2>
<ul>
<li><strong>Image generation:</strong> $0.01 per image.</li>
<li><strong>Video generation:</strong> $0.08 per second.</li>
<li><strong>Transcription:</strong> $0.18 per hour.</li>
<li><strong>Realtime voice:</strong> $0.02 per minute.</li>
<li><strong>SAM segmentation:</strong> $2.50 per 1,000 images; $0.20 per 1,000 video frames.</li>
</ul>
<p>Metered media use fits prototypes, demos, support clips, product visuals.</p>
<h2>Muse Code in detail</h2>
<p>Muse Code is the agentic coding tool in the Meta family. It reads a repo, plans multi-step work, edits files, runs tests, debugs failures, refactors code, writes docs.</p>
<ul>
<li><strong>Free:</strong> try Muse Code at no charge.</li>
<li><strong>Starter:</strong> $5 per user per month.</li>
<li><strong>Pro:</strong> $15 per user per month.</li>
<li><strong>Max:</strong> $50 per user per month.</li>
<li><strong>Enterprise:</strong> $200 per user per month, with enterprise controls.</li>
</ul>
<p><strong>Contributor mode</strong> is the default: Muse Code proposes changes, a person reviews them before merge. <strong>Code review</strong> checks pull requests for bugs, security issues, style drift. Use it for onboarding, legacy cleanup, test coverage, docs.</p>
<h2>Routing, evaluation &amp; guardrails in practice</h2>
<ul>
<li><strong>Route:</strong> send simple prompts to Ember, long context to Spark, hard reasoning to Wonder. Track cost per task, per team, per workflow.</li>
<li><strong>Evaluate:</strong> test on real prompts, real data, real failure cases. Score accuracy, latency, cost. Keep a human review loop for high-risk output.</li>
<li><strong>Guard:</strong> least-privilege keys, scoped access, prompt injection checks, output filters, audit logs, human approval for irreversible actions.</li>
</ul>
<h2>Deployment &amp; integration</h2>
<ul>
<li><strong>Three paths:</strong> Direct API, open models, Muse Code. Pick Direct API for products, open models for control, Muse Code for developer speed.</li>
<li><strong>Four homes:</strong> Meta cloud, local self-host, hybrid, VPC or on-prem. Keep sensitive data inside your boundary where required.</li>
<li><strong>SDKs:</strong> OpenAI-compatible, Anthropic-compatible, plus Meta SDKs. MCP connects Muse Code to tools, data, internal systems.</li>
<li><strong>Editor tools:</strong> VS Code, terminal, Claude Code, Codex, Cursor, Windsurf. Same models, same governance, many surfaces.</li>
</ul>
<h2>Replace SaaS with Muse</h2>
<p>One model family can replace many point tools: support triage, sales notes, doc search, report drafting, code review, data cleanup. Start with one painful workflow, measure time saved, cost per task, error rate, then scale to the next workflow. Keep the human in the loop where a mistake costs money, trust, or safety.</p>
<h2>Meta docs &amp; sources</h2>
<ul>
<li><a href="https://dev.meta.ai/docs/models">Model catalog</a></li>
<li><a href="https://dev.meta.ai/docs/sdks">SDKs</a></li>
<li><a href="https://dev.meta.ai/products/meta-model-api">Meta Model API</a></li>
<li><a href="https://dev.meta.ai/docs/muse-code">Muse Code</a></li>
<li><a href="https://enterprise.atmeta.com/muse-models">Muse enterprise models</a></li>
</ul>
<p><em>Rates &amp; plans as listed in the shared ChatGPT summary, Dec 23, 2026. Confirm current rates in Meta docs before quoting.</em></p>
HTML;
$s=str_replace($anchor,$add.$anchor,$s);
file_put_contents($f,$s);
echo "OK ".strlen($s);
?><?php
$f="developers.html";
$s=file_get_contents($f);
if(strpos($s,"Model detail")!==false){echo "ALREADY";exit;}
$anchor="<h2>How ModelTweaking can help</h2>";
if(strpos($s,$anchor)===false){echo "ANCHOR MISSING";exit;}
$add=<<<HTML
<h2>Model detail: context &amp; pricing</h2>
<p>Rates below are per 1M tokens unless noted. Check current Meta docs before quoting a rate.</p>
<ul>
<li><strong>Muse Wonder</strong> — flagship, 256K context. Input $4.00, cached input $0.20, output $20.00. Best for: deep reasoning, large codebases, complex research, multi-step agents.</li>
<li><strong>Muse Spark</strong> — 1M context. Input $1.25, cached $0.15, output $4.25. Best for: long docs, large repos, retrieval, high-volume work with strong quality.</li>
<li><strong>Muse Ember</strong> — 256K context. Input $0.07, cached $0.002, output $0.35. Best for: high-volume classification, extraction, summarization, triage.</li>
<li><strong>Muse Glimmer</strong> — self-hosted, open-weight. Best for: private deployment, custom fine-tuning, offline use.</li>
<li><strong>Muse Spark Open</strong> — open-weight, cloud-hosted option. Best for: teams that want open weights with managed hosting.</li>
</ul>
<p>Use Wonder for hard problems, Spark for long context at scale, Ember for routine high-volume tasks. Route by task, not by habit.</p>
<h2>Media, voice &amp; segmentation pricing</h2>
<ul>
<li><strong>Image generation:</strong> $0.01 per image.</li>
<li><strong>Video generation:</strong> $0.08 per second.</li>
<li><strong>Transcription:</strong> $0.18 per hour.</li>
<li><strong>Realtime voice:</strong> $0.02 per minute.</li>
<li><strong>SAM segmentation:</strong> $2.50 per 1,000 images; $0.20 per 1,000 video frames.</li>
</ul>
<p>Metered media use fits prototypes, demos, support clips, product visuals.</p>
<h2>Muse Code in detail</h2>
<p>Muse Code is the agentic coding tool in the Meta family. It reads a repo, plans multi-step work, edits files, runs tests, debugs failures, refactors code, writes docs.</p>
<ul>
<li><strong>Free:</strong> try Muse Code at no charge.</li>
<li><strong>Starter:</strong> $5 per user per month.</li>
<li><strong>Pro:</strong> $15 per user per month.</li>
<li><strong>Max:</strong> $50 per user per month.</li>
<li><strong>Enterprise:</strong> $200 per user per month, with enterprise controls.</li>
</ul>
<p><strong>Contributor mode</strong> is the default: Muse Code proposes changes, a person reviews them before merge. <strong>Code review</strong> checks pull requests for bugs, security issues, style drift. Use it for onboarding, legacy cleanup, test coverage, docs.</p>
<h2>Routing, evaluation &amp; guardrails in practice</h2>
<ul>
<li><strong>Route:</strong> send simple prompts to Ember, long context to Spark, hard reasoning to Wonder. Track cost per task, per team, per workflow.</li>
<li><strong>Evaluate:</strong> test on real prompts, real data, real failure cases. Score accuracy, latency, cost. Keep a human review loop for high-risk output.</li>
<li><strong>Guard:</strong> least-privilege keys, scoped access, prompt injection checks, output filters, audit logs, human approval for irreversible actions.</li>
</ul>
<h2>Deployment &amp; integration</h2>
<ul>
<li><strong>Three paths:</strong> Direct API, open models, Muse Code. Pick Direct API for products, open models for control, Muse Code for developer speed.</li>
<li><strong>Four homes:</strong> Meta cloud, local self-host, hybrid, VPC or on-prem. Keep sensitive data inside your boundary where required.</li>
<li><strong>SDKs:</strong> OpenAI-compatible, Anthropic-compatible, plus Meta SDKs. MCP connects Muse Code to tools, data, internal systems.</li>
<li><strong>Editor tools:</strong> VS Code, terminal, Claude Code, Codex, Cursor, Windsurf. Same models, same governance, many surfaces.</li>
</ul>
<h2>Replace SaaS with Muse</h2>
<p>One model family can replace many point tools: support triage, sales notes, doc search, report drafting, code review, data cleanup. Start with one painful workflow, measure time saved, cost per task, error rate, then scale to the next workflow. Keep the human in the loop where a mistake costs money, trust, or safety.</p>
<h2>Meta docs &amp; sources</h2>
<ul>
<li><a href="https://dev.meta.ai/docs/models">Model catalog</a></li>
<li><a href="https://dev.meta.ai/docs/sdks">SDKs</a></li>
<li><a href="https://dev.meta.ai/products/meta-model-api">Meta Model API</a></li>
<li><a href="https://dev.meta.ai/docs/muse-code">Muse Code</a></li>
<li><a href="https://enterprise.atmeta.com/muse-models">Muse enterprise models</a></li>
</ul>
<p><em>Rates &amp; plans as listed in the shared ChatGPT summary, Dec 23, 2026. Confirm current rates in Meta docs before quoting.</em></p>
HTML;
$s=str_replace($anchor,$add.$anchor,$s);
file_put_contents($f,$s);
echo "OK ".strlen($s);
?>