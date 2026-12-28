<?php
header('Content-Type: text/plain; charset=utf-8');
function blk($h,$tag){ if(preg_match('/<'.$tag.'\b[^>]*>.*?<\/'.$tag.'>/is',$h,$m)) return $m[0]; return ''; }
$idx=file_get_contents('index.html');
echo "=== INDEX HEADER ===\n".blk($idx,'header')."\n=== INDEX FOOTER ===\n".blk($idx,'footer')."\n\n";
$files=glob('*.html'); sort($files);
$old=0;$new=0;$other=0;
foreach($files as $f){
 if(strpos($f,'backup')!==false) continue;
 $c=file_get_contents($f);
 $h=blk($c,'header'); $ft=blk($c,'footer');
 $hasNew=strpos($c,'>Enterprise<')!==false;
 $hasOld=strpos($c,'Muse at Work')!==false;
 $hasNewFoot=strpos($c,'2026 ModelTweaking')!==false;
 $hasOldFoot=strpos($c,'Not affiliated with Meta')!==false;
 $cls=$hasNew?'NEW':($hasOld?'OLD':'OTHER');
 if($cls=='OLD')$old++; elseif($cls=='NEW')$new++; else $other++;
 echo "$f | $cls | header=".($h?md5($h):'NONE')." footer=".($ft?md5($ft):'NONE')." newFoot=".($hasNewFoot?'Y':'N')." oldFoot=".($hasOldFoot?'Y':'N')." navtext=".trim(preg_replace('/\s+/',' ',strip_tags($h)))."\n";
}
echo "\nTOTAL live html OLD=$old NEW=$new OTHER=$other\n";
