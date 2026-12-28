<?php
$f='index.html'; $s=file_get_contents($f); $o=$s;
$nav='<a href="articles.html">Articles</a>';
if(substr_count($s,$nav)!==1){echo 'NAV COUNT '.substr_count($s,$nav); exit;}
$s=str_replace($nav, $nav.'<a href="developers.html">Developers</a>', $s);
$anchor='<!-- TWO DISCIPLINES -->';
if(strpos($s,$anchor)===false){echo 'NO TWO DISCIPLINES'; exit;}
$dev='<p style="margin:14px 0 0"><small>For developers: <a href="developers.html" style="color:#f5c04e">Build with Muse models — Wonder, Spark, Ember, Glimmer, Video 2, Image 2, voice, SAM 3.1 →</a></small></p>' . "\n";
$s=str_replace($anchor, $dev.$anchor, $s);
file_put_contents($f,$s);
echo 'OK '.strlen($o).' -> '.strlen($s);
