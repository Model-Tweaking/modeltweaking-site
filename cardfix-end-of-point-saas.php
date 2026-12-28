<?php
header('Content-Type: text/plain; charset=utf-8');
$title='The End of Point SaaS: How Meta Muse Replaces Tools Like SurveyMonkey';
$bak=file_get_contents('index-backup-20261221-before-end-of-point-saas.html');
$s=strpos($bak,'<a class="hero-article" href="ai-killing-ad-spend.html">');$e=strpos($bak,'</a>',$s)+4;$card=substr($bak,$s,$e-$s);
echo 'clone '.$card."\n";
$card=str_replace(array('ai-killing-ad-spend.html','hero-ai-killing-ad-spend.jpg','AI Is Killing Ad Spend hero image','AI Is Killing Ad Spend as We Know It &amp; Meta Knows It','AI Is Killing Ad Spend as We Know It & Meta Knows It','Advertising was built on one assumption: a person is looking.'),array('end-of-point-saas.html','hero-end-of-point-saas.jpg','The End of Point SaaS hero image',$title,$title,'SurveyMonkey is the example.'),$card);
$index=file_get_contents('index.html');
$s=strpos($index,'<a class="hero-article" href="end-of-point-saas.html">');if($s!==false){$e=strpos($index,'</a>',$s)+4;$index=substr($index,0,$s).substr($index,$e);}
$anchor='<h2>Latest articles</h2>';$index=str_replace($anchor,$anchor."\n".$card,$index,$n);
echo 'index '.$n.' '.file_put_contents('index.html',$index)."\n";
foreach(array('index.html','reading.html','sitemap.xml','end-of-point-saas.html') as $f){$c=file_get_contents($f);echo $f.' slug='.substr_count($c,'end-of-point-saas').' share='.substr_count($c,'share-end-of-point-saas.jpg').' hero='.substr_count($c,'hero-end-of-point-saas.jpg')."\n";}
echo "DONE\n";
