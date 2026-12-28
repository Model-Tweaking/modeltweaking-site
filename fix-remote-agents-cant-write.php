<?php
$home=file_get_contents(__DIR__.'/index.html');
if(strpos($home,'remote-agents-cant-write.html')===false){$card="<a class=\"latest-card\" href=\"remote-agents-cant-write.html\"><img src=\"hero-remote-agents-cant-write.jpg\" alt=\"\" loading=\"lazy\"><div><span class=\"latest-date\">December 23, 2026</span><h3>Remote Runs AI Agents That Can't Write</h3><p>Read-only agents. Human keeps the final click.</p></div></a>\n";$home=str_replace('<div class="latest-grid">',"<div class=\"latest-grid\">\n".$card,$home);file_put_contents(__DIR__.'/index.html',$home);echo 'home ';}
$reading=file_get_contents(__DIR__.'/reading.html');
if(strpos($reading,'remote-agents-cant-write.html')===false){$card="<a class=\"reading-card\" href=\"remote-agents-cant-write.html\"><img src=\"hero-remote-agents-cant-write.jpg\" alt=\"\" loading=\"lazy\"><div><span class=\"reading-date\">December 23, 2026</span><h3>Remote Runs AI Agents That Can't Write</h3><p>Read-only agents. Human keeps the final click.</p></div></a>\n";$reading=str_replace('<div class="reading-grid">',"<div class=\"reading-grid\">\n".$card,$reading);file_put_contents(__DIR__.'/reading.html',$reading);echo 'reading ';}
$map=file_get_contents(__DIR__.'/sitemap.xml');
if(strpos($map,'remote-agents-cant-write.html')===false){$entry="  <url><loc>https://modeltweaking.com/remote-agents-cant-write.html</loc><lastmod>2026-12-23</lastmod></url>\n";$map=str_replace('</urlset>',$entry.'</urlset>',$map);file_put_contents(__DIR__.'/sitemap.xml',$map);echo 'sitemap ';}
echo 'done';
