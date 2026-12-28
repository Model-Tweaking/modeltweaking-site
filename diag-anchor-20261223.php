<?php
$h=file_get_contents('index.html');
$old='<section id="enterprise-practice" class="section" style="background:#0b3b5e;color:#fff">';
if(strpos($h,$old)===false){echo 'ALREADY FIXED OR NOT FOUND';exit;}
$h=str_replace($old,'<section id="enterprise-practice" class="section" style="background:#0b3b5e">',$h,$c1);
$s=strpos($h,'id="enterprise-practice"');
$e=strpos($h,'</section>',$s);
$seg=substr($h,$s,$e-$s);
$seg2=str_replace('<article class="card">','<article class="card" style="color:#1e2a32">',$seg,$c2);
$h=substr($h,0,$s).$seg2.substr($h,$e);
file_put_contents('index.html',$h);
echo 'FIXED section='.$c1.' articles='.$c2.' size='.strlen($h);
