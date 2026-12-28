<?php
$W=1200; $H=630; $im=imagecreatetruecolor($W,$H);
$navy=imagecolorallocate($im,11,18,32); $yellow=imagecolorallocate($im,245,197,66); $white=imagecolorallocate($im,255,255,255); $grey=imagecolorallocate($im,180,190,205);
imagefilledrectangle($im,0,0,$W,$H,$navy);
imagefilledrectangle($im,0,0,$W,8,$yellow);
imagefilledrectangle($im,0,$H-8,$W,$H,$yellow);
$bold=__DIR__.'/DejaVuSans-Bold.ttf'; $reg=__DIR__.'/DejaVuSans.ttf';
imagettftext($im,26,0,70,95,$yellow,$bold,'MODELTWEAKING');
imagettftext($im,58,0,70,195,$white,$bold,'Meta Real AI Strategy');
imagettftext($im,44,0,70,280,$yellow,$bold,'Give Away the Models,');
imagettftext($im,44,0,70,340,$yellow,$bold,'Own the Business');
imagettftext($im,44,0,70,400,$yellow,$bold,'Relationship');
imagettftext($im,24,0,70,500,$grey,$reg,'Distribution, not benchmarks | December 23, 2026');
imagejpeg($im,__DIR__.'/hero-meta-real-ai-strategy.jpg',88);
copy(__DIR__.'/hero-meta-real-ai-strategy.jpg',__DIR__.'/share-meta-real-ai-strategy.jpg');
imagedestroy($im);
echo 'hero done';
$f=__DIR__.'/meta-real-ai-strategy.html'; $html=file_get_contents($f);
if (strpos($html,'Business messaging')===false) {
$section='<h2>What Grok adds: business messaging, local and private, on-device</h2><p><strong>Business messaging is a moat.</strong> WhatsApp, Messenger and Instagram are where customers already ask questions, place orders and complain. An agent that answers there owns the conversation, not just the model. That is a moat a bigger cloud model cannot copy on its own.</p><p><strong>Local, private, on-device inference is a moat, too.</strong> Models that run locally keep sensitive business and customer data private, respond fast and keep working when the connection does not. For businesses that cannot or will not send sensitive data to the cloud, that privacy and control is the point, not a detail.</p><p><strong>Giving away models is not crazy, and it is not charity.</strong> It is distribution: the model spreads, the relationship stays. But a small business should not copy Meta. It does not have billions of users. Learn the principle, not the playbook: own the customer relationship, meet customers where they already are, and let the agent be the interface.</p><p>A winning business AI, in that light, knows the business, acts across its tools, remembers the customer, and keeps private data private.</p>';
$anchor='<h2>What a small business should do</h2>';
$html=str_replace($anchor,$section.$anchor,$html);
file_put_contents($f,$html);
echo ' Grok section inserted';
} else { echo ' Grok section already present'; }
