<?php
header('Content-Type: text/plain; charset=utf-8');
$f='muse-enterprise-transition.html';
$s=file_get_contents($f);
echo "FILE BYTES: ".strlen($s)."\n";
$txt=strip_tags($s);
$txt=html_entity_decode($txt,ENT_QUOTES,'UTF-8');
$txt=preg_replace('/[ \t]+/',' ',$txt);
echo "VISIBLE TEXT BYTES: ".strlen($txt)."\n\n";
foreach([" and "," And ",", and "," — and "," - and ",", &"," &amp;","— &","— &amp;",", &amp;"] as $p){echo "COUNT [".$p."] in visible text: ".substr_count($txt,$p)." | in raw file: ".substr_count($s,$p)."\n";}
echo "RAW & count: ".substr_count($s,'&')." RAW &amp; count: ".substr_count($s,'&amp;')."\n\n";
echo "=== ALL ' and ' IN VISIBLE TEXT (numbered, with context) ===\n";
if(preg_match_all('/.{0,60} and .{0,60}/u',$txt,$m)){foreach($m[0] as $i=>$c){echo ($i+1).". ...".trim($c)."...\n";}}
echo "TOTAL and-matches above: ".count($m[0])."\n\n";
echo "=== ALL ', and ' IN VISIBLE TEXT ===\n";
if(preg_match_all('/.{0,60}, and .{0,60}/u',$txt,$m2)){foreach($m2[0] as $i=>$c){echo ($i+1).". ...".trim($c)."...\n";}}
echo "TOTAL: ".count($m2[0])."\n\n";
echo "=== META / ALT / TITLE RAW (lines containing ' and ') ===\n";
foreach(explode("\n",$s) as $ln=>$line){if(stripos($line,' and ')!==false){echo ($ln+1).": ".trim($line)."\n";}}
