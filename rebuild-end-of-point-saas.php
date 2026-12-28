<?php
header('Content-Type: text/plain; charset=utf-8');
error_reporting(E_ALL);ini_set('display_errors',1);
$title='The End of Point SaaS: How Meta Muse Replaces Tools Like SurveyMonkey';
$desc='SurveyMonkey is a perfect example of a tool that no longer needs to exist as a separate product.';
$t=file_get_contents('ai-killing-ad-spend.html');
$cur=file_get_contents('end-of-point-saas.html');
$b1=strpos($cur,'</figure>')+9;$b2=strpos($cur,'</main>');$body=substr($cur,$b1,$b2-$b1);
$pre=substr($t,0,strpos($t,'<h1>'));
$pre=str_replace(array('AI Is Killing Ad Spend as We Know It &amp; Meta Knows It','AI Is Killing Ad Spend as We Know It & Meta Knows It','ai-killing-ad-spend.html','share-ai-killing-ad-spend.jpg','hero-ai-killing-ad-spend.jpg'),array($title,$title,'end-of-point-saas.html','share-end-of-point-saas.jpg','hero-end-of-point-saas.jpg'),$pre);
$pre=preg_replace('#(<meta name="description" content=")[^"]*(")#','$1'.$desc.'$2',$pre);
$pre=preg_replace('#(<meta property="og:description" content=")[^"]*(")#','$1'.$desc.'$2',$pre);
$pre=preg_replace('#(<meta name="twitter:description" content=")[^"]*(")#','$1'.$desc.'$2',$pre);
$h1end=strpos($t,'</h1>')+5;$imgpos=strpos($t,'<img',$h1end);$figpos=strpos($t,'<figure',$h1end);
$herostart=($figpos!==false&&$figpos<$imgpos)?$figpos:$imgpos;
$byline=trim(substr($t,$h1end,$herostart-$h1end));
if($herostart===$figpos){$heroend=strpos($t,'</figure>',$herostart)+9;}else{$heroend=strpos($t,'>',$imgpos)+1;}
$hero=substr($t,$herostart,$heroend-$herostart);
$hero=preg_replace('#src="[^"]*"#','src="hero-end-of-point-saas.jpg"',$hero);
$hero=preg_replace('#alt="[^"]*"#','alt="The End of Point SaaS. SurveyMonkey is the example. ModelTweaking.com"',$hero);
$p=strpos($t,'All articles');$start=strrpos(substr($t,0,$p),'<');$tail=substr($t,$start);
$html=$pre.'<h1>'.$title.'</h1>'."\n".$byline."\n".$hero."\n".$body.$tail;
echo 'byline '.$byline."\nhero ".$hero."\nbodylen ".strlen($body)."\nold ".substr_count($html,'ai-killing')."\n";
echo 'article '.file_put_contents('end-of-point-saas.html',$html)."\nDONE\n";
