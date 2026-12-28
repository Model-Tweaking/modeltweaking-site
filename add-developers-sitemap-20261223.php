<?php
$f='sitemap.xml'; $s=file_get_contents($f);
if(strpos($s,'developers.html')!==false){echo 'ALREADY THERE'; exit;}
$entry="<url><loc>https://modeltweaking.com/developers.html</loc><lastmod>2026-12-23</lastmod><changefreq>monthly</changefreq><priority>0.8</priority></url>\n";
if(strpos($s,'</urlset>')===false){echo 'NO URLSET'; exit;}
$s=str_replace('</urlset>', $entry.'</urlset>', $s);
file_put_contents($f,$s);
echo 'SITEMAP OK '.strlen($s);
