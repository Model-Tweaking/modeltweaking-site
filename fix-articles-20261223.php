<?php
header('Content-Type: text/plain; charset=utf-8');
$orig = file_get_contents('index.html-backup-20261223-before-articles-page');
function clean($s){ $s=html_entity_decode(strip_tags($s),ENT_QUOTES,'UTF-8'); $s=preg_replace('/\s+/',' ',trim($s)); return $s; }
function findDate($txt){ if(preg_match('/(December|Dec)\s+\d{1,2},\s*2026/',$txt,$m)) return $m[0]; if(preg_match('/(December|Dec)\s+2026/',$txt,$m)) return $m[0]; return ''; }
function ogImage($href){ $c=file_exists($href)?file_get_contents($href):''; if(preg_match('/<meta[^>]+property="og:image"[^>]*>/i',$c,$tag) && preg_match('/content="([^"]+)"/',$tag[0],$m)) return basename($m[1]); return ''; }
function heroImg($href,$homeImg){
 $c = file_exists($href)?file_get_contents($href):'';
 if(preg_match('/<img[^>]+src="(hero-[^"]+\.(?:jpg|jpeg|png))"/i',$c,$m)) return $m[1];
 if($homeImg && preg_match('/\.(jpg|jpeg|png)$/i',$homeImg)) return $homeImg;
 if($homeImg && preg_match('/\.svg$/i',$homeImg)){ $jpg=preg_replace('/\.svg$/i','.jpg',$homeImg); if(file_exists($jpg)) return $jpg; return $homeImg; }
 $og=ogImage($href); if($og) return $og;
 return '';
}
echo "== OG IMAGE FOR ARTICLES-SECTION FILES ==\n";
foreach(array('stop-living-in-five-dashboards.html','mariadb-wartime.html','free-database-liability.html','hardest-hire.html','shadow-it.html','copilot-rogue.html','methodology.html') as $f){ echo "$f OG=".ogImage($f)." exists=".(ogImage($f)&&file_exists(ogImage($f))?'Y':'N')."\n"; }
$aS=strpos($orig,'<aside'); $aE=strpos($orig,'</aside>',$aS)+8; $aside=substr($orig,$aS,$aE-$aS);
preg_match_all('/<a\b[^>]*href="([^"]+\.html)"[^>]*>(.*?)<\/a>/s',$aside,$lm,PREG_SET_ORDER);
$latest=array();
foreach($lm as $m){ $inner=$m[2]; $img=''; if(preg_match('/<img[^>]+src="([^"]+)"/',$inner,$im)) $img=$im[1];
 $title=''; if(preg_match('/<(strong|h3|h4)[^>]*>(.*?)<\/\1>/s',$inner,$t)) $title=clean($t[2]); else $title=clean($inner);
 $latest[]=array('href'=>$m[1],'title'=>$title,'date'=>findDate(clean($inner)),'img'=>heroImg($m[1],$img));
}
$sS=strpos($orig,'<section id="articles"'); $sE=strpos($orig,'</section>',$sS)+10; $sec=substr($orig,$sS,$sE-$sS);
preg_match_all('/<article class="card">(.*?)<\/article>/s',$sec,$cm,PREG_SET_ORDER);
$arts=array();
foreach($cm as $c){ $inner=$c[1]; if(!preg_match('/href="([^"]+\.html)"/',$inner,$h)) continue; if($h[1]=='reading.html') continue;
 $title=''; if(preg_match('/<h3[^>]*>(.*?)<\/h3>/s',$inner,$t)) $title=clean($t[1]);
 $date=''; if(preg_match('/byline[^>]*>(.*?)</s',$inner,$d)) $date=str_replace('Posted ','',clean($d[1])); if(!$date) $date=findDate(clean($inner));
 $arts[]=array('href'=>$h[1],'title'=>$title,'date'=>$date,'img'=>heroImg($h[1],''));
}
$all=array_merge($latest,$arts);
echo 'LATEST='.count($latest).' ARTICLES_SECTION='.count($arts).' TOTAL='.count($all)."\n";
foreach($all as $i=>$e){ echo ($i+1).' | '.$e['href'].' | '.$e['img'].' | '.$e['date'].' | '.$e['title']."\n"; }
$items='';
foreach($all as $e){ $imgHtml=$e['img']?'<img src="'.htmlspecialchars($e['img']).'" alt="" loading="lazy" width="220" height="132">':'';
 $items.='<li><a href="'.htmlspecialchars($e['href']).'">'.$imgHtml.'<span><strong>'.htmlspecialchars($e['title']).'</strong><span class="date">'.htmlspecialchars($e['date']).'</span></span></a></li>'."\n"; }
$art=$orig;
$art=preg_replace('/<title>.*?<\/title>/s','<title>All Articles | ModelTweaking</title>',$art,1);
$art=str_replace('href="#articles"','href="articles.html"',$art);
$css='<style>.article-list{list-style:none;margin:0;padding:0;display:grid;gap:18px}.article-list li a{display:flex;gap:16px;align-items:flex-start;text-decoration:none;color:inherit}.article-list li img{width:220px;height:132px;object-fit:cover;border-radius:8px;flex:0 0 auto}.article-list li strong{display:block;font-size:1.15rem;line-height:1.35}.article-list li .date{color:#666;font-size:.92rem}.all-articles{margin-top:14px}</style>';
$art=str_replace('</head>',$css.'</head>',$art);
$main='<main><div class="wrap"><h1>All articles</h1><p class="lede">'.count($all).' articles, newest first.</p><ol class="article-list">'."\n".$items.'</ol><p><a href="index.html">Back to the homepage</a></p></div></main>';
$art=preg_replace('/<main>.*<\/main>/s',$main,$art,1);
file_put_contents('articles.html',$art);
echo 'articles.html bytes='.filesize('articles.html')."\n";
$av=file_get_contents('articles.html'); $oS=strpos($av,'<ol class="article-list">'); $oE=strpos($av,'</ol>',$oS); $olist=substr($av,$oS,$oE-$oS);
echo 'VERIFY articles_html_li='.substr_count($olist,'<li><a href=').' articles_html_img='.substr_count($olist,'<img src=')."\n";
$noImg=array(); foreach($all as $e){ if(!$e['img']) $noImg[]=$e['href']; } echo 'NO_IMAGE='.implode(',',$noImg)."\n";
echo "DONE\n";
