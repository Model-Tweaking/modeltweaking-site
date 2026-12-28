<?php
header('Content-Type: text/plain; charset=utf-8');
$f='fix-amp-all-20261223.php';
$c=file_get_contents($f);
$p=strpos($c,'<?php',1);
if($p===false){echo "no second tag size=".strlen($c)."\n";}
else{file_put_contents($f,substr($c,0,$p));echo "truncated at $p new size=".filesize($f)."\n";}
$d=file_get_contents($f);
echo 'fixseg='.substr_count($d,'function fixseg').' php_open='.substr_count($d,'<?php')."\n";
?>
<?php
header('Content-Type: text/plain; charset=utf-8');
$f='fix-amp-all-20261223.php';
$c=file_get_contents($f);
$p=strpos($c,'<?php',1);
if($p===false){echo "no second tag size=".strlen($c)."\n";}
else{file_put_contents($f,substr($c,0,$p));echo "truncated at $p new size=".filesize($f)."\n";}
$d=file_get_contents($f);
echo 'fixseg='.substr_count($d,'function fixseg').' php_open='.substr_count($d,'<?php')."\n";
?>
