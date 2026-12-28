<?php
header('Content-Type: text/plain; charset=utf-8');
$h=file_get_contents('index.html');
echo 'has_main='.(strpos($h,'<main')!==false?'Y':'N').' has_header='.(strpos($h,'<header')!==false?'Y':'N').' has_footer='.(strpos($h,'<footer')!==false?'Y':'N')."\n";
$a=strpos($h,'<section id="articles"'); $b=strpos($h,'</section>',$a);
$seg=substr($h,$a,$b-$a);
echo "== ARTICLES SECTION RAW ==\n";
echo htmlspecialchars($seg)."\n";
echo "== SECTION FILES ==\n";
$files=['stop-living-in-five-dashboards.html','mariadb-wartime.html','free-database-liability.html','hardest-hire.html','shadow-it.html','copilot-rogue.html','methodology.html','muse-enterprise-transition.html','muse-uses-salesforce.html','muse-at-work.html','windows-pcs-muse-ready.html','muse-followup-never-slips.html','nokia-mariadb-bet.html','oracle-open-source-risks.html'];
foreach($files as $f){$c=file_get_contents($f); preg_match('/<title>(.*?)<\/title>/s',$c,$t); preg_match_all('/<img[^>]+src="([^"]+)"/',$c,$im); echo "$f TITLE=".trim($t[1])." IMGS=".implode(',', $im[1])."\n";}
