<?php
$r=file_get_contents(__DIR__.'/reading.html');
$slug='muse-network-use-case.html';
if(strpos($r,$slug)===false){
$card='<a href="muse-network-use-case.html"><img src="hero-muse-network-use-case.jpg" alt="Real Use Case: Muse Network"><h3>Real Use Case: Muse Network</h3><p>December 22, 2026</p><p>Matthew Berman tested Muse Network early access with team. He connected to Brian &amp; Alex Muses.</p></a>';
$pos=strpos($r,'colombia-open-source-government.html');
$start=strrpos(substr($r,0,$pos),'<a');
if($start!==false){ $r=substr($r,0,$start).$card.substr($r,$start); file_put_contents(__DIR__.'/reading.html',$r); }
}
$s=file_get_contents(__DIR__.'/sitemap.xml');
echo 'reading='.(strpos(file_get_contents(__DIR__.'/reading.html'),$slug)!==false?'yes':'no').' sitemap='.(strpos($s,'https://modeltweaking.com/muse-network-use-case.html')!==false?'yes':'no');
