<?php
error_reporting(E_ALL); ini_set('display_errors',1);
$slug='muse-saas-displacement-evaluator.html';
$r=file_get_contents('reading.html');
$r=preg_replace('/<article class="card"><a href="'.preg_quote($slug,'/').'".*?<\/article>/s','',$r,1,$removed);
$card='<article class="card"><a href="'.$slug.'"><img src="hero-muse-saas-displacement.jpg" alt="Muse SaaS displacement evaluator scorecard"><span>Dec 21, 2026</span><h3>Muse SaaS Displacement Evaluator: 30 Tools Scored</h3><p>Near-term opportunity is not replacing Salesforce, Workday or SAP. It is replacing smaller $10–$50 per user monthly browser tools used for repetitive tasks.</p></a></article>';
$p=strpos($r,'From ModelTweaking</h2>');$q=strpos($r,'<article',$p);$r=substr($r,0,$q).$card.substr($r,$q);
file_put_contents('reading.html',$r);
$a=file_get_contents($slug);
if(strpos($a,'displacement-css2')===false){$a=str_replace('</head>','<style id="displacement-css2">.article p{color:#e8eef7}.article .eyebrow{color:#7dd3fc}</style></head>',$a);file_put_contents($slug,$a);}
echo "removed=$removed reading=".substr_count($r,$slug).' DONE';
?>
