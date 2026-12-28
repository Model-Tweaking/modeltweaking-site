<?php
header('Content-Type: text/plain; charset=utf-8');
$slug='tigergraph-sells-ai-builds-graphs';
$idx=file_get_contents('index.html');
$done=0;
if(strpos($idx,$slug.'.html')===false){
$card='<a class="card" href="'.$slug.'.html"><img src="hero-'.$slug.'.jpg" alt="TigerGraph Sells AI, Builds Graphs hero image"><div class="card-body"><p class="meta">Dec 20, 2026 · 4 min read</p><h3>TigerGraph Sells AI, Builds Graphs</h3><p>Selling AI opens budgets. Building graphs earns renewals. Two CEOs, CoPilot, competition &amp; Cuadrilla capital test one focused bet.</p><span class="read-more">Read article →</span></div></a>';
$target='<a class="card" href="nokia-mariadb-bet.html">';
if(strpos($idx,$target)!==false){$idx=str_replace($target,$card."\n".$target,$idx);file_put_contents('index.html',$idx);$done=1;}
}
echo 'index_card_inserted: '.$done."\n";
echo 'index_has_tigergraph: '.(strpos(file_get_contents('index.html'),$slug)!==false?1:0)."\n";
$a=file_get_contents($slug.'.html');
echo 'grep_no_and_article: '.preg_match_all('/\band\b/i',strip_tags($a))."\n";
echo 'grep_no_and_linkedin: '.preg_match_all('/\band\b/i',file_get_contents('linkedin-'.$slug.'.txt'))."\n";
echo 'grep_no_and_x: '.preg_match_all('/\band\b/i',file_get_contents('x-'.$slug.'.txt'))."\n";
echo 'hero_bytes: '.filesize('hero-'.$slug.'.jpg')."\n";
echo 'share_bytes: '.filesize('share-'.$slug.'.jpg')."\n";
