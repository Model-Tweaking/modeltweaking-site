<?php
$font=__DIR__.'/DejaVuSans-Bold.ttf';
$gd=gd_info();
echo 'font='.file_exists($font).' freetype='.(isset($gd['FreeType Support'])?$gd['FreeType Support']:'?').' '; 
$im=imagecreatetruecolor(1200,630);
$bg=imagecolorallocate($im,11,42,74); $acc=imagecolorallocate($im,46,155,255); $w=imagecolorallocate($im,255,255,255); $lg=imagecolorallocate($im,180,205,230);
imagefill($im,0,0,$bg); imagefilledrectangle($im,80,150,200,162,$acc);
$r1=imagettftext($im,62,0,80,260,$w,$font,"Meta's Real");
$r2=imagettftext($im,62,0,80,340,$w,$font,'AI Strategy');
$r3=imagettftext($im,34,0,80,440,$lg,$font,'Give away the models.');
$r4=imagettftext($im,34,0,80,495,$lg,$font,'Own the business relationship.');
$r5=imagettftext($im,26,0,80,580,$acc,$font,'ModelTweaking');
echo 'ttf='.(is_array($r1)?'ok':'fail').' '; 
if(!is_array($r1)){
  imagestring($im,5,80,240,"Meta's Real AI Strategy",$w);
  imagestring($im,5,80,300,'Give away the models.', $lg);
  imagestring($im,5,80,330,'Own the business relationship.', $lg);
  imagestring($im,5,80,380,'ModelTweaking',$acc);
}
imagejpeg($im,'hero-meta-real-ai-strategy.jpg',88);
imagejpeg($im,'share-meta-real-ai-strategy.jpg',88);
imagedestroy($im);
echo 'hero='.filesize('hero-meta-real-ai-strategy.jpg').' share='.filesize('share-meta-real-ai-strategy.jpg');
