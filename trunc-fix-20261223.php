<?php
$f='fix-header-20261223.php';
$c=file_get_contents($f);
$p=strpos($c,'<?php',5);
echo 'len='.strlen($c).' secondPhpAt='.var_export($p,true)."\n";
if($p!==false){ file_put_contents($f,substr($c,0,$p)); echo 'truncated to '.strlen(substr($c,0,$p))."\n"; }
echo 'lines now='.substr_count(file_get_contents($f),"\n")."\n";
