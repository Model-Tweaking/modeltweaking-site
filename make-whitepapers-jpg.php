<?php
function getfont($name){
 $local=__DIR__.'/'.$name;
 if(file_exists($local)&&filesize($local)>10000)return $local;
 $urls=array('https://cdn.jsdelivr.net/npm/dejavu-fonts-ttf@2.37.3/ttf/'.$name,'https://raw.githubusercontent.com/dejavu-fonts/dejavu-fonts/main/ttf/'.$name,'https://cdn.jsdelivr.net/gh/dejavu-fonts/dejavu-fonts@main/ttf/'.$name);
 $ctx=stream_context_create(array('http'=>array('timeout'=>12,'header'=>"User-Agent: Mozilla/5.0\r\n")));
 foreach($urls as $u){$d=@file_get_contents($u,false,$ctx);if($d&&strlen($d)>10000&&(substr($d,0,4)==="\x00\x01\x00\x00"||substr($d,0,4)==='OTTO'||substr($d,0,4)==='true')){if(@file_put_contents($local,$d))return $local;$t=sys_get_temp_dir().'/'.$name;if(@file_put_contents($t,$d))return $t;}}
 return null;
}
$bold=getfont('DejaVuSans-Bold.ttf');
$reg=getfont('DejaVuSans.ttf');
if($reg===null)$reg=$bold;
$im=imagecreatetruecolor(1200,627);
$bg=imagecolorallocate($im,14,17,32);
imagefill($im,0,0,$bg);
$white=imagecolorallocate($im,255,255,255);
$gray=imagecolorallocate($im,190,196,220);
$purple=imagecolorallocate($im,167,139,250);
$orange=imagecolorallocate($im,255,138,76);
$card=imagecolorallocate($im,26,31,58);
for($i=0;$i<1200;$i++){$c=imagecolorallocate($im,139+intval(116*$i/1200),92+intval(46*$i/1200),246-intval(170*$i/1200));imageline($im,$i,0,$i,10,$c);}
function txt($im,$size,$x,$y,$color,$s,$font){if($font){imagettftext($im,$size,0,$x,$y,$color,$font,$s);}else{imagestring($im,5,$x,$y-15,$s,$color);}}
txt($im,22,70,92,$orange,'MODELTWEAKING  -  NEW WHITEPAPERS',$bold);
txt($im,68,68,178,$white,'Two whitepapers.',$bold);
txt($im,40,70,238,$purple,'Small business & enterprise.',$bold);
imagefilledrectangle($im,70,292,562,492,$card);
imagefilledrectangle($im,638,292,1130,492,$card);
imagefilledrectangle($im,70,292,562,300,$orange);
imagefilledrectangle($im,638,292,1130,300,$purple);
txt($im,20,98,348,$orange,'SMALL BUSINESS',$bold);
txt($im,25,98,398,$white,'Your Team, Supervising',$bold);
txt($im,25,98,444,$white,'Not Copy-and-Pasting',$bold);
txt($im,20,666,348,$purple,'ENTERPRISE',$bold);
txt($im,29,666,398,$white,'On-Premise',$bold);
txt($im,29,666,444,$white,'Superintelligence',$bold);
txt($im,21,70,562,$white,'modeltweaking.com/#whitepapers',$bold);
txt($im,15,645,562,$gray,'Human directs. AI does legwork. Human verifies.',$reg);
imagejpeg($im,__DIR__.'/share-whitepapers.jpg',92);
header('Content-Type: image/jpeg');
imagejpeg($im,null,92);
imagedestroy($im);
