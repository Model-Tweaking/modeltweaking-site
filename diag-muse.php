<?php
header('Content-Type: text/plain; charset=utf-8');
function say($m){echo $m,"\n";}
function fix($s){
  $s=str_replace(', &',' &',$s);
  $s=preg_replace('/\band\b/i','&',$s);
  $s=str_replace('— &','—&',$s);
  return $s;
}
$W=1200;$H=630;
$im=imagecreatetruecolor($W,$H);
$navy=imagecolorallocate($im,23,32,43);
$cream=imagecolorallocate($im,247,243,232);
$paper=imagecolorallocate($im,255,255,255);
$ink=imagecolorallocate($im,28,28,28);
$mut=imagecolorallocate($im,96,96,96);
$orange=imagecolorallocate($im,196,84,32);
$blue=imagecolorallocate($im,43,108,196);
$green=imagecolorallocate($im,38,139,88);
$purple=imagecolorallocate($im,112,72,196);
$red=imagecolorallocate($im,178,44,44);
$line=imagecolorallocate($im,220,214,200);
imagefilledrectangle($im,0,0,$W,$H,$cream);
imagefilledrectangle($im,0,0,$W,190,$navy);
$fb=__DIR__.'/DejaVuSans-Bold.ttf'; $fr=__DIR__.'/DejaVuSans.ttf';
imagettftext($im,54,0,60,86,$cream,$fb,'CLAUDE DISCIPLINE');
imagettftext($im,27,0,60,140,$cream,$fr,'Operating Microsoft Office at Executive Scale');
imagettftext($im,20,0,60,178,$orange,$fb,'WORD  |  EXCEL  |  POWERPOINT  |  OUTLOOK');
$docs=[['W','Word',$blue,60],['X','Excel',$green,330],['P','PowerPoint',$orange,600],['O','Outlook',$purple,870]];
foreach($docs as $d){
  list($L,$name,$col,$x)=$d;
  imagefilledrectangle($im,$x,225,$x+240,560,$paper);
  imagefilledrectangle($im,$x,225,$x+240,245,$col);
  imagettftext($im,64,0,$x+88,420,$col,$fb,$L);
  imagettftext($im,24,0,$x+20,480,$ink,$fb,$name);
  for($i=0;$i<3;$i++){ imagefilledrectangle($im,$x+20,500+$i*18,$x+220,508+$i*18,$line); }
  imagefilledrectangle($im,$x+20,258,$x+220,266,$red);
}
imagefilledrectangle($im,60,585,1140,592,$orange);
imagettftext($im,19,0,60,618,$mut,$fr,'Think first. Format second. Verify every figure.');
imagejpeg($im,'hero-claude-discipline-office.jpg',88);
copy('hero-claude-discipline-office.jpg','share-claude-discipline-office.jpg');
$sz=getimagesize('hero-claude-discipline-office.jpg');
say('HERO '.$sz[0].'x'.$sz[1].' '.filesize('hero-claude-discipline-office.jpg').' bytes');
$body=fix(<<<'HTML'
<p class="lane">From the <strong>ClaudeTweaking</strong> lane — <a href="https://claudetweaking.com">claudetweaking.com</a></p>
<h2>The Premise</h2>
<p>Microsoft Office is the system of record for the enterprise; Claude is the engine of synthesis. Most organizations blur the two—using AI to auto-generate generic decks, padded memos &amp; hollow email summaries. That approach optimizes for speed at the expense of judgment. Claude discipline is the opposite. It treats AI not as an automated clerk, but as an analytical sparring partner used before &amp; alongside Microsoft 365. The goal is higher-conviction decisions, sharper prose &amp; tighter board-level narratives—without surrendering institutional voice or analytical rigor.</p>
<h2>The Operating Model</h2>
<p>Effective leaders separate thinking from formatting. Never draft a strategy in PowerPoint or interrogate a model inside an email thread.</p>
<table>
<thead><tr><th>Tool</th><th>Role</th><th>Where It Wins</th></tr></thead>
<tbody>
<tr><td>Microsoft Office</td><td>System of Record &amp; Delivery</td><td>Final formatting, live financial modeling, legal sign-off, visual hierarchy &amp; formal distribution.</td></tr>
<tr><td>Claude</td><td>Engine of Thought &amp; Critique</td><td>Thesis stress-testing, variance interpretation, narrative architecture, voice calibration &amp; redline reconciliation.</td></tr>
</tbody>
</table>
<h2>Four Disciplines</h2>
<h3>1. Word: Interrogation Before Drafting</h3>
<p>Polished formatting masks weak logic. Use Claude to force structural clarity before opening a blank Word document.</p>
<p><strong>Red-Team the Thesis:</strong> Feed raw notes &amp; background briefs into Claude. Demand the three weakest assumptions, the unstated trade-offs &amp; the five hardest questions a skeptical board will ask.</p>
<p><strong>Protect the Voice:</strong> Co-draft key sections iteratively rather than generating full memos in one shot. Move to Word for layout &amp; stakeholder redlines, then bring conflicting edits back to Claude to synthesize into one unified executive voice.</p>
<h3>2. Excel: From Spreadsheets to Judgment</h3>
<p>Leaders rarely build the model, but they own the numbers. Use Claude to close the gap between raw cells &amp; strategic commentary.</p>
<p><strong>Audit the Assumptions:</strong> Extract model logic &amp; scenario tables into Claude to surface blind spots—optimistic churn, unmodeled seasonality or margin compression under downside cases.</p>
<p><strong>Simulate the Q&amp;A:</strong> Feed quarterly variance exports into Claude to draft crisp management commentary &amp; rehearse the ten toughest questions from investors, analysts or the CFO.</p>
<h3>3. PowerPoint: Narrative Before Slides</h3>
<p>Slide decks fail when design precedes argument. Use Claude to lock the storyline before touching a template.</p>
<p><strong>Headline-Only Architecture:</strong> Feed source memos &amp; data into Claude to build a 10-to-15-slide sequence of action titles. If the titles alone do not carry the full strategic argument, do not open PowerPoint.</p>
<p><strong>Proof-Point Mapping:</strong> Assign one specific chart, table or metric from Excel to each headline. Hand off to PowerPoint strictly for visual execution.</p>
<h3>4. Outlook: Precision in High-Stakes Comms</h3>
<p>A single poorly calibrated email creates weeks of organizational drag. Use Claude as a filter for sensitive correspondence.</p>
<p><strong>Subtext Audits:</strong> Run reorganization notes, missed-target updates &amp; vendor escalations through Claude to flag defensive phrasing, ambiguity or unintended tone.</p>
<p><strong>Decision Forcing:</strong> Paste sprawling, multi-party threads into Claude to isolate the core unresolved conflict, map ownership &amp; draft a three-sentence response that forces a clear decision.</p>
<h2>Institutionalizing the Discipline</h2>
<p>Ad-hoc prompting produces inconsistent results.</p>
<p><strong>Persistent Context Libraries:</strong> Maintain dedicated Claude Projects for recurring deliverables (Board Materials, Annual Operating Plan, Executive Comms). Seed each with three to five gold-standard Word memos, a one-page Voice Charter (active voice, no buzzwords, lead with the conclusion) &amp; current company KPIs.</p>
<p><strong>Strict Enterprise Hygiene:</strong> Run proprietary Office data exclusively inside zero-data-retention enterprise workspaces. Treat Claude as a sharp Chief of Staff who still requires final sign-off—every figure from Excel &amp; every strategic claim requires human verification before distribution.</p>
<p><strong>90-Day Cadence:</strong> Days 1-30 Build core Claude Projects &amp; apply Interrogation Phase to one major Word memo per week. Days 31-60 Standardize headline-only storylines before PowerPoint builds &amp; run monthly Excel variance audits. Days 61-90 Share sanitized Project templates with Chiefs of Staff &amp; direct reports to lift memo clarity &amp; decision velocity across the org.</p>
<p>AI will not reward the executives who produce the most memos, decks &amp; emails. It will reward the leaders who use Claude &amp; Microsoft Office together to think more clearly, challenge their own assumptions more ruthlessly &amp; communicate with unmistakable precision.</p>
<div class="callout"><strong>Bottom line:</strong> Interrogate first, draft second, verify every figure before distribution. That sequence is the discipline.</div>
HTML);
$body=fix(<<<'HTML'
<p class="lane">From the <strong>ClaudeTweaking</strong> lane — <a href="https://claudetweaking.com">claudetweaking.com</a></p>
<h2>The Premise</h2>
<p>Microsoft Office is the system of record for the enterprise; Claude is the engine of synthesis. Most organizations blur the two—using AI to auto-generate generic decks, padded memos &amp; hollow email summaries. That approach optimizes for speed at the expense of judgment. Claude discipline is the opposite. It treats AI not as an automated clerk, but as an analytical sparring partner used before &amp; alongside Microsoft 365. The goal is higher-conviction decisions, sharper prose &amp; tighter board-level narratives—without surrendering institutional voice or analytical rigor.</p>
<h2>The Operating Model</h2>
<p>Effective leaders separate thinking from formatting. Never draft a strategy in PowerPoint or interrogate a model inside an email thread.</p>
<table>
<thead><tr><th>Tool</th><th>Role</th><th>Where It Wins</th></tr></thead>
<tbody>
<tr><td>Microsoft Office</td><td>System of Record &amp; Delivery</td><td>Final formatting, live financial modeling, legal sign-off, visual hierarchy &amp; formal distribution.</td></tr>
<tr><td>Claude</td><td>Engine of Thought &amp; Critique</td><td>Thesis stress-testing, variance interpretation, narrative architecture, voice calibration &amp; redline reconciliation.</td></tr>
</tbody>
</table>
<h2>Four Disciplines</h2>
<h3>1. Word: Interrogation Before Drafting</h3>
<p>Polished formatting masks weak logic. Use Claude to force structural clarity before opening a blank Word document.</p>
<p><strong>Red-Team the Thesis:</strong> Feed raw notes &amp; background briefs into Claude. Demand the three weakest assumptions, the unstated trade-offs &amp; the five hardest questions a skeptical board will ask.</p>
<p><strong>Protect the Voice:</strong> Co-draft key sections iteratively rather than generating full memos in one shot. Move to Word for layout &amp; stakeholder redlines, then bring conflicting edits back to Claude to synthesize into one unified executive voice.</p>
<h3>2. Excel: From Spreadsheets to Judgment</h3>
<p>Leaders rarely build the model, but they own the numbers. Use Claude to close the gap between raw cells &amp; strategic commentary.</p>
<p><strong>Audit the Assumptions:</strong> Extract model logic &amp; scenario tables into Claude to surface blind spots—optimistic churn, unmodeled seasonality or margin compression under downside cases.</p>
<p><strong>Simulate the Q&amp;A:</strong> Feed quarterly variance exports into Claude to draft crisp management commentary &amp; rehearse the ten toughest questions from investors, analysts or the CFO.</p>
<h3>3. PowerPoint: Narrative Before Slides</h3>
<p>Slide decks fail when design precedes argument. Use Claude to lock the storyline before touching a template.</p>
<p><strong>Headline-Only Architecture:</strong> Feed source memos &amp; data into Claude to build a 10-to-15-slide sequence of action titles. If the titles alone do not carry the full strategic argument, do not open PowerPoint.</p>
<p><strong>Proof-Point Mapping:</strong> Assign one specific chart, table or metric from Excel to each headline. Hand off to PowerPoint strictly for visual execution.</p>
<h3>4. Outlook: Precision in High-Stakes Comms</h3>
<p>A single poorly calibrated email creates weeks of organizational drag. Use Claude as a filter for sensitive correspondence.</p>
<p><strong>Subtext Audits:</strong> Run reorganization notes, missed-target updates &amp; vendor escalations through Claude to flag defensive phrasing, ambiguity or unintended tone.</p>
<p><strong>Decision Forcing:</strong> Paste sprawling, multi-party threads into Claude to isolate the core unresolved conflict, map ownership &amp; draft a three-sentence response that forces a clear decision.</p>
<h2>Institutionalizing the Discipline</h2>
<p>Ad-hoc prompting produces inconsistent results.</p>
<p><strong>Persistent Context Libraries:</strong> Maintain dedicated Claude Projects for recurring deliverables (Board Materials, Annual Operating Plan, Executive Comms). Seed each with three to five gold-standard Word memos, a one-page Voice Charter (active voice, no buzzwords, lead with the conclusion) &amp; current company KPIs.</p>
<p><strong>Strict Enterprise Hygiene:</strong> Run proprietary Office data exclusively inside zero-data-retention enterprise workspaces. Treat Claude as a sharp Chief of Staff who still requires final sign-off—every figure from Excel &amp; every strategic claim requires human verification before distribution.</p>
<p><strong>90-Day Cadence:</strong> Days 1-30 Build core Claude Projects &amp; apply Interrogation Phase to one major Word memo per week. Days 31-60 Standardize headline-only storylines before PowerPoint builds &amp; run monthly Excel variance audits. Days 61-90 Share sanitized Project templates with Chiefs of Staff &amp; direct reports to lift memo clarity &amp; decision velocity across the org.</p>
<p>AI will not reward the executives who produce the most memos, decks &amp; emails. It will reward the leaders who use Claude &amp; Microsoft Office together to think more clearly, challenge their own assumptions more ruthlessly &amp; communicate with unmistakable precision.</p>
<div class="callout"><strong>Bottom line:</strong> Interrogate first, draft second, verify every figure before distribution. That sequence is the discipline.</div>
HTML);
$tpl=file_get_contents('remote-agents-cant-write.html');
if($tpl===false){say('ERROR template missing');exit;}
$html=$tpl;
$html=preg_replace('/<title>.*?<\/title>/s','<title>Claude Discipline: Operating Microsoft Office at Executive Scale | ModelTweaking</title>',$html,1);
$html=preg_replace('/<meta name="description"[^>]*>/','<meta name="description" content="Claude as sparring partner before Microsoft 365: interrogate Word memos, Excel models, PowerPoint storylines &amp; Outlook drafts — with judgment intact.">',$html,1);
$html=preg_replace('/<meta property="og:title"[^>]*>/','<meta property="og:title" content="Claude Discipline: Operating Microsoft Office at Executive Scale">',$html,1);
$html=preg_replace('/<meta property="og:description"[^>]*>/','<meta property="og:description" content="Claude as sparring partner before Microsoft 365: interrogate Word memos, Excel models, PowerPoint storylines &amp; Outlook drafts — with judgment intact.">',$html,1);
$html=preg_replace('/<meta property="og:image"[^>]*>/','<meta property="og:image" content="https://modeltweaking.com/hero-claude-discipline-office.jpg">',$html,1);
$html=preg_replace('/<meta property="og:url"[^>]*>/','<meta property="og:url" content="https://modeltweaking.com/claude-discipline-office.html">',$html,1);
$html=preg_replace('/<meta name="twitter:title"[^>]*>/','<meta name="twitter:title" content="Claude Discipline: Operating Microsoft Office at Executive Scale">',$html,1);
$html=preg_replace('/<meta name="twitter:description"[^>]*>/','<meta name="twitter:description" content="Claude as sparring partner before Microsoft 365: interrogate Word memos, Excel models, PowerPoint storylines &amp; Outlook drafts — with judgment intact.">',$html,1);
$html=preg_replace('/<meta name="twitter:image"[^>]*>/','<meta name="twitter:image" content="https://modeltweaking.com/hero-claude-discipline-office.jpg">',$html,1);
$html=preg_replace('/<link rel="canonical"[^>]*>/','<link rel="canonical" href="https://modeltweaking.com/claude-discipline-office.html">',$html,1);
$html=preg_replace('/<p class="eyebrow">.*?<\/p>/s','<p class="eyebrow">ClaudeTweaking · December 23, 2026</p>',$html,1);
$html=preg_replace('/<h1>.*?<\/h1>/s','<h1>Claude Discipline: Operating Microsoft Office at Executive Scale</h1>',$html,1);
$html=preg_replace('/<p class="lead">.*?<\/p>/s','<p class="lead">Careful Writing, Rigorous Analysis &amp; Long-Form Thinking for Senior Leaders</p>',$html,1);
$html=str_replace('hero-remote-agents-cant-write.jpg','hero-claude-discipline-office.jpg',$html);
$html=preg_replace('/alt="[^"]*"/','alt="Claude Discipline: four Office documents — Word, Excel, PowerPoint, Outlook — on a desk"',$html,1);
$leadPos=strpos($html,'<p class="lead">');
$leadEnd=strpos($html,'</p>',$leadPos)+4;
$tailPos=strpos($html,'<p>Start with a free one-hour session:');
if($leadPos===false||$tailPos===false){say('ERROR body anchors missing lead='.$leadPos.' tail='.$tailPos);exit;}
$html=substr($html,0,$leadEnd)."\n".$body."\n".substr($html,$tailPos);
$tail='<p>Start with a free one-hour session: <a href="https://modeltweaking.com/#contact">https://modeltweaking.com/#contact</a></p>'."\n".'<p>ModelTweaking is independent, not affiliated with Microsoft or Anthropic.</p>'."\n".'<p>© 2026 ModelTweaking</p></main>';
$tm=strpos($html,'<p>Start with a free one-hour session:');
$te=strpos($html,'</main>',$tm)+7;
$html=substr($html,0,$tm).$tail.substr($html,$te);
$plain=strip_tags($html);
$c1=substr_count($plain,', &'); $c2=substr_count($plain,'— &'); $c3=substr_count($plain,' and '); $c4=substr_count($plain,' And ');
say('STYLE CHECK plain: comma-amp='.$c1.' dash-amp='.$c2.' and='.$c3.' And='.$c4);
if($c1+$c2+$c3+$c4>0){say('STYLE VIOLATION PRESENT - NOT WRITING');exit;}
file_put_contents('claude-discipline-office.html',$html);
say('WROTE claude-discipline-office.html '.filesize('claude-discipline-office.html').' bytes');
$latest='<a href="claude-discipline-office.html" style="display:flex;gap:14px;align-items:center;padding:14px 0;border-bottom:1px solid #e5e7eb;text-decoration:none;color:inherit;"><img src="hero-claude-discipline-office.jpg" alt="" style="width:72px;height:52px;object-fit:cover;border-radius:8px;flex:none;"><span><span style="display:block;font-size:13px;color:#6b7280;">December 23, 2026</span><strong>Claude Discipline: Operating Microsoft Office at Executive Scale</strong></span></a>';
$idx=file_get_contents('index.html');
if(strpos($idx,'claude-discipline-office.html')===false){
  $q=strpos($idx,'<a href="remote-agents-cant-write.html"');
  if($q===false){say('INDEX anchor NOT FOUND');} else {$idx=substr($idx,0,$q).$latest."\n".substr($idx,$q); file_put_contents('index.html',$idx); say('INDEX updated');}
}else{say('INDEX already had entry');}
$art=file_get_contents('articles.html');
if(strpos($art,'claude-discipline-office.html')===false){
  $li='<li><a href="claude-discipline-office.html"><img src="hero-claude-discipline-office.jpg" alt="" loading="lazy" width="220" height="132"><span><strong>Claude Discipline: Operating Microsoft Office at Executive Scale</strong><span class="date">December 23, 2026</span></span></a></li>';
  $p=strpos($art,'<ol class="article-list">');
  if($p!==false){$art=substr($art,0,$p+strlen('<ol class="article-list">'))."\n".$li.substr($art,$p+strlen('<ol class="article-list">')); file_put_contents('articles.html',$art); say('ARTICLES updated');}
  else{say('ARTICLES anchor NOT FOUND');}
}else{say('ARTICLES already had entry');}
$sm=file_get_contents('sitemap.xml');
if(strpos($sm,'claude-discipline-office.html')===false){
  copy('sitemap.xml','sitemap-backup-20261223-before-claude-discipline-office.xml');
  $sm=str_replace('</urlset>',"<url><loc>https://modeltweaking.com/claude-discipline-office.html</loc><lastmod>2026-12-23</lastmod></url>\n</urlset>",$sm);
  file_put_contents('sitemap.xml',$sm); say('SITEMAP updated');
}else{say('SITEMAP already had entry');}
say('DONE');
$tpl=file_get_contents('remote-agents-cant-write.html');
if($tpl===false){say('ERROR template missing');exit;}
$html=$tpl;
$html=preg_replace('/<title>.*?<\/title>/s','<title>Claude Discipline: Operating Microsoft Office at Executive Scale | ModelTweaking</title>',$html,1);
$html=preg_replace('/<meta name="description"[^>]*>/','<meta name="description" content="Claude as sparring partner before Microsoft 365: interrogate Word memos, Excel models, PowerPoint storylines &amp; Outlook drafts — with judgment intact.">',$html,1);
$html=preg_replace('/<meta property="og:title"[^>]*>/','<meta property="og:title" content="Claude Discipline: Operating Microsoft Office at Executive Scale">',$html,1);
$html=preg_replace('/<meta property="og:description"[^>]*>/','<meta property="og:description" content="Claude as sparring partner before Microsoft 365: interrogate Word memos, Excel models, PowerPoint storylines &amp; Outlook drafts — with judgment intact.">',$html,1);
$html=preg_replace('/<meta property="og:image"[^>]*>/','<meta property="og:image" content="https://modeltweaking.com/hero-claude-discipline-office.jpg">',$html,1);
$html=preg_replace('/<meta property="og:url"[^>]*>/','<meta property="og:url" content="https://modeltweaking.com/claude-discipline-office.html">',$html,1);
$html=preg_replace('/<meta name="twitter:title"[^>]*>/','<meta name="twitter:title" content="Claude Discipline: Operating Microsoft Office at Executive Scale">',$html,1);
$html=preg_replace('/<meta name="twitter:description"[^>]*>/','<meta name="twitter:description" content="Claude as sparring partner before Microsoft 365: interrogate Word memos, Excel models, PowerPoint storylines &amp; Outlook drafts — with judgment intact.">',$html,1);
$html=preg_replace('/<meta name="twitter:image"[^>]*>/','<meta name="twitter:image" content="https://modeltweaking.com/hero-claude-discipline-office.jpg">',$html,1);
$html=preg_replace('/<link rel="canonical"[^>]*>/','<link rel="canonical" href="https://modeltweaking.com/claude-discipline-office.html">',$html,1);
$html=preg_replace('/<p class="eyebrow">.*?<\/p>/s','<p class="eyebrow">ClaudeTweaking · December 23, 2026</p>',$html,1);
$html=preg_replace('/<h1>.*?<\/h1>/s','<h1>Claude Discipline: Operating Microsoft Office at Executive Scale</h1>',$html,1);
$html=preg_replace('/<p class="lead">.*?<\/p>/s','<p class="lead">Careful Writing, Rigorous Analysis &amp; Long-Form Thinking for Senior Leaders</p>',$html,1);
$html=str_replace('hero-remote-agents-cant-write.jpg','hero-claude-discipline-office.jpg',$html);
$html=preg_replace('/alt="[^"]*"/','alt="Claude Discipline: four Office documents — Word, Excel, PowerPoint, Outlook — on a desk"',$html,1);
$leadPos=strpos($html,'<p class="lead">');
$leadEnd=strpos($html,'</p>',$leadPos)+4;
$tailPos=strpos($html,'<p>Start with a free one-hour session:');
if($leadPos===false||$tailPos===false){say('ERROR body anchors missing lead='.$leadPos.' tail='.$tailPos);exit;}
$html=substr($html,0,$leadEnd)."\n".$body."\n".substr($html,$tailPos);
$tail='<p>Start with a free one-hour session: <a href="https://modeltweaking.com/#contact">https://modeltweaking.com/#contact</a></p>'."\n".'<p>ModelTweaking is independent, not affiliated with Microsoft or Anthropic.</p>'."\n".'<p>© 2026 ModelTweaking</p></main>';
$tm=strpos($html,'<p>Start with a free one-hour session:');
$te=strpos($html,'</main>',$tm)+7;
$html=substr($html,0,$tm).$tail.substr($html,$te);
$plain=strip_tags($html);
$c1=substr_count($plain,', &'); $c2=substr_count($plain,'— &'); $c3=substr_count($plain,' and '); $c4=substr_count($plain,' And ');
say('STYLE CHECK plain: comma-amp='.$c1.' dash-amp='.$c2.' and='.$c3.' And='.$c4);
if($c1+$c2+$c3+$c4>0){say('STYLE VIOLATION PRESENT - NOT WRITING');exit;}
file_put_contents('claude-discipline-office.html',$html);
say('WROTE claude-discipline-office.html '.filesize('claude-discipline-office.html').' bytes');
$latest='<a href="claude-discipline-office.html" style="display:flex;gap:14px;align-items:center;padding:14px 0;border-bottom:1px solid #e5e7eb;text-decoration:none;color:inherit;"><img src="hero-claude-discipline-office.jpg" alt="" style="width:72px;height:52px;object-fit:cover;border-radius:8px;flex:none;"><span><span style="display:block;font-size:13px;color:#6b7280;">December 23, 2026</span><strong>Claude Discipline: Operating Microsoft Office at Executive Scale</strong></span></a>';
$idx=file_get_contents('index.html');
if(strpos($idx,'claude-discipline-office.html')===false){
  $q=strpos($idx,'<a href="remote-agents-cant-write.html"');
  if($q===false){say('INDEX anchor NOT FOUND');} else {$idx=substr($idx,0,$q).$latest."\n".substr($idx,$q); file_put_contents('index.html',$idx); say('INDEX updated');}
}else{say('INDEX already had entry');}
$art=file_get_contents('articles.html');
if(strpos($art,'claude-discipline-office.html')===false){
  $li='<li><a href="claude-discipline-office.html"><img src="hero-claude-discipline-office.jpg" alt="" loading="lazy" width="220" height="132"><span><strong>Claude Discipline: Operating Microsoft Office at Executive Scale</strong><span class="date">December 23, 2026</span></span></a></li>';
  $p=strpos($art,'<ol class="article-list">');
  if($p!==false){$art=substr($art,0,$p+strlen('<ol class="article-list">'))."\n".$li.substr($art,$p+strlen('<ol class="article-list">')); file_put_contents('articles.html',$art); say('ARTICLES updated');}
  else{say('ARTICLES anchor NOT FOUND');}
}else{say('ARTICLES already had entry');}
$sm=file_get_contents('sitemap.xml');
if(strpos($sm,'claude-discipline-office.html')===false){
  copy('sitemap.xml','sitemap-backup-20261223-before-claude-discipline-office.xml');
  $sm=str_replace('</urlset>',"<url><loc>https://modeltweaking.com/claude-discipline-office.html</loc><lastmod>2026-12-23</lastmod></url>\n</urlset>",$sm);
  file_put_contents('sitemap.xml',$sm); say('SITEMAP updated');
}else{say('SITEMAP already had entry');}
say('DONE');
