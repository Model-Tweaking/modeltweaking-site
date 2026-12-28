<?php
header('Content-Type: text/plain; charset=utf-8');
$slug='tigergraph-sells-ai-builds-graphs';
$idx=file_get_contents('index.html');
$done=0;
if(strpos($idx,$slug)===false){
$card='<a class="card" href="'.$slug.'.html"><img src="hero-'.$slug.'.jpg" alt="TigerGraph Sells AI, Builds Graphs hero image"><div class="card-body"><p class="meta">Dec 20, 2026 · 4 min read</p><h3>TigerGraph Sells AI, Builds Graphs</h3><p>Selling AI opens budgets. Building graphs earns renewals. Two CEOs, CoPilot, competition &amp; Cuadrilla capital test one focused bet.</p><span class="read-more">Read article →</span></div></a>';
$idx2=preg_replace('/(<a[^>]*href="[^"]*nokia-mariadb-bet\.html"[^>]*>)/',$card."\n".'$1',$idx,1,$done);
if($done>0){file_put_contents('index.html',$idx2);}
}
echo 'index_card_inserted: '.$done."\n";
echo 'index_has_tigergraph: '.(strpos(file_get_contents('index.html'),$slug)!==false?1:0)."\n";
