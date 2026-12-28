<?php
header('Content-Type: text/plain; charset=utf-8');
function vis($h){$a=preg_replace('#<style.*?</style>#is','',$h);if($a!==null)$h=$a;$a=preg_replace('#<script.*?</script>#is','',$h);if($a!==null)$h=$a;$t=strip_tags($h);$t=html_entity_decode($t,ENT_QUOTES,'UTF-8');$t=str_replace(['“','”'],'"',$t);$t=preg_replace('/\s+/',' ',$t);return trim($t);}
function cnt($s,&$c){
 $st=[[', and ','comma_and'],['— and ','emdash_and'],['– and ','emdash_and'],[', &','comma_amp'],['— &','emdash_amp'],['– &','emdash_amp'],[' and ','and']];
 foreach($st as $p){$n=substr_count($s,$p[0]);if($n){$c[$p[1]]=($c[$p[1]]??0)+$n;$c['total']=($c['total']??0)+$n;$s=str_replace($p[0],' & ',$s);}}
 $n=substr_count($s,', & ');if($n){$c['comma_and']=($c['comma_and']??0)+$n;$c['total']+=$n;$s=str_replace(', & ',' & ',$s);}
 $n=substr_count($s,'— & ');if($n){$c['emdash_and']=($c['emdash_and']??0)+$n;$c['total']+=$n;$s=str_replace('— & ',' & ',$s);}
 $n=substr_count($s,'– & ');if($n){$c['emdash_and']=($c['emdash_and']??0)+$n;$c['total']+=$n;$s=str_replace('– & ',' & ',$s);}
 if(strpos($s,'and ')===0){$c['edge']=($c['edge']??0)+1;$c['total']++;}
 if(substr($s,-4)===' and'){$c['edge']=($c['edge']??0)+1;$c['total']++;}
}
function aud($txt,&$c,&$q,&$ex){
 $parts=preg_split('/("[^"]*")/',$txt,-1,PREG_SPLIT_DELIM_CAPTURE);
 foreach($parts as $p){if($p==='')continue;$isq=($p[0]==='"');$tmp=['total'=>0];cnt($p,$tmp);if($tmp['total']){if($isq){foreach($tmp as $k=>$v)$q[$k]=($q[$k]??0)+$v;if(count($ex)<20)$ex[]=trim($p);}else{foreach($tmp as $k=>$v)$c[$k]=($c[$k]??0)+$v;}}}
}
$fs=glob('*.html');sort($fs);$live=[];foreach($fs as $f){if(strpos($f,'backup')!==false)continue;if($f==='two-disciplines-fragment.html')continue;$live[]=$f;}
echo 'LIVE PAGES: '.count($live)."\n";
$gt=['total'=>0];$gq=['total'=>0];
foreach($live as $f){
 $raw=file_get_contents($f);$c=['total'=>0];$q=['total'=>0];$ex=[];aud(vis($raw),$c,$q,$ex);
 preg_match_all('/<img[^>]*>/i',$raw,$im);$hero=[];
 foreach(array_slice($im[0],0,3) as $i){if(preg_match('/src="([^"]+)"/',$i,$m))$hero[]=$m[1].' alt='.(preg_match('/alt="([^"]*)"/',$i,$a)?$a[1]:'');}
 $gt['total']+=$c['total'];foreach($c as $k=>$v)if($k!=='total')$gt[$k]=($gt[$k]??0)+$v;
 $gq['total']+=$q['total'];foreach($q as $k=>$v)if($k!=='total')$gq[$k]=($gq[$k]??0)+$v;
 echo $f.' | FIX='.$c['total'].' '.json_encode($c).' | QUOTED='.$q['total'].' '.json_encode($q)."\n";
 if($q['total'])echo '  QUOTED: '.implode(' || ',array_slice($ex,0,5))."\n";
 echo '  IMG: '.implode(' ; ',$hero)."\n";
}
$c=['total'=>0];$q=['total'=>0];$ex=[];aud(vis(file_get_contents('two-disciplines-fragment.html')),$c,$q,$ex);
echo 'FRAGMENT two-disciplines-fragment.html | FIX='.$c['total'].' '.json_encode($c).' | QUOTED='.$q['total']."\n";
echo 'GRAND FIX: '.$gt['total'].' '.json_encode($gt)."\nGRAND QUOTED-SKIPPED: ".$gq['total'].' '.json_encode($gq)."\n";
$sm=file_get_contents('sitemap.xml');preg_match_all('#<loc>([^<]+)</loc>#',$sm,$L);$sf=[];foreach($L[1] as $u){$p=parse_url($u,PHP_URL_PATH);$sf[]=($p==='/'?'index.html':ltrim($p,'/'));}
echo 'SITEMAP: '.count($sf).' | not in sitemap: '.implode(', ',array_diff($live,$sf)).' | in sitemap, no file: '.implode(', ',array_diff($sf,$live))."\n";
$r=file_get_contents('muse-enterprise-transition.html');
echo 'REF bare & count: '.substr_count($r,'& ').' | &amp; count: '.substr_count($r,'&amp;')."\n";
