<?php
header('Content-Type: text/plain; charset=utf-8');
$title='The End of Point SaaS: How Meta Muse Replaces Tools Like SurveyMonkey';
$desc='SurveyMonkey is a perfect example of a tool that no longer needs to exist as a separate product.';
$t=file_get_contents('ai-killing-ad-spend.html');
$cur=file_get_contents('end-of-point-saas.html');
preg_match('/<\/figure>\s*(.*?)<\/main>/s',$cur,$m);$body=$m[1];
$pre=substr($t,0,strpos($t,'<h1>'));
$pre=str_replace(['AI Is Killing Ad Spend as We Know It &amp; Meta Knows It','AI Is Killing Ad Spend as We Know It & Meta Knows It','ai-killing-ad-spend.html','share-ai-killing-ad-spend.jpg','hero-ai-killing-ad-spend.jpg'],[$title,$title,'end-of-point-saas.html','share-end-of-point-saas.jpg','hero-end-of-point-saas.jpg'],$pre);
$pre=preg_replace('/(<meta name="description" content=")[^"]*(")/','${1}'.$desc.'${2}',$pre);
$pre=preg_replace('/(<meta property="og:description" content=")[^"]*(")/','${1}'.$desc.'${2}',$pre);
$pre=preg_replace('/(<meta name="twitter:description" content=")[^"]*(")/','${1}'.$desc.'${2}',$pre);
$pre=preg_replace('/"description"\s*:\s*"[^"]*"/','"description": "'.$desc.'"',$pre);
preg_match('/<h1>.*?(<p[^>]*>December 21, 2026<\/p>)/s',$t,$bm);$byline=$bm[1];
preg_match('/(<figure[^>]*>\s*<img[^>]*>\s*<\/figure>|<img[^>]*>)/s',substr($t,strpos($t,'December 21, 2026')),$im);$hero=$im[1];
$hero=preg_replace('/src="[^"]*"/','src="hero-end-of-point-saas.jpg"',$hero);
$hero=preg_replace('/alt="[^"]*"/','alt="The End of Point SaaS. SurveyMonkey is the example. ModelTweaking.com"',$hero);
$p=strpos($t,'All articles');$start=strrpos(substr($t,0,$p),'<');$tail=substr($t,$start);
$html=$pre.'<h1>'.$title.'</h1>' . "\n" . $byline . "\n" . $hero . "\n" . $body . $tail;
echo 'byline '.$byline."\nhero ".$hero."\ntail ".substr($tail,0,200)."\n";
echo 'oldslug '.substr_count($html,'ai-killing')."\n";
echo 'article '.file_put_contents('end-of-point-saas.html',$html)."\nDONE\n";
<?php
header('Content-Type: text/plain; charset=utf-8');
$slug='end-of-point-saas.html';
$index=file_get_contents('index.html');if(strpos($index,$slug)===false){if(!file_exists('index-backup-20261221-before-end-of-point-saas.html'))copy('index.html','index-backup-20261221-before-end-of-point-saas.html');$card='<a class="hero-article" href="end-of-point-saas.html"><img src="hero-end-of-point-saas.jpg" alt="The End of Point SaaS hero image"><span><strong>The End of Point SaaS: How Meta Muse Replaces Tools Like SurveyMonkey</strong><small>Posted December 21, 2026 - SurveyMonkey is the example.</small></span></a>';$anchor='<h2>Latest articles</h2>';$index=str_replace($anchor,$anchor."\n".$card,$index,$n);echo "indexfix $n ".file_put_contents('index.html',$index)."\n";}else echo "index already\n";
$reading=file_get_contents('reading.html');if(strpos($reading,$slug)===false){if(!file_exists('reading-backup-20261221-before-end-of-point-saas.html'))copy('reading.html','reading-backup-20261221-before-end-of-point-saas.html');$card='<article class="card"><h3>The End of Point SaaS: How Meta Muse Replaces Tools Like SurveyMonkey</h3><p class="byline">Posted December 21, 2026</p><p>SurveyMonkey is a perfect example of a tool that no longer needs to exist as a separate product.</p><p><a href="end-of-point-saas.html">Read the article</a></p></article>';$anchor='<div class="cards"><article class="card"><h3>AI Is Killing Ad Spend';$reading=str_replace($anchor,'<div class="cards">'.$card.'<article class="card"><h3>AI Is Killing Ad Spend',$reading,$n);echo "readingfix $n ".file_put_contents('reading.html',$reading)."\n";}else echo "reading already\n";
echo "FIXDONE\n";
