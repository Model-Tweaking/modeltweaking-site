<?php
header('Content-Type: text/plain; charset=utf-8');
$bold=__DIR__.'/DejaVuSans-Bold.ttf';
$reg=__DIR__.'/DejaVuSans.ttf';
echo 'bold exists='.file_exists($bold).' reg exists='.file_exists($reg)."\n";
$im=imagecreatetruecolor(1200,630);
$bg=imagecolorallocate($im,15,42,74); $fg=imagecolorallocate($im,255,255,255); $ac=imagecolorallocate($im,245,179,1);
imagefilledrectangle($im,0,0,1200,630,$bg);
imagefilledrectangle($im,0,500,1200,508,$ac);
$r1=imagettftext($im,72,0,70,180,$fg,$bold,'FAKE NEWS');
$r2=imagettftext($im,36,0,70,280,$fg,$reg,'Local AI email assistant');
$r3=imagettftext($im,28,0,70,350,$fg,$reg,'What the post leaves out');
$r4=imagettftext($im,24,0,70,570,$fg,$reg,'ModelTweaking');
echo 'r1='; var_export($r1); echo "\n";
echo 'r2='; var_export($r2); echo "\n";
echo 'r3='; var_export($r3); echo "\n";
echo 'r4='; var_export($r4); echo "\n";
if($r1===false){imagestring($im,5,70,150,'FAKE NEWS',$fg); imagestring($im,5,70,220,'Local AI email assistant',$fg);}
imagejpeg($im,'hero-fake-news-email-assistant.jpg',90);
copy('hero-fake-news-email-assistant.jpg','share-fake-news-email-assistant.jpg');
imagedestroy($im);
echo 'size='.filesize('hero-fake-news-email-assistant.jpg')."\n";
