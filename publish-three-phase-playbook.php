<?php
header('Content-Type: text/plain; charset=utf-8');
$slug='muse-three-phase-playbook';
$title='From Inbox to Browser to Company Rollout: Three-Phase Playbook';
$desc='A three-phase Muse playbook: email &amp; calendar first, browser multiscreen next, company rollout last. Built for Meta H1 2027 Enterprise timing.';
$social="From Inbox to Browser to Company Rollout: a three-phase Muse playbook. Phase 1: email & calendar. Phase 2: browser, multiscreen. Phase 3: company rollout. Start free: https://modeltweaking.com/muse-three-phase-playbook.html\n";

// Hero + share JPG, 1200x630
$im=imagecreatetruecolor(1200,630);
$bg=imagecolorallocate($im,15,20,32); $panel=imagecolorallocate($im,23,30,46);
$white=imagecolorallocate($im,245,247,250); $muted=imagecolorallocate($im,154,167,189);
$orange=imagecolorallocate($im,255,122,26); $purple=imagecolorallocate($im,124,92,255); $teal=imagecolorallocate($im,45,212,191);
imagefill($im,0,0,$bg);
imagefilledrectangle($im,0,0,18,630,$orange);
imagefilledrectangle($im,760,70,1130,560,$panel);
$bold=__DIR__.'/DejaVuSans-Bold.ttf'; $reg=__DIR__.'/DejaVuSans.ttf';
imagefttext($im,24,0,70,105,$orange,$bold,'MODELTWEAKING - THREE-PHASE PLAYBOOK');
imagefttext($im,72,0,70,215,$white,$bold,'Inbox');
imagefttext($im,72,0,70,320,$white,$bold,'Browser');
imagefttext($im,58,0,70,425,$white,$bold,'Company Rollout');
imagefttext($im,27,0,70,500,$muted,$reg,'Email & calendar first.');
imagefttext($im,27,0,70,545,$muted,$reg,'Browser next. Rollout last.');
imagefttext($im,22,0,70,595,$purple,$bold,'modeltweaking.com');
$pts=[[830,170,$orange,'1'],[945,315,$purple,'2'],[1040,460,$teal,'3']];
imagesetthickness($im,6);
for($i=0;$i<2;$i++){imageline($im,$pts[$i][0],$pts[$i][1],$pts[$i+1][0],$pts[$i+1][1],$muted);}
foreach($pts as $p){imagefilledellipse($im,$p[0],$p[1],92,92,$p[2]);imagefttext($im,40,0,$p[0]-13,$p[1]+15,$bg,$bold,$p[3]);}
imagejpeg($im,__DIR__.'/hero-'.$slug.'.jpg',90);
imagejpeg($im,__DIR__.'/share-'.$slug.'.jpg',90);
imagedestroy($im);
echo "hero jpg: hero-$slug.jpg ".filesize(__DIR__.'/hero-'.$slug.'.jpg')." bytes\n";
echo "share jpg: share-$slug.jpg ".filesize(__DIR__.'/share-'.$slug.'.jpg')." bytes\n";

$html=<<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>From Inbox to Browser to Company Rollout: Three-Phase Playbook - ModelTweaking</title>
<meta name="description" content="A three-phase Muse playbook: email &amp; calendar first, browser multiscreen next, company rollout last. Built for Meta H1 2027 Enterprise timing.">
<link rel="canonical" href="https://modeltweaking.com/muse-three-phase-playbook.html">
<meta property="og:type" content="article">
<meta property="og:title" content="From Inbox to Browser to Company Rollout: Three-Phase Playbook">
<meta property="og:description" content="Email &amp; calendar first. Browser multiscreen next. Company rollout last.">
<meta property="og:url" content="https://modeltweaking.com/muse-three-phase-playbook.html">
<meta property="og:image" content="https://modeltweaking.com/share-muse-three-phase-playbook.jpg">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:image" content="https://modeltweaking.com/share-muse-three-phase-playbook.jpg">
<style>
body{margin:0;background:#0f1420;color:#e8ecf4;font-family:Arial,Helvetica,sans-serif;line-height:1.65}
header{display:flex;justify-content:space-between;align-items:center;padding:18px 28px;border-bottom:1px solid #232c42;flex-wrap:wrap;gap:12px}
header a{color:#e8ecf4;text-decoration:none;margin-right:18px}
.logo{font-weight:bold;font-size:20px}
.logo span{color:#ff7a1a}
.wrap{max-width:860px;margin:0 auto;padding:36px 22px 60px}
.eyebrow{color:#ff7a1a;font-weight:bold;letter-spacing:2px;font-size:13px}
h1{font-size:42px;line-height:1.15;margin:12px 0}
h2{font-size:28px;margin:34px 0 10px}
.meta{color:#9aa7bd}
.hero{width:100%;border-radius:14px;margin:22px 0 8px}
.caption{color:#9aa7bd;font-size:14px;margin-bottom:24px}
.phase{background:#171e2e;border-left:5px solid #7c5cff;border-radius:10px;padding:20px 24px;margin:22px 0}
.phase h2{margin-top:0}
a{color:#ff7a1a}
.cta{background:#171e2e;border:1px solid #7c5cff;border-radius:12px;padding:24px;margin:34px 0}
footer{border-top:1px solid #232c42;padding:24px 28px;color:#9aa7bd;font-size:14px}
</style>
</head>
<body>
<header>
<a class="logo" href="index.html">Model<span>Tweaking</span></a>
<nav><a href="index.html#small-business">Small Business</a><a href="method.html">Method</a><a href="index.html#articles">Articles</a><a href="reading.html">Reading</a><a href="index.html#contact">Contact</a></nav>
</header>
<main class="wrap">
<p class="eyebrow">MUSE PLAYBOOK - DEC 20, 2026</p>
<h1>From Inbox to Browser to Company Rollout: Three-Phase Playbook</h1>
<p class="meta">Posted Dec 20, 2026 - ModelTweaking</p>
<img class="hero" src="hero-muse-three-phase-playbook.jpg" alt="Inbox, Browser, Company Rollout - three-phase Muse playbook">
<p class="caption">Three phases, one sequence: inbox proof first, browser leverage next, company rollout last.</p>
<p>Most AI rollouts fail in reverse. Leaders announce a company-wide launch, teams get a login plus a lunch session, usage spikes for a week, then old habits quietly win. The fix is sequence. Start where work already lives, prove value in daily routines, then widen scope with evidence in hand.</p>
<p>Timing matters too. Meta signals H1 2027 for Muse Enterprise, so 2026 is the rehearsal window: pilot teams can build habits, guardrails, plus internal champions before enterprise procurement pressure arrives. Three phases keep risk low while momentum compounds.</p>
<div class="phase">
<h2>Phase 1 - Inbox: Email &amp; Calendar</h2>
<p>Begin with email &amp; calendar, the two systems every knowledge worker touches hourly. Muse triages threads, drafts replies in your voice, prepares meeting briefs, chases follow-ups, plus protects focus time on the calendar. Permissions stay narrow, review stays human, wins show up within days.</p>
<p>Measure three things: hours returned per person per week, draft acceptance rate, plus follow-ups closed without reminders. Exit criteria stay simple: saved time is visible, drafts feel trustworthy, volunteers ask for access. That pull beats any mandate.</p>
</div>
<div class="phase">
<h2>Phase 2 - Browser, Multiscreen</h2>
<p>Next, move into the browser, where research, vendor portals, dashboards, forms, plus comparison shopping already happen. Multiscreen work is the unlock: Muse reads across tabs, gathers options side by side, fills routine fields, then pauses for human approval before sends, bookings, or purchases.</p>
<p>Guardrails grow with scope: site allowlists, approval checkpoints, activity logs, plus clear rules for payments &amp; sensitive data. Each workflow gets a named owner plus a fallback path. Speed rises, control stays explicit.</p>
</div>
<div class="phase">
<h2>Phase 3 - Company Rollout</h2>
<p>Only then scale company-wide. Champions from Phases 1 &amp; 2 train peers team by team, playbooks codify proven workflows, metrics roll up by department. IT reviews access, security reviews data flows, leadership reviews outcomes - each review grounded in pilot evidence, not vendor slides.</p>
<p>Rollout order follows pain, not org charts: sales follow-up, operations coordination, finance busywork, executive support. Every team inherits templates, office hours, plus a feedback loop. Adoption becomes a relay, not a cliff.</p>
</div>
<h2>Bottom Line</h2>
<p>Inbox first. Browser next. Company rollout last. Reverse the order, you get shelfware; respect the order, you get compounding proof, trained champions, plus a rollout story finance can audit. H1 2027 will reward teams who rehearsed in 2026.</p>
<div class="cta">
<h2>Start With a Free Hour</h2>
<p>Bring one inbox plus one browser workflow. We map your Phase 1, pick metrics, plus sketch guardrails in a free one-hour session. <a href="index.html#contact">Book the free hour via the contact section</a>.</p>
</div>
<p class="meta">ModelTweaking is an independent resource, not affiliated with Meta. Muse timing references reflect public signals; verify current availability before planning procurement.</p>
</main>
<footer>ModelTweaking - Muse for Business resource. Independent, not affiliated with Meta.</footer>
</body>
</html>
HTML;
file_put_contents(__DIR__.'/'.$slug.'.html',$html);
echo "article: $slug.html ".strlen($html)." bytes\n";

foreach(['linkedin','facebook','x'] as $net){
 file_put_contents(__DIR__.'/'.$net.'-'.$slug.'.txt',$social);
 echo "$net copy: $net-$slug.txt ".strlen($social)." chars\n";
}

// Homepage card, inserted before the previous latest article
$idx=file_get_contents(__DIR__.'/index.html');
if(strpos($idx,$slug.'.html')===false){
 if(!file_exists(__DIR__.'/index-backup-20261220b.html')) copy(__DIR__.'/index.html',__DIR__.'/index-backup-20261220b.html');
 $pos=strpos($idx,'muse-followup-never-slips.html');
 $start=strrpos(substr($idx,0,$pos),'<a');
 $card='<a href="'.$slug.'.html" style="display:flex;gap:14px;align-items:center;text-decoration:none;margin:0 0 16px"><img src="hero-'.$slug.'.jpg" alt="Inbox, Browser, Company Rollout" style="width:120px;height:80px;object-fit:cover;border-radius:8px;flex:none"><span><strong style="color:#fff">From Inbox to Browser to Company Rollout</strong><br><small style="color:#9aa7bd">Posted Dec 20, 2026 - Three phases: email &amp; calendar, browser multiscreen, company rollout.</small></span></a>' . "\n";
 $idx=substr($idx,0,$start).$card.substr($idx,$start);
 file_put_contents(__DIR__.'/index.html',$idx);
 echo "index: card inserted\n";
} else echo "index: card already present\n";

$sm=file_get_contents(__DIR__.'/sitemap.xml');
if(strpos($sm,$slug.'.html')===false){
 $entry="  <url><loc>https://modeltweaking.com/$slug.html</loc><lastmod>2026-12-20</lastmod></url>\n";
 $sm=str_replace('</urlset>',$entry.'</urlset>',$sm);
 file_put_contents(__DIR__.'/sitemap.xml',$sm);
 echo "sitemap: entry added\n";
} else echo "sitemap: entry already present\n";

// Grep verify: standalone 'and' must be zero; '&' carries the load
$text=strip_tags($html)."\n".$social;
$count=preg_match_all('/\\band\\b/i',$text,$m);
echo "grep standalone-and article+social: $count\n";
echo "grep ampersand article+social: ".substr_count($text,'&')."\n";
echo "done\n";
