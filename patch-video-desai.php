<?php
header('Content-Type: text/plain; charset=utf-8');
$idx=file_get_contents('index.html');
echo 'index len='.strlen($idx)."\n";
$off=0;
while(($p=strpos($idx,'claude-discipline-office.html',$off))!==false){
  echo 'CLAUDE AT '.$p.': '.substr($idx,max(0,$p-300),420)."\n\n";
  $off=$p+1;
}
$pa=strpos($idx,'hero-articles');
echo 'hero-articles at '.$pa."\n";
echo 'ASIDE: '.substr($idx,$pa,900)."\n";
