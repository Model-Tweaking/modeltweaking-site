<?php
// Hero for Meta's Real AI Strategy - ModelTweaking site style: dark navy, yellow accent.
$W=1200; $H=630; $im=imagecreatetruecolor($W,$H);
$navy=imagecolorallocate($im,11,18,32); $navy2=imagecolorallocate($im,16,28,52); $yellow=imagecolorallocate($im,245,197,66); $white=imagecolorallocate($im,255,255,255); $grey=imagecolorallocate($im,180,190,205);
imagefilledrectangle($im,0,0,$W,$H,$navy);
imagefilledrectangle($im,0,0,$W,8,$yellow);
imagefilledrectangle($im,0,$H-8,$W,$H,$yellow);
$bold=__DIR__.'/DejaVuSans-Bold.ttf'; $reg=__DIR__.'/DejaVuSans.ttf';
imagettftext($im,22,$bold,0,0,0,0,0,0);
// small eyebrow
imagettftext($im,26,$bold,70,90,$yellow,'MODELTWEAKING');
imagettftext($im,58,$bold,70,190,$white,"Meta's Real");
imagettftext($im,58,$bold,70,265,$white,'AI Strategy');
imagettftext($im,44,$bold,70,350,$yellow,'Give Away the Models,');
imagettftext($im,44,$bold,70,410,$yellow,'Own the Business');
imagettftext($im,44,$bold,70,470,$yellow,'Relationship');
imagettftext($im,24,$reg,70,550,$grey,'Distribution, not benchmarks  |  December 23, 2026');
imagejpeg($im,__DIR__.'/hero-meta-real-ai-strategy.jpg',88);
copy(__DIR__.'/hero-meta-real-ai-strategy.jpg',__DIR__.'/share-meta-real-ai-strategy.jpg');
imagedestroy($im);
echo 'hero-meta-real-ai-strategy.jpg '.filesize(__DIR__.'/hero-meta-real-ai-strategy.jpg').' bytes; share copy '.filesize(__DIR__.'/share-meta-real-ai-strategy.jpg').' bytes';
<?php
// Hero for Meta's Real AI Strategy - ModelTweaking site style: dark navy, yellow accent.
$W=1200; $H=630; $im=imagecreatetruecolor($W,$H);
$navy=imagecolorallocate($im,11,18,32); $navy2=imagecolorallocate($im,16,28,52); $yellow=imagecolorallocate($im,245,197,66); $white=imagecolorallocate($im,255,255,255); $grey=imagecolorallocate($im,180,190,205);
imagefilledrectangle($im,0,0,$W,$H,$navy);
imagefilledrectangle($im,0,0,$W,8,$yellow);
imagefilledrectangle($im,0,$H-8,$W,$H,$yellow);
$bold=__DIR__.'/DejaVuSans-Bold.ttf'; $reg=__DIR__.'/DejaVuSans.ttf';
imagettftext($im,22,$bold,0,0,0,0,0,0);
// small eyebrow
imagettftext($im,26,$bold,70,90,$yellow,'MODELTWEAKING');
imagettftext($im,58,$bold,70,190,$white,"Meta's Real");
imagettftext($im,58,$bold,70,265,$white,'AI Strategy');
imagettftext($im,44,$bold,70,350,$yellow,'Give Away the Models,');
imagettftext($im,44,$bold,70,410,$yellow,'Own the Business');
imagettftext($im,44,$bold,70,470,$yellow,'Relationship');
imagettftext($im,24,$reg,70,550,$grey,'Distribution, not benchmarks  |  December 23, 2026');
imagejpeg($im,__DIR__.'/hero-meta-real-ai-strategy.jpg',88);
copy(__DIR__.'/hero-meta-real-ai-strategy.jpg',__DIR__.'/share-meta-real-ai-strategy.jpg');
imagedestroy($im);
echo 'hero-meta-real-ai-strategy.jpg '.filesize(__DIR__.'/hero-meta-real-ai-strategy.jpg').' bytes; share copy '.filesize(__DIR__.'/share-meta-real-ai-strategy.jpg').' bytes';
