<?php
header('Content-Type: text/plain; charset=utf-8');
$idx=file_get_contents('index.html');
foreach(['amazon-blocks-muse-shopping','tigergraph-sells-ai-builds-graphs'] as $s){$idx=str_replace('<a class="card" href="'.$s.'.html">','<a class="card" style="color:#e8ecf6;text-decoration:none;display:block;margin-bottom:22px" href="'.$s.'.html">',$idx);}
file_put_contents('index.html',$idx);
echo "card_colors_fixed\n";
