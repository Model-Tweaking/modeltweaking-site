<?php
header('Content-Type: text/plain; charset=utf-8');
$run=isset($_GET['run'])&&$_GET['run']==='1';
$f='muse-m365-field-guide.html'; $c=file_get_contents($f);
$marker='first-of-type';
echo 'hasContrastOverride='. (strpos($c,$marker)!==false?'Y':'N')."\n";
if(strpos($c,$marker)!==false){ echo "ALREADY APPLIED\n"; exit; }
$style="<style>\n/* Standard site header on this guide: restore the dark header background from styles.css, which this guide's own white .site-header rule overrides. Scoped to the first header in the body so the guide's own hero header keeps its white design. */\nbody > header.site-header:first-of-type { background: var(--ink, #0f172a) !important; }\n</style>\n";
if(!$run){ echo "DRY-RUN: would insert override style before </head>\n"; exit; }
$bak='muse-m365-field-guide-backup-20261223-before-m365-contrast.html';
if(!file_exists($bak)) file_put_contents($bak,$c);
$c=str_replace('</head>',$style.'</head>',$c);
file_put_contents($f,$c);
echo 'WROTE contrast override. new size='.strlen($c)."\n";
