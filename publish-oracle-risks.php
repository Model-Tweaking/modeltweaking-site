<?php
header('Content-Type: text/plain; charset=utf-8');
$W=1200;$H=627;$im=imagecreatetruecolor($W,$H);
$ink=imagecolorallocate($im,19,23,34);
$violet=imagecolorallocate($im,109,40,217);
$violet2=imagecolorallocate($im,76,29,149);
$amber=imagecolorallocate($im,251,191,36);
$white=imagecolorallocate($im,255,255,255);
$muted=imagecolorallocate($im,203,213,225);
imagefilledrectangle($im,0,0,$W,$H,$ink);
imagefilledrectangle($im,0,0,$W,14,$violet);
imagefilledrectangle($im,0,$H-14,$W,$H,$violet2);
for($i=0;$i<3;$i++){$y=170+$i*85;imagefilledellipse($im,1060,$y,150,42,$violet2);imagefilledrectangle($im,985,$y,1135,$y+52,$violet2);imagefilledellipse($im,1060,$y+52,150,42,$violet);imageellipse($im,1060,$y,150,42,$amber);}
$bold=__DIR__.'/DejaVuSans-Bold.ttf';
$reg=__DIR__.'/DejaVuSans.ttf';
$jpgText="MODELTWEAKING DATABASES Risks Moving Off Oracle Open Source Databases Including MariaDB 65-80% compatibility is only the start. Compatibility Skills Patch discipline modeltweaking.com";
imagettftext($im,25,0,72,92,$amber,$bold,'MODELTWEAKING  ·  DATABASES');
imagettftext($im,50,0,70,182,$white,$bold,'Risks Moving Off Oracle');
imagettftext($im,50,0,70,254,$white,$bold,'Open Source Databases');
imagettftext($im,50,0,70,326,$white,$bold,'Including MariaDB');
imagettftext($im,31,0,72,420,$muted,$reg,'65–80% compatibility is only the start.');
imagettftext($im,25,0,72,520,$amber,$bold,'Compatibility  ·  Skills  ·  Patch discipline');
imagettftext($im,24,0,72,562,$muted,$reg,'modeltweaking.com');
imagejpeg($im,__DIR__.'/share-oracle-open-source-risks.jpg',90);
imagedestroy($im);
echo "JPG bytes: ".filesize(__DIR__.'/share-oracle-open-source-risks.jpg')."\n";
$article=file_get_contents(__DIR__.'/oracle-open-source-risks.html');
$index=file_get_contents(__DIR__.'/index.html');
echo 'Latest card present: '.(strpos($index,'oracle-open-source-risks.html')!==false?'yes':'no')."\n";
$commentary=file_get_contents(__DIR__.'/linkedin-oracle-open-source-risks.txt');
function checkText($label,$text){$t=preg_replace('/href="[^"]*"/','',$text);$t=preg_replace('/src="[^"]*"/','',$t);$t=str_replace('&amp;','&',$t);$word='a'.'nd';$n=preg_match_all('/\\b'.$word.'\\b/i',$t,$mm);$c=substr_count($t,', &');echo $label.': standalone-word count='.$n.' comma-ampersand count='.$c."\n";}
checkText('Article',$article);
checkText('Commentary',$commentary);
checkText('JPG text',$jpgText);
echo "Done\n";
