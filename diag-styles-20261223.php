<?php
header('Content-Type: text/plain; charset=utf-8');
function blk($h,$tag){ if(preg_match('/<'.$tag.'\b[^>]*>.*?<\/'.$tag.'>/is',$h,$m)) return $m[0]; return ''; }
$files=glob('*.html'); sort($files);
$noStyles=0; $oldHdr=0;
foreach($files as $f){
 if(strpos($f,'backup')!==false) continue;
 $c=file_get_contents($f);
 $hasStyles=strpos($c,'styles.css')!==false;
 $h=blk($c,'header'); $ft=blk($c,'footer');
 $hdrOk = ($h && md5($h)==='525e05716ebbe9f28e88bf869293aaab');
 $ftrOk = ($ft && md5($ft)==='5fe51fd9306a859c6adc4b022eccd251');
 $idxHdr = ($h && md5($h)==='4f8c3b6c58e077bce9ea32213428d996');
 $hdrState = $hdrOk?'HDR-OK':($idxHdr?'HDR-HOMEPAGE':($h?'HDR-OTHER':'HDR-NONE'));
 $ftrState = $ftrOk?'FTR-OK':($ft?'FTR-OTHER':'FTR-NONE');
 if(!$hasStyles) $noStyles++;
 if($hdrState!=='HDR-OK' && $f!=='index.html' && $f!=='two-disciplines-fragment.html') $oldHdr++;
 echo "$f | styles=".($hasStyles?'Y':'N')." $hdrState $ftrState\n";
}
echo "\nNO-STYLES count=$noStyles pages-not-HDR-OK (excl index/fragment)=$oldHdr\n";
