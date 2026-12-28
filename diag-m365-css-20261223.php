<?php
header('Content-Type: text/plain; charset=utf-8');
$css=file_get_contents('styles.css');
echo "=== styles.css rules with site-header/wordmark/nav/wrap ===\n";
foreach(explode('}',$css) as $r){ if(stripos($r,'site-header')!==false||stripos($r,'wordmark')!==false||stripos($r,'nav')!==false||stripos($r,'.wrap')!==false) echo trim($r)."}\n\n"; }
$c=file_get_contents('muse-m365-field-guide.html');
preg_match('/<style[^>]*>(.*?)<\/style>/is',$c,$m);
echo "=== m365 inline style rules with header/wordmark/nav/a ===\n";
foreach(explode('}',$m[1]) as $r){ $t=trim($r); if(stripos($t,'header')!==false||stripos($t,'wordmark')!==false||stripos($t,'nav')!==false) echo $t."}\n\n"; }
echo "=== m365 link/style order in head ===\n";
$p=stripos($c,'</head>'); echo substr($c,0,$p)."\n";
