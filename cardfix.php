<?php
header('Content-Type: text/plain; charset=utf-8');
$idx=file_get_contents('index.html');
$idx=str_replace('<img src="hero-amazon-blocks-muse-shopping.jpg"','<img style="width:100%;height:auto;display:block;border-radius:10px" src="hero-amazon-blocks-muse-shopping.jpg"',$idx);
$idx=str_replace('<img src="hero-tigergraph-sells-ai-builds-graphs.jpg"','<img style="width:100%;height:auto;display:block;border-radius:10px" src="hero-tigergraph-sells-ai-builds-graphs.jpg"',$idx);
file_put_contents('index.html',$idx);
echo "card_images_fixed\n";
foreach(['tigergraph-sells-ai-builds-graphs','amazon-blocks-muse-shopping'] as $slug){
$a=file_get_contents($slug.'.html');
echo $slug.' grep_no_and_article: '.preg_match_all('/\band\b/i',strip_tags($a))."\n";
echo $slug.' grep_no_and_linkedin: '.preg_match_all('/\band\b/i',file_get_contents('linkedin-'.$slug.'.txt'))."\n";
echo $slug.' grep_no_and_x: '.preg_match_all('/\band\b/i',file_get_contents('x-'.$slug.'.txt'))."\n";
echo $slug.' hero_bytes: '.filesize('hero-'.$slug.'.jpg')."\n";
}
