<?php
$root=__DIR__; $i=file_get_contents($root.'/index.html');
$old='<a class="card" href="muse-new-business-connectors.html"><img src="hero-muse-new-business-connectors.jpg" alt="Muse new business connectors" width="1200" height="630"><span>December 22, 2026</span><h3>Muse Just Plugged Into Your Business Stack</h3><p>Seven new Muse connectors bring leads, support, payroll, finance, social &amp; ads into one working view.</p></a>';
$new='<a class="card" href="muse-new-business-connectors.html"><img src="hero-muse-new-business-connectors.jpg" alt="Muse new business connectors" width="1200" height="630"><div><span>December 22, 2026</span><h3>Muse Just Plugged Into Your Business Stack</h3></div></a>';
if(strpos($i,$old)!==false){$i=str_replace($old,$new,$i); echo 'card fixed ';}else echo 'old card missing ';
file_put_contents($root.'/index.html',$i);
$p=strpos($i,'jpmorgan-25-agents'); echo htmlspecialchars(substr($i,$p-200,400));
echo ' done';
