<?php
header('Content-Type: text/plain; charset=utf-8');
$run=isset($_GET['run'])&&$_GET['run']==='1';
$f='articles.html'; $c=file_get_contents($f);
preg_match('/<header\b[^>]*>.*?<\/header>/is',$c,$m);
$h=$m[0];
echo 'headerMd5Before='.md5($h)."\n";
echo 'hasBareEnterprise='. (strpos($h,'href="#enterprise"')!==false?'Y':'N')."\n";
$new=str_replace(['href="#enterprise"','href="#large-business"','href="#contact"'],['href="index.html#enterprise"','href="index.html#large-business"','href="index.html#contact"'],$h);
echo 'headerMd5After='.md5($new).' targetMd5=525e05716ebbe9f28e88bf869293aaab' . "\n";
if($new===$h){ echo "NO CHANGE NEEDED\n"; exit; }
if(!$run){ echo "DRY-RUN\n"; exit; }
$bak='articles-backup-20261223-before-articles-anchors.html';
if(!file_exists($bak)) file_put_contents($bak,$c);
file_put_contents($f,str_replace($h,$new,$c));
echo "WROTE articles.html\n";
