<?php
header('Content-Type: text/plain; charset=utf-8');
if (file_exists('articles.html')) { echo "ABORT: articles.html already exists\n"; exit; }
$orig = file_get_contents('index.html');
copy('index.html','index.html-backup-20261223-before-articles-page');
function clean($s){ $s=html_entity_decode(strip_tags($s),ENT_QUOTES,'UTF-8'); $s=preg_replace('/\s+/',' ',trim($s)); return $s; }
function findDate($txt){ if(preg_match('/(December|Dec)\s+\d{1,2},\s*2026/',$txt,$m)) return $m[1]; if(preg_match('/(December|Dec)\s+2026/',$txt,$m)) return $m[1]; return ''; }
function heroImg($href,$homeImg){
 $base='';
 if($homeImg && preg_match('/\.(jpg|jpeg|png)$/i',$homeImg)) $base=$homeImg;
 elseif($homeImg && preg_match('/\.svg$/i',$homeImg)){ $jpg=preg_replace('/\.svg$/i','.jpg',$homeImg); if(file_exists($jpg)) return $jpg; return $homeImg; }
 $c = file_exists($href)?file_get_contents($href):'';
 if(preg_match('/<img[^>]+src="(hero-[^"]+\.(?:jpg|jpeg|png))"/i',$c,$m)) return $m[1];
 if($base) return $base;
 if(preg_match('/property="og:image"[^>]+content="([^"]+)"/',$c,$m)) return basename($m[1]);
 if(preg_match('/content="([^"]+)"[^>]+property="og:image"/',$c,$m)) return basename($m[1]);
 if(preg_match_all('/<img[^>]+src="([^"]+\.(?:jpg|jpeg|png|svg))"/i',$c,$mm) && $mm[1]) return $mm[1][0];
 if(preg_match('/"([^"]+\.(?:jpg|jpeg|png))"/',$c,$m)) return basename($m[1]);
 return '';
}
$aS=strpos($orig,'<aside'); $aE=strpos($orig,'</aside>',$aS)+8; $aside=substr($orig,$aS,$aE-$aS);
preg_match_all('/<a\b[^>]*href="([^"]+\.html)"[^>]*>(.*?)<\/a>/s',$aside,$lm,PREG_SET_ORDER);
$latest=array();
foreach($lm as $m){ $inner=$m[2]; $img=''; if(preg_match('/<img[^>]+src="([^"]+)"/',$inner,$im)) $img=$im[1];
 $title=''; if(preg_match('/<(strong|h3|h4)[^>]*>(.*?)<\/\1>/s',$inner,$t)) $title=clean($t[2]); else $title=clean($inner);
 $date=findDate(clean($inner));
 $latest[]=array('href'=>$m[1],'title'=>$title,'date'=>$date,'img'=>heroImg($m[1],$img));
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
$idx=$orig;
$idx=str_replace('href="#articles"','href="articles.html"',$idx);
$aS=strpos($idx,'<aside'); $aE=strpos($idx,'</aside>',$aS)+8; $aside=substr($idx,$aS,$aE-$aS);
preg_match_all('/<a\b[^>]*href="[^"]+\.html"[^>]*>.*?<\/a>/s',$aside,$lm2,PREG_OFFSET_CAPTURE);
$b=$lm2[0]; $end5=$b[4][1]+strlen($b[4][0]); $lastEnd=$b[count($b)-1][1]+strlen($b[count($b)-1][0]);
$newAside=substr($aside,0,$end5)."\n".'<p class="all-articles"><a href="articles.html">All articles &rarr;</a></p>'."\n".substr($aside,$lastEnd);
$idx=substr($idx,0,$aS).$newAside.substr($idx,$aE);
$sS=strpos($idx,'<section id="articles"'); $sE=strpos($idx,'</section>',$sS)+10; $sec=substr($idx,$sS,$sE-$sS);
preg_match_all('/<article class="card">.*?<\/article>/s',$sec,$cm2,PREG_OFFSET_CAPTURE);
$c=$cm2[0]; $end5c=$c[4][1]+strlen($c[4][0]); $readStart=$c[count($c)-1][1];
$newSec=substr($sec,0,$end5c)."\n".'<p class="all-articles"><a href="articles.html">All articles &rarr;</a></p>'."\n".substr($sec,$readStart);
$idx=substr($idx,0,$sS).$newSec.substr($idx,$sE);
file_put_contents('index.html',$idx);
echo 'index.html bytes='.filesize('index.html')."\n";
$v=file_get_contents('index.html');
$aS=strpos($v,'<aside'); $aE=strpos($v,'</aside>',$aS)+8; $va=substr($v,$aS,$aE-$aS);
preg_match_all('/<a\b[^>]*href="[^"]+\.html"/',$va,$vm); echo 'VERIFY latest_links='.count($vm[0]).' all_articles_links_in_aside='.substr_count($va,'articles.html')."\n";
$sS=strpos($v,'<section id="articles"'); $sE=strpos($v,'</section>',$sS)+10; $vs=substr($v,$sS,$sE-$sS);
preg_match_all('/<article class="card">/',$vs,$vm2); echo 'VERIFY articles_section_cards='.count($vm2[0]).' all_articles_links_in_section='.substr_count($vs,'articles.html')."\n";
echo 'VERIFY nav_articles='.(strpos($v,'href="articles.html">Articles')!==false?'YES':'NO').' hash_articles_remaining='.substr_count($v,'href="#articles"')."\n";
$av=file_get_contents('articles.html'); $oS=strpos($av,'<ol class="article-list">'); $oE=strpos($av,'</ol>',$oS); $olist=substr($av,$oS,$oE-$oS);
echo 'VERIFY articles_html_li='.substr_count($olist,'<li><a href=').' articles_html_img='.substr_count($olist,'<img src=')."\n";
$noImg=array(); foreach($all as $e){ if(!$e['img']) $noImg[]=$e['href']; } echo 'NO_IMAGE='.implode(',',$noImg)."\n";
echo "DONE\n";
