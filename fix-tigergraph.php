<?php
header('Content-Type: text/plain; charset=utf-8');
$slug='tigergraph-sells-ai-builds-graphs';
$idx=file_get_contents('index.html');
$done=0;
if(strpos($idx,$slug.'.html')===false){
$card='<a class="card" href="'.$slug.'.html"><img src="hero-'.$slug.'.jpg" alt="TigerGraph Sells AI, Builds Graphs hero image"><div class="card-body"><p class="meta">Dec 20, 2026 · 4 min read</p><h3>TigerGraph Sells AI, Builds Graphs</h3><p>Selling AI opens budgets. Building graphs earns renewals. Two CEOs, CoPilot, competition &amp; Cuadrilla capital test one focused bet.</p><span class="read-more">Read article →</span></div></a>';
$target='<a class="card" href="nokia-mariadb-bet.html">';
if(strpos($idx,$target)!==false){$idx=str_replace($target,$card."\n".$target,$idx);file_put_contents('index.html',$idx);$done=1;}
}
echo 'index_card_inserted: '.$done."\n";
echo 'index_has_tigergraph: '.(strpos(file_get_contents('index.html'),$slug)!==false?1:0)."\n";
$a=file_get_contents($slug.'.html');
echo 'grep_no_and_article: '.preg_match_all('/\band\b/i',strip_tags($a))."\n";
echo 'grep_no_and_linkedin: '.preg_match_all('/\band\b/i',file_get_contents('linkedin-'.$slug.'.txt'))."\n";
echo 'grep_no_and_x: '.preg_match_all('/\band\b/i',file_get_contents('x-'.$slug.'.txt'))."\n";
echo 'hero_bytes: '.filesize('hero-'.$slug.'.jpg')."\n";
echo 'share_bytes: '.filesize('share-'.$slug.'.jpg')."\n";
<?php
header('Content-Type: text/plain; charset=utf-8');
$slug='tigergraph-sells-ai-builds-graphs';
$hero='hero-'.$slug.'.jpg';
$im=imagecreatetruecolor(1200,630);
$bg=imagecolorallocate($im,11,18,38);$orange=imagecolorallocate($im,245,124,32);$amber=imagecolorallocate($im,255,183,77);$white=imagecolorallocate($im,255,255,255);$muted=imagecolorallocate($im,190,202,226);$line=imagecolorallocate($im,64,92,150);
imagefilledrectangle($im,0,0,1200,630,$bg);imagefilledrectangle($im,0,0,18,630,$orange);
$nodes=[[850,120],[980,90],[1080,180],[920,260],[1040,340],[860,420],[990,500],[1120,460],[780,300]];
$edges=[[0,1],[1,2],[0,3],[3,4],[2,4],[3,5],[5,6],[6,7],[4,7],[8,0],[8,3],[8,5]];
imagesetthickness($im,4);
foreach($edges as $e){imageline($im,$nodes[$e[0]][0],$nodes[$e[0]][1],$nodes[$e[1]][0],$nodes[$e[1]][1],$line);}
foreach($nodes as $i=>$n){$c=($i%3===0)?$orange:$amber;imagefilledellipse($im,$n[0],$n[1],34,34,$c);imagefilledellipse($im,$n[0],$n[1],14,14,$white);}
$bold=__DIR__.'/DejaVuSans-Bold.ttf';$reg=__DIR__.'/DejaVuSans.ttf';
echo 'font_bold_exists: '.(file_exists($bold)?1:0)."\n";
var_dump(imagettftext($im,25,0,70,92,$amber,$bold,'MODEL TWEAKING  |  ENTERPRISE AI'));
imagettftext($im,60,0,68,220,$white,$bold,'TigerGraph Sells AI,');
imagettftext($im,60,0,68,305,$orange,$bold,'Builds Graphs');
imagettftext($im,29,0,70,385,$muted,$reg,'Selling opens budgets.');
imagettftext($im,29,0,70,430,$muted,$reg,'Building earns renewals.');
imagettftext($im,22,0,70,545,$muted,$reg,'CEOs, CoPilot, competition & Cuadrilla');
imagejpeg($im,$hero,90);imagedestroy($im);copy($hero,'share-'.$slug.'.jpg');
echo 'hero_bytes: '.filesize($hero)."\n";
$a=file_get_contents($slug.'.html');
if(strpos($a,'.article-wrap')===false){$a=str_replace('</head>','<style>.article-wrap{max-width:820px;margin:0 auto;padding:36px 22px 56px}.article-wrap h1{font-size:2.6rem;line-height:1.12}.dek{font-size:1.2rem;color:#3c465c}.kicker{text-transform:uppercase;letter-spacing:.08em;font-weight:700;color:#6c4bf4}.hero{margin:28px 0}.hero img{width:100%;height:auto;border-radius:14px}.hero figcaption{color:#5d6577;font-size:.92rem;margin-top:8px}.share-box{background:#f3f4f8;border:1px solid #e2e5ee;border-radius:14px;padding:20px 24px;margin-top:36px}.site-footer{text-align:center;color:#5d6577;padding:28px}</style></head>',$a);}
$a=str_replace('<header class="site-header"><a class="brand" href="index.html">ModelTweaking</a><nav><a href="index.html">Articles</a></nav></header>','<header class="site-header"><div class="wrap nav-row"><a class="wordmark" href="index.html">Model<span>Tweaking</span></a><nav><a href="index.html">Articles</a></nav></div></header>',$a);
$a=str_replace('<main class="article">','<main class="article-wrap">',$a);
file_put_contents($slug.'.html',$a);
echo 'article_grep_no_and: '.preg_match_all('/\band\b/i',strip_tags($a))."\n";
$idx=file_get_contents('index.html');
$pos=strpos($idx,'nokia-mariadb-bet.html');
echo "index_snippet:\n".substr($idx,max(0,$pos-700),1400)."\n";
