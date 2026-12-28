<?php
header('Content-Type: text/plain; charset=utf-8');
$h = file_get_contents('index.html');
echo 'index bytes='.strlen($h)."\n";
if (preg_match('/<a[^>]+href="#articles"[^>]*>(.*?)<\/a>/s', $h, $m)) echo 'NAV_ARTICLES='.$m[0]."\n";
function section($h,$start,$end){$a=strpos($h,$start); if($a===false) return ''; $b=strpos($h,$end,$a); if($b===false) $b=strlen($h); return substr($h,$a,$b-$a);}
$aside = section($h,'<aside','</aside>');
$arts = section($h,'<section id="articles"','</section>');
echo 'ASIDE bytes='.strlen($aside)." ARTICL_SECTION bytes=".strlen($arts)."\n";
function dump($label,$seg){
 echo "== $label ==\n";
 preg_match_all('/<a\b[^>]*href="([^"]+)"[^>]*>(.*?)<\/a>/s',$seg,$mm,PREG_SET_ORDER);
 $n=0;
 foreach($mm as $a){
  $href=$a[1]; if(strpos($href,'.html')===false) continue;
  $inner=$a[2];
  $img=''; if(preg_match('/<img[^>]+src="([^"]+)"/',$inner,$im)) $img=$im[1];
  $txt=trim(preg_replace('/\s+/',' ',strip_tags($inner)));
  $date=''; if(preg_match('/(Dec|Jan|Feb|Nov)\s+\d{1,2},?\s*\d{0,4}/',$txt,$dm)) $date=$dm[0];
  $n++; echo "$n | $href | $img | $date | $txt\n";
 }
 echo "COUNT $label=$n\n";
}
dump('LATEST_ASIDE',$aside);
dump('ARTICLES_SECTION',$arts);
echo "== HERO CHECK ==\n";
foreach(glob('*.html') as $f){$c=file_get_contents($f); if(preg_match('/<img[^>]+src="(hero-[^"]+\.jpg)"/',$c,$im)) echo "$f -> ".$im[1]."\n"; else echo "$f -> NO_HERO_IMG\n";}
