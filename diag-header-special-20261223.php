<?php
header('Content-Type: text/plain; charset=utf-8');
$files=['muse-m365-field-guide.html','muse-network-use-case.html','when-your-daughter-wont-talk.html','two-disciplines-fragment.html','muse-saas-displacement-evaluator.html','colombia-open-source-government.html','meta-real-ai-strategy.html'];
foreach($files as $f){
 $c=file_get_contents($f);
 echo "=== $f ===\n";
 echo 'hasHtml='. (stripos($c,'<html')!==false?'Y':'N').' hasBody='. (stripos($c,'<body')!==false?'Y':'N').' siteHeader='.substr_count($c,'site-header').' siteFooter='.substr_count($c,'site-footer').' headerTags='.substr_count(strtolower($c),'<header').' footerTags='.substr_count(strtolower($c),'<footer')."\n";
 if(preg_match('/<header[^>]*>/i',$c,$m)) echo 'firstHeaderTag: '.$m[0]."\n";
 if(preg_match('/<footer[^>]*>/i',$c,$m)) echo 'firstFooterTag: '.$m[0]."\n";
 if(preg_match('/<header\b[^>]*>.*?<\/header>/is',$c,$m)) echo 'firstHeaderText: '.trim(preg_replace('/\s+/',' ',strip_tags(substr($m[0],0,600))))."\n";
 if(preg_match('/<footer\b[^>]*>.*?<\/footer>/is',$c,$m)) echo 'firstFooterText: '.trim(preg_replace('/\s+/',' ',strip_tags(substr($m[0],0,600))))."\n";
 $p=stripos($c,'<body'); if($p!==false) echo 'afterBody: '.trim(preg_replace('/\s+/',' ',strip_tags(substr($c,$p,400))))."\n";
}
