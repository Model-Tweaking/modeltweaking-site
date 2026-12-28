<?php
$slug='remote-agents-cant-write';
$article=<<<'HTML'
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Remote Runs AI Agents That Can't Write | ModelTweaking</title>
<meta name="description" content="Remote gave sensitive-work agents no write tools at all. Read-only first. Human keeps the final click.">
<link rel="canonical" href="https://modeltweaking.com/remote-agents-cant-write.html">
<meta property="og:type" content="article">
<meta property="og:title" content="Remote Runs AI Agents That Can't Write">
<meta property="og:description" content="Remote gave sensitive-work agents no write tools at all. Read-only first. Human keeps the final click.">
<meta property="og:url" content="https://modeltweaking.com/remote-agents-cant-write.html">
<meta property="og:image" content="https://modeltweaking.com/hero-remote-agents-cant-write.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Remote Runs AI Agents That Can't Write">
<meta name="twitter:description" content="Remote gave sensitive-work agents no write tools at all. Read-only first. Human keeps the final click.">
<meta name="twitter:image" content="https://modeltweaking.com/hero-remote-agents-cant-write.jpg">
<link rel="icon" href="favicon.ico">
<style>
:root{--ink:#17202b;--muted:#5b6b7c;--line:#dfe6ee;--accent:#0f6fde;--paper:#fff;--soft:#f4f7fb}
*{box-sizing:border-box}body{margin:0;font-family:Inter,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;color:var(--ink);background:var(--paper);line-height:1.65}
a{color:var(--accent);text-decoration:none}a:hover{text-decoration:underline}
header{border-bottom:1px solid var(--line);background:rgba(255,255,255,.96);position:sticky;top:0;z-index:5}
.nav{max-width:1120px;margin:auto;padding:16px 24px;display:flex;justify-content:space-between;align-items:center;gap:24px}
.brand{font-weight:800;color:var(--ink);font-size:1.05rem;letter-spacing:-.02em}.brand span{color:var(--accent)}
.links{display:flex;gap:20px;font-size:.95rem}.links a{color:var(--muted)}
main{max-width:780px;margin:auto;padding:56px 24px 72px}
.eyebrow{color:var(--accent);font-weight:700;text-transform:uppercase;letter-spacing:.08em;font-size:.8rem;margin:0 0 14px}
h1{font-size:clamp(2.2rem,6vw,4rem);line-height:1.02;letter-spacing:-.045em;margin:0 0 24px}
h2{font-size:1.65rem;line-height:1.2;letter-spacing:-.025em;margin:42px 0 14px}
p{font-size:1.08rem;margin:0 0 20px}.lead{font-size:1.28rem;line-height:1.55;color:#2c3a49}
.hero{width:100%;height:auto;display:block;border-radius:18px;border:1px solid var(--line);margin:8px 0 30px}
.callout{background:var(--soft);border:1px solid var(--line);border-radius:16px;padding:22px;margin:30px 0}.callout p{margin:0}
footer{border-top:1px solid var(--line);color:var(--muted);font-size:.92rem;padding:28px 24px;text-align:center}
@media(max-width:640px){.links{display:none}main{padding-top:36px}}
</style>
</head>
<body>
<header><div class="nav"><a class="brand" href="/">Model<span>Tweaking</span></a><nav class="links"><a href="/#latest">Latest</a><a href="/#reading">Reading list</a><a href="/#contact">Contact</a></nav></div></header>
<main>
<p class="eyebrow">ModelTweaking · December 23, 2026</p>
<h1>Remote Runs AI Agents That Can't Write</h1>
<img class="hero" src="hero-remote-agents-cant-write.jpg" alt="Remote Runs AI Agents That Can't Write" width="1200" height="630">
<p class="lead">Remote moves millions of dollars a day in pay &amp; taxes. Its AI agents still can't write a thing.</p>
<p>For sensitive work, CEO Job van der Voort gave agents no write tools at all. They point people to the right place, suggest next steps &amp; put together drafts. They can't write, send or move money. The tools aren't locked behind approvals. They don't exist.</p>
<p>By his count, Remote still got about 50% more productive with the same headcount, with engineering up roughly 500%.</p>
<h2>No hands, still faster</h2>
<p>That result breaks the usual pitch. Most agent demos sell autonomy: let it click, send, buy, file, pay.</p>
<p>Remote took the opposite route. Read, search, summarize, draft, recommend. A human takes the step that can't be undone.</p>
<p>That is not a weaker agent. That is a safer division of labor. The agent does legwork at machine speed. The human keeps judgment, accountability &amp; the final click.</p>
<h2>Third proof this week</h2>
<p>Citi drew its line for outside agents: shopping help is fine, bank-account login is not. JPMorgan put 25+ agents behind one advisor interface, with advisor approval before anything reaches a client.</p>
<p>Remote completes the pattern from inside a payroll company. Narrow permissions. No write access where a mistake means jail, in van der Voort's words. Productivity up anyway.</p>
<p>That is the setup worth copying. Start read-only. Earn write access one workflow at a time, with approval gates a person can actually review.</p>
<div class="callout"><p>ModelTweaking helps teams build that setup: human directs, AI does legwork, human verifies.</p></div>
<p>Start with a free one-hour session: <a href="https://modeltweaking.com/#contact">https://modeltweaking.com/#contact</a></p>
<p>Sources: The AI Report, December 22, 2026: <a href="https://www.theaireport.ai/newsletter/how-remote-runs-ai-agents-that-cant-write">https://www.theaireport.ai/newsletter/how-remote-runs-ai-agents-that-cant-write</a> · Figures are the CEO's own count, not independently verified.</p>
<p>ModelTweaking is independent, not affiliated with Meta or Remote.</p>
<p>© 2026 ModelTweaking</p>
</main>
<footer>© 2026 ModelTweaking</footer>
</body>
</html>
HTML;
file_put_contents(__DIR__.'/'.$slug.'.html',$article);
$home=file_get_contents(__DIR__.'/index.html');
if(strpos($home,$slug.'.html')===false){
$latest="<a class=\"latest-card\" href=\"remote-agents-cant-write.html\"><img src=\"hero-remote-agents-cant-write.jpg\" alt=\"\"><div><span>December 23, 2026</span><h3>Remote Runs AI Agents That Can't Write</h3><p>Read-only agents. Human keeps the final click.</p></div></a>\n";
$home=str_replace('<div class="latest-list">',"<div class=\"latest-list\">\n".$latest,$home);
$reading="<a class=\"reading-card\" href=\"remote-agents-cant-write.html\"><img src=\"hero-remote-agents-cant-write.jpg\" alt=\"\"><div><h3>Remote Runs AI Agents That Can't Write</h3><p>Read-only agents. Human keeps the final click.</p></div></a>\n";
$home=str_replace('<div class="reading-list">',"<div class=\"reading-list\">\n".$reading,$home);
file_put_contents(__DIR__.'/index.html',$home);
}
$map=file_get_contents(__DIR__.'/sitemap.xml');
if(strpos($map,$slug.'.html')===false){
$entry="  <url><loc>https://modeltweaking.com/remote-agents-cant-write.html</loc><lastmod>2026-12-23</lastmod></url>\n";
$map=str_replace('</urlset>',$entry.'</urlset>',$map);
file_put_contents(__DIR__.'/sitemap.xml',$map);
}
echo 'published remote-agents-cant-write';
