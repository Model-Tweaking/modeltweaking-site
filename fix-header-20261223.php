<?php
header('Content-Type: text/plain; charset=utf-8');
$run=isset($_GET['run'])&&$_GET['run']==='1';
function blk($h,$tag){ if(preg_match('/<'.$tag.'\b[^>]*>.*?<\/'.$tag.'>/is',$h,$m)) return $m[0]; return ''; }
$idx=file_get_contents('index.html');
$hdr=blk($idx,'header'); $ftr=blk($idx,'footer');
$newHdr=str_replace(['href="#enterprise"','href="#large-business"','href="#contact"'],['href="index.html#enterprise"','href="index.html#large-business"','href="index.html#contact"'],$hdr);
echo ($run?"MODE=FIX\n":"MODE=DRY-RUN (add ?run=1 to write)\n");
echo "NEW HEADER MD5=".md5($newHdr)." FOOTER MD5=".md5($ftr)."\n\n";
$files=glob('*.html'); sort($files);
$counts=['replace-header'=>0,'insert-header'=>0,'skip-hero-header'=>0,'replace-footer'=>0,'insert-footer'=>0,'written'=>0,'skipped'=>0];
foreach($files as $f){
 if(strpos($f,'backup')!==false) continue;
 if($f==='index.html'||$f==='articles.html'||$f==='two-disciplines-fragment.html'){ $counts['skipped']++; echo "$f | SKIP (index/articles/fragment)\n"; continue; }
 $c=file_get_contents($f);
 if(stripos($c,'<html')===false){ $counts['skipped']++; echo "$f | SKIP (no html tag)\n"; continue; }
 $orig=$c; $hAct='none'; $fAct='none';
 preg_match_all('/<header\b[^>]*>.*?<\/header>/is',$c,$hm);
 $navIdx=-1;
 foreach($hm[0] as $i=>$b){ if(stripos($b,'<nav')!==false||stripos($b,'wordmark')!==false){ $navIdx=$i; break; } }
 if($navIdx>=0){
  $b=$hm[0][$navIdx];
  if(stripos($b,'<h1')!==false){ $hAct='skip-hero-header'; $counts['skip-hero-header']++; }
  else { $c=str_replace($b,$newHdr,$c); $hAct='replace-header'; $counts['replace-header']++; }
 } elseif(preg_match('/<body\b[^>]*>/i',$c,$bm)){
  $c=str_replace($bm[0],$bm[0]."\n".$newHdr,$c); $hAct='insert-header'; $counts['insert-header']++;
  $p=stripos($c,'<body'); echo "  afterBody: ".trim(preg_replace('/\s+/',' ',strip_tags(substr($c,$p,300))))."\n";
 } else { $hAct='NO-BODY'; }
 preg_match_all('/<footer\b[^>]*>.*?<\/footer>/is',$c,$fm);
 $footIdx=-1;
 foreach($fm[0] as $i=>$b){ if(stripos($b,'site-footer')!==false||stripos($b,'ModelTweaking')!==false||stripos($b,'2026')!==false){ $footIdx=$i; break; } }
 if($footIdx>=0){ $c=str_replace($fm[0][$footIdx],$ftr,$c); $fAct='replace-footer'; $counts['replace-footer']++; }
 elseif(count($fm[0])>0){ if(stripos($c,'</body>')!==false){ $c=str_replace('</body>',$ftr."\n</body>",$c); $fAct='insert-footer-beside-bespoke'; $counts['insert-footer']++; } }
 elseif(stripos($c,'</body>')!==false){ $c=str_replace('</body>',$ftr."\n</body>",$c); $fAct='insert-footer'; $counts['insert-footer']++; }
 else { $fAct='NO-BODY-CLOSE'; }
 $changed=($c!==$orig);
 if($changed&&$run){ $bak=preg_replace('/\.html$/','-backup-20261223-before-header-fix.html',$f); if(!file_exists($bak)) file_put_contents($bak,$orig); file_put_contents($f,$c); $counts['written']++; }
 echo "$f | header=$hAct footer=$fAct changed=".($changed?'Y':'N')." written=".($changed&&$run?'Y':'N')."\n";
}
echo "\nCOUNTS: ".json_encode($counts)."\n";
