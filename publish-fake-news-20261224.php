<?php
header('Content-Type: text/plain; charset=utf-8');
$idx=file_get_contents('index.html');
$art=file_get_contents('articles.html');
$rem=file_get_contents('remote-agents-cant-write.html');
$sm=file_get_contents('sitemap.xml');
if($idx===false||$art===false||$rem===false||$sm===false){exit("READ FAIL\n");}
function rep1($s,$a,$b){$p=strpos($s,$a); if($p===false) return array($s,0); return array(substr_replace($s,$b,$p,strlen($a)),1);}
function seg($s,$a,$b){$i=strpos($s,$a); if($i===false) return ''; $j=strpos($s,$b,$i); if($j===false) return ''; return substr($s,$i,$j-$i+strlen($b));}
function headfix($s,$title,$desc,$img,$url){$s=preg_replace('/<title>.*?<\/title>/s','<title>'.$title.'<\/title>',$s,1); $s=preg_replace('/<meta name="description"[^>]*>/','<meta name="description" content="'.$desc.'">',$s,1); $s=preg_replace('/<meta property="og:title"[^>]*>/','<meta property="og:title" content="'.$title.'">',$s,1); $s=preg_replace('/<meta property="og:description"[^>]*>/','<meta property="og:description" content="'.$desc.'">',$s,1); $s=preg_replace('/<meta property="og:image"[^>]*>/','<meta property="og:image" content="'.$img.'">',$s,1); $s=preg_replace('/<meta property="og:url"[^>]*>/','<meta property="og:url" content="'.$url.'">',$s,1); $s=preg_replace('/<link rel="canonical"[^>]*>/','<link rel="canonical" href="'.$url.'">',$s,1); return $s;}
$nav='<a href="articles.html">Articles</a>';
$navNew='<a href="articles.html">Articles</a><a href="fake-news.html">Fake News</a>';
list($idx,$n1)=rep1($idx,$nav,$navNew);
if(!$n1) exit("NAV ANCHOR MISSING INDEX\n");
list($art,$n2)=rep1($art,$nav,$navNew);
if(!$n2) exit("NAV ANCHOR MISSING ARTICLES\n");
$card='<article class="card"><a href="fake-news.html"><img src="hero-fake-news-email-assistant.jpg" alt="Fake News: a running list"><span class="kicker">Fake News</span><h3>Fake News: a running list</h3><p>Publication pieces, the big company each favors, the advertiser check, &amp; our take.</p><span class="card-meta">Dec 24, 2026 · ModelTweaking</span></a></article>';
$p=strpos($idx,'<section id="articles"'); if($p===false) exit("ARTICLES SECTION MISSING\n");
$q=strpos($idx,'<div class="cards">',$p); if($q===false) exit("CARDS DIV MISSING\n");
$idx=substr_replace($idx,$card, $q+strlen('<div class="cards">'),0);
$li='<li><a href="fake-news-email-assistant.html"><img src="hero-fake-news-email-assistant.jpg" alt="Make Your Own Email Assistant With Local AI: What the Post Leaves Out"><span><strong>Make Your Own Email Assistant With Local AI: What the Post Leaves Out</strong><span class="date">Dec 24, 2026 · Fake News</span></span></a></li>';
$p=strpos($art,'<ol class="article-list">'); if($p===false) exit("ARTICLE LIST MISSING\n");
$art=substr_replace($art,$li,$p+strlen('<ol class="article-list">'),0);
$art=preg_replace_callback('/(\d+) articles/',function($m){return ((int)$m[1]+1).' articles';},$art,1);
$im=imagecreatetruecolor(1200,630);
$bg=imagecolorallocate($im,15,42,74); $fg=imagecolorallocate($im,255,255,255); $ac=imagecolorallocate($im,245,179,1);
imagefilledrectangle($im,0,0,1200,630,$bg);
imagefilledrectangle($im,0,500,1200,508,$ac);
imagettftext($im,72,0,70,180,$fg,'DejaVuSans-Bold.ttf','FAKE NEWS');
imagettftext($im,36,0,70,280,$fg,'DejaVuSans.ttf','Local AI email assistant');
imagettftext($im,28,0,70,350,$fg,'DejaVuSans.ttf','What the post leaves out');
imagettftext($im,24,0,70,570,$fg,'DejaVuSans.ttf','ModelTweaking');
imagejpeg($im,'hero-fake-news-email-assistant.jpg',90);
copy('hero-fake-news-email-assistant.jpg','share-fake-news-email-assistant.jpg');
imagedestroy($im);
$fnMain=<<<'HTML'
<main><div class="wrap"><h1>Fake News</h1><p class="lede">Fake News is a running list. Each entry names a publication piece, the big company it favors, the advertiser check for that company in that publication, &amp; our take. Future entries will follow the same pattern.</p><p>Publications our audience reads show a clear pattern: coverage downplays the role Muse will have running on the OS. The shift is simple to state: you will not need Word anymore, you will not need Excel anymore. Muse will do the work inside the system. We flag the pattern so readers can weigh the coverage with full context. We are not trying to do anything evil. We are just trying to educate.</p><table class="fake-table"><thead><tr><th>Publication</th><th>Company</th><th>Advertiser note</th><th>Our take</th></tr></thead><tbody><tr><td><a href="https://www.infoworld.com/article/4058698/make-your-own-email-assistant-with-local-ai-and-code.html">InfoWorld</a><br><a href="fake-news-email-assistant.html">Local AI email assistant</a></td><td>Microsoft</td><td>Chris Jones notes Microsoft is the largest advertiser in the publication.</td><td>Coverage downplays the role Muse will have running on the OS. You will not need Word anymore. You will not need Excel anymore. <a href="fake-news-email-assistant.html">Full take</a></td></tr></tbody></table><p>Entry 1: Dec 24, 2026. Source: LinkedIn post by Chris Jones. <a href="https://www.linkedin.com/posts/chrisejones_make-your-own-email-assistant-with-local-activity-7541813419558203392-FzsP">Original LinkedIn post</a></p></div></main>
HTML;
$artMain=<<<'HTML'
<main><p class="eyebrow">Fake News · Entry 1 · Dec 24, 2026</p><h1>Make Your Own Email Assistant With Local AI: What the Post Leaves Out</h1><img class="hero" src="hero-fake-news-email-assistant.jpg" alt="Fake News hero: local AI email assistant"><p class="lead">A short LinkedIn post points at a bigger question: how should readers weigh tech coverage when the company in the story is also a major advertiser in the publication?</p><h2>What the post actually says</h2><p>Chris Jones shared an InfoWorld piece about building a local AI email assistant with code.</p><p>His note is short. He points out Microsoft is the largest advertiser in the publication. He then sketches a response: freeze Microsoft in place, list what to deprecate first, take only OS updates from Microsoft moving forward.</p><p>The post links to the InfoWorld piece. This entry stays with what the post says.</p><h2>Why this entry matters</h2><p>Publications our audience reads show a clear pattern: coverage downplays the role Muse will have running on the OS. The shift is simple to state: you will not need Word anymore, you will not need Excel anymore. Muse will do the work inside the system.</p><p>We flag the pattern so readers can weigh the coverage with full context. We are not trying to do anything evil. We are just trying to educate.</p><h2>Our take</h2><p>Read the coverage with the advertiser note in mind. Ask what the piece leaves out about Muse running on the OS. Then decide for yourself.</p><div class="take"><p>Education, not attack: the goal is a sharper reader, not a weaker Microsoft.</p></div><p class="source">Source: <a href="https://www.linkedin.com/posts/chrisejones_make-your-own-email-assistant-with-local-activity-7541813419558203392-FzsP">Original LinkedIn post by Chris Jones</a> · <a href="https://www.infoworld.com/article/4058698/make-your-own-email-assistant-with-local-ai-and-code.html">InfoWorld piece</a></p><p class="back"><a href="fake-news.html">&larr; Back to Fake News</a></p></main>
HTML;
foreach(array('fn'=>$fnMain,'art'=>$artMain) as $k=>$v){if(preg_match('/\sand\s/i',$v)) echo "WARN $k has and-word\n"; if(strpos($v,"'")!==false) echo "WARN $k has apostrophe\n";}
$fn=$idx;
$fn=headfix($fn,'Fake News | ModelTweaking','Fake News is a running list. Each entry names a publication piece, the big company it favors, the advertiser check, and our take.','https://modeltweaking.com/hero-fake-news-email-assistant.jpg','https://modeltweaking.com/fake-news.html');
$fn=str_replace('</head>','<style>.fake-table{width:100%;border-collapse:collapse;margin:1.5rem 0}.fake-table th,.fake-table td{border:1px solid #d8dee6;padding:.7rem;text-align:left;vertical-align:top}.fake-table th{background:#0f2a4a;color:#fff}</style></head>',$fn);
$fn=preg_replace('/<main>.*<\/main>/s',$fnMain,$fn,1);
if(strpos($fn,'<h1>Fake News</h1>')===false) exit("FAKE MAIN REPLACE FAIL\n");
$ap=$rem;
$ap=headfix($ap,'Make Your Own Email Assistant With Local AI: What the Post Leaves Out | ModelTweaking','A short LinkedIn post points at a bigger question: how should readers weigh tech coverage when the company in the story is also a major advertiser in the publication?','https://modeltweaking.com/hero-fake-news-email-assistant.jpg','https://modeltweaking.com/fake-news-email-assistant.html');
$hdr=seg($idx,'<header','</header>'); if($hdr==='') exit("HEADER EXTRACT FAIL\n");
$ap=preg_replace('/<header.*?<\/header>/s',$hdr,$ap,1);
$ap=preg_replace('/<main>.*<\/main>/s',$artMain,$ap,1);
if(strpos($ap,'What the Post Leaves Out')===false) exit("ARTICLE MAIN REPLACE FAIL\n");
$sm2=str_replace('</urlset>','<url><loc>https://modeltweaking.com/fake-news.html</loc><lastmod>2026-12-24</lastmod><changefreq>monthly</changefreq><priority>0.8</priority></url><url><loc>https://modeltweaking.com/fake-news-email-assistant.html</loc><lastmod>2026-12-24</lastmod><changefreq>monthly</changefreq><priority>0.8</priority></url></urlset>',$sm);
file_put_contents('index.html',$idx);
file_put_contents('articles.html',$art);
file_put_contents('fake-news.html',$fn);
file_put_contents('fake-news-email-assistant.html',$ap);
file_put_contents('sitemap.xml',$sm2);
echo "DONE index=".strlen($idx)." articles=".strlen($art)." fake=".strlen($fn)." article=".strlen($ap)." hero=".filesize('hero-fake-news-email-assistant.jpg')."\n";
echo "nav index=".substr_count($idx,'fake-news.html')." nav articles=".substr_count($art,'fake-news.html')." sitemap=".substr_count($sm2,'fake-news')."\n";
