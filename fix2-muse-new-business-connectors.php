<?php
$root=__DIR__; $slug='muse-new-business-connectors';
$i=file_get_contents($root.'/index.html');
if(strpos($i,$slug)===false){$card='<a class="card" href="muse-new-business-connectors.html"><img src="hero-muse-new-business-connectors.jpg" alt="Muse new business connectors" width="1200" height="630"><span>December 22, 2026</span><h3>Muse Just Plugged Into Your Business Stack</h3><p>Seven new Muse connectors bring leads, support, payroll, finance, social &amp; ads into one working view.</p></a>'; $a='<a class="card" href="snowflake-more-than-dashboard.html">'; if(strpos($i,$a)!==false){$i=str_replace($a,$card."\n".$a,$i); echo 'index inserted ';}else echo 'index anchor missing ';}else echo 'index exists ';
file_put_contents($root.'/index.html',$i);
$f=$root.'/'.$slug.'.html'; $c=file_get_contents($f);
if(strpos($c,'article-shell{')===false){$css='<style>.article-shell{max-width:860px;margin:0 auto;padding:32px 20px 64px}.article-card h1{font-size:42px;line-height:1.12}.article-hero{width:100%;height:auto;border-radius:18px}.article-dek{font-size:20px;line-height:1.55}.article-body p{font-size:18px;line-height:1.65}.article-cta{margin-top:40px;padding:24px;border:1px solid #d7e3f4;border-radius:18px}footer{padding:24px 20px;text-align:center}</style>'; $c=str_replace('</head>',$css.'</head>',$c); echo 'css added ';}
if(strpos($c,'<footer')===false){$c=str_replace('</body>','<footer>ModelTweaking · Independent resource · Not affiliated with Meta · © 2026</footer></body>',$c); echo 'footer added ';}
file_put_contents($f,$c); echo 'done';
