<?php
header('Content-Type: text/plain; charset=utf-8');
$bold=__DIR__.'/DejaVuSans-Bold.ttf';
$reg=__DIR__.'/DejaVuSans.ttf';
function C($im,$r,$g,$b){return imagecolorallocate($im,$r,$g,$b);}
function CA($im,$r,$g,$b,$a){return imagecolorallocatealpha($im,$r,$g,$b,$a);}
function bg($im,$W,$H,$t,$b){
 for($y=0;$y<$H;$y++){$f=$y/$H;$r=$t[0]+($b[0]-$t[0])*$f;$g=$t[1]+($b[1]-$t[1])*$f;$bl=$t[2]+($b[2]-$t[2])*$f;imageline($im,0,$y,$W,$y,C($im,$r,$g,$bl));}
 $dot=CA($im,255,255,255,112);
 for($x=60;$x<$W;$x+=80){for($y=60;$y<$H;$y+=80){imagefilledellipse($im,$x,$y,4,4,$dot);}}
}
function cyl($im,$x,$y,$w,$h,$body,$top,$edge){
 imagefilledellipse($im,$x,$y+$h,$w,$w*0.28,$body);
 imagefilledrectangle($im,$x-$w/2,$y,$x+$w/2,$y+$h,$body);
 imagefilledellipse($im,$x,$y,$w,$w*0.28,$top);
 imageellipse($im,$x,$y,$w,$w*0.28,$edge);
 imagesetthickness($im,3);imageline($im,$x-$w/2,$y,$x-$w/2,$y+$h,$edge);imageline($im,$x+$w/2,$y,$x+$w/2,$y+$h,$edge);
 imagearc($im,$x,$y+$h,$w,$w*0.28,0,180,$edge);
 imagearc($im,$x,$y+$h*0.38,$w,$w*0.28,0,180,$edge);
 imagearc($im,$x,$y+$h*0.68,$w,$w*0.28,0,180,$edge);
 imagesetthickness($im,1);
}
function textC($im,$size,$x,$y,$color,$font,$s){$bb=imagettfbbox($size,0,$font,$s);$w=$bb[2]-$bb[0];imagettftext($im,$size,0,$x-$w/2,$y,$color,$font,$s);}
function rbox($im,$x1,$y1,$x2,$y2,$fill,$edge){imagefilledrectangle($im,$x1,$y1,$x2,$y2,$fill);imagesetthickness($im,3);imagerectangle($im,$x1,$y1,$x2,$y2,$edge);imagesetthickness($im,1);}
function shield($im,$x,$y,$s,$fill,$edge,$font){
 $pts=array($x,$y-$s,$x+$s*0.8,$y-$s*0.65,$x+$s*0.8,$y+$s*0.25,$x,$y+$s,$x-$s*0.8,$y+$s*0.25,$x-$s*0.8,$y-$s*0.65);
 imagefilledpolygon($im,$pts,6,$fill);imagesetthickness($im,4);imagepolygon($im,$pts,6,$edge);imagesetthickness($im,1);
 textC($im,$s*0.9,$x,$y+$s*0.38,C($im,255,255,255),$font,'!');
}

// ---------- Oracle hero: migration across a gap ----------
$W=1600;$H=900;$im=imagecreatetruecolor($W,$H);
bg($im,$W,$H,array(16,19,31),array(35,18,58));
$white=C($im,255,255,255);$muted=C($im,203,213,225);$amber=C($im,251,191,36);$red=C($im,185,28,28);$redD=C($im,127,29,29);$violet=C($im,109,40,217);$violetD=C($im,76,29,149);$teal=C($im,13,148,136);$blue=C($im,37,99,235);$ink=C($im,15,23,42);
// glow
imagefilledellipse($im,1280,430,760,620,CA($im,109,40,217,105));
imagefilledellipse($im,300,450,640,620,CA($im,185,28,28,112));
// ground platforms with a gap
imagefilledpolygon($im,array(0,760,560,760,470,900,0,900),4,C($im,30,27,48));
imagefilledpolygon($im,array(1040,760,1600,760,1600,900,1130,900),4,C($im,30,27,48));
imagesetthickness($im,5);imageline($im,0,760,560,760,$amber);imageline($im,1040,760,1600,760,$teal);imagesetthickness($im,1);
// legacy Oracle cylinder, cracked
cyl($im,300,270,360,430,$redD,$red,$amber);
textC($im,46,300,500,$white,$bold,'ORACLE');
textC($im,24,300,545,$muted,$reg,'legacy estate');
imagesetthickness($im,5);
$cr=array(array(390,300),array(350,380),array(410,450),array(355,540),array(405,640));
for($i=0;$i<count($cr)-1;$i++){imageline($im,$cr[$i][0],$cr[$i][1],$cr[$i+1][0],$cr[$i+1][1],$amber);}
imagesetthickness($im,1);
// warning triangle
imagefilledpolygon($im,array(545,250,610,365,480,365),3,$amber);
textC($im,58,545,350,$ink,$bold,'!');
// stepping stones across the gap
$stones=array(array(610,700),array(730,650),array(850,690),array(960,640));
foreach($stones as $s){imagefilledellipse($im,$s[0],$s[1],150,42,C($im,51,65,85));imageellipse($im,$s[0],$s[1],150,42,$muted);}
// dashed migration arrow
imagesetthickness($im,7);
for($i=0;$i<9;$i++){$x=560+$i*58;$y=560-sin($i/8*3.14159)*120;imageline($im,$x,$y,$x+34,$y-8,$amber);}
imagefilledpolygon($im,array(1085,545,1025,520,1040,585),3,$amber);
imagesetthickness($im,1);
// compatibility gauge
imagesetthickness($im,20);imagearc($im,800,360,330,330,180,360,C($im,51,65,85));imagearc($im,800,360,330,330,180,315,$amber);imagesetthickness($im,1);
textC($im,54,800,375,$white,$bold,'65–80%');
textC($im,25,800,420,$muted,$reg,'compatibility');
// open source cluster
cyl($im,1065,430,200,250,C($im,30,64,175),$blue,$muted);textC($im,20,1065,575,$white,$bold,'PostgreSQL');
cyl($im,1510,430,180,250,C($im,15,118,110),$teal,$muted);textC($im,24,1510,575,$white,$bold,'MySQL');
cyl($im,1290,330,330,380,$violetD,$violet,$amber);textC($im,42,1290,545,$white,$bold,'MariaDB');textC($im,23,1290,588,$muted,$reg,'open source');
shield($im,1455,170,62,$violet,$amber,$bold);
// caption
imagettftext($im,27,0,64,852,$amber,$bold,'Compatibility  ·  Skills  ·  Patch discipline');
textC($im,24,1430,852,$muted,$reg,'ModelTweaking');
imagejpeg($im,__DIR__.'/hero-oracle-open-source-risks.jpg',92);imagedestroy($im);
$sz=getimagesize(__DIR__.'/hero-oracle-open-source-risks.jpg');
echo 'Oracle hero: '.$sz[0].'x'.$sz[1].' bytes='.filesize(__DIR__.'/hero-oracle-open-source-risks.jpg')."\n";

// ---------- Nokia hero: tower, containers, SBOM ----------
$im=imagecreatetruecolor($W,$H);
bg($im,$W,$H,array(8,20,38),array(18,42,74));
$cyan=C($im,34,211,238);$green=C($im,52,211,153);$panel=C($im,15,34,61);
imagefilledellipse($im,360,360,760,700,CA($im,34,211,238,112));
imagefilledellipse($im,1180,560,900,640,CA($im,109,40,217,108));
// ground
imagefilledrectangle($im,0,790,$W,$H,C($im,10,25,47));imagesetthickness($im,4);imageline($im,0,790,$W,790,$cyan);imagesetthickness($im,1);
// tower
imagesetthickness($im,9);
imageline($im,360,150,250,790,$muted);imageline($im,360,150,470,790,$muted);imageline($im,300,470,420,470,$muted);
imagesetthickness($im,5);
imageline($im,275,650,445,650,$muted);imageline($im,300,470,445,650,$cyan);imageline($im,420,470,275,650,$cyan);
imageline($im,330,310,390,310,$muted);imageline($im,330,310,420,470,$cyan);imageline($im,390,310,300,470,$cyan);
imagesetthickness($im,1);
imagefilledellipse($im,360,140,54,54,$amber);imageellipse($im,360,140,54,54,$white);
// signal arcs
imagesetthickness($im,8);
foreach(array(130,215,300) as $r){imagearc($im,360,140,$r*2,$r*2,300,25,$cyan);imagearc($im,360,140,$r*2,$r*2,155,240,$cyan);}
imagesetthickness($im,1);
imagefilledellipse($im,655,120,104,104,$violet);imageellipse($im,655,120,104,104,$white);textC($im,42,655,138,$white,$bold,'5G');
textC($im,40,360,845,$white,$bold,'NOKIA');
// mesh nodes
$nodes=array(array(760,210),array(930,150),array(760,330),array(1010,285),array(620,430));
imagesetthickness($im,3);
foreach($nodes as $n){imageline($im,655,120,$n[0],$n[1],CA($im,34,211,238,55));}
imagesetthickness($im,1);
foreach($nodes as $n){imagefilledellipse($im,$n[0],$n[1],26,26,$cyan);imageellipse($im,$n[0],$n[1],26,26,$white);}
// SBOM checklist panel
rbox($im,1140,95,1535,355,$panel,$cyan);
imagettftext($im,34,0,1180,155,$white,$bold,'SBOM');
$rows=array('components','versions','provenance','vulnerabilities');
for($i=0;$i<4;$i++){$y=205+$i*42;imagesetthickness($im,5);imageline($im,1185,$y-8,1198,$y+4,$green);imageline($im,1198,$y+4,1222,$y-20,$green);imagesetthickness($im,1);imagettftext($im,25,0,1245,$y,$muted,$reg,$rows[$i]);}
// container pods with MariaDB cylinders
$pods=array(array(660,470),array(985,470),array(1310,470));
foreach($pods as $p){
 rbox($im,$p[0]-145,$p[1]-35,$p[0]+145,$p[1]+255,$panel,$cyan);
 imagefilledrectangle($im,$p[0]-145,$p[1]-35,$p[0]+145,$p[1]+12,C($im,14,116,144));
 imagefilledellipse($im,$p[0]-105,$p[1]-12,20,20,$green);
 imagettftext($im,22,0,$p[0]-75,$p[1]-3,$white,$bold,'container');
 cyl($im,$p[0],$p[1]+55,150,130,$violetD,$violet,$amber);
 textC($im,27,$p[0],$p[1]+235,$white,$bold,'MariaDB');
}
shield($im,1490,805,52,$violet,$amber,$bold);
imagettftext($im,27,0,560,862,$amber,$bold,'Transparency  ·  SBOM  ·  Accountability');
imagejpeg($im,__DIR__.'/hero-nokia-mariadb-bet.jpg',92);imagedestroy($im);
$sz=getimagesize(__DIR__.'/hero-nokia-mariadb-bet.jpg');
echo 'Nokia hero: '.$sz[0].'x'.$sz[1].' bytes='.filesize(__DIR__.'/hero-nokia-mariadb-bet.jpg')."\n";

// ---------- Embed heroes into both articles ----------
function embedHero($file,$img,$alt){
 $html=file_get_contents(__DIR__.'/'.$file);
 if(strpos($html,'class="hero-figure"')!==false){echo $file.": hero already embedded\n";return $html;}
 $fig='<figure class="hero-figure" style="margin:28px 0 32px;"><img src="'.$img.'" alt="'.$alt.'" width="1600" height="900" style="display:block;width:100%;height:auto;border-radius:18px;"></figure>' . "\n";
 $marker='<p class="lede">';
 $pos=strpos($html,$marker);
 if($pos===false){echo $file.": lede marker NOT FOUND\n";return $html;}
 $html=substr_replace($html,$fig,$pos,0);
 file_put_contents(__DIR__.'/'.$file,$html);
 echo $file.": hero embedded\n";
 return $html;
}
$oracle=embedHero('oracle-open-source-risks.html','hero-oracle-open-source-risks.jpg','Illustration of a migration path from a legacy Oracle database toward open source database clusters, with a compatibility gauge');
$nokia=embedHero('nokia-mariadb-bet.html','hero-nokia-mariadb-bet.jpg','Illustration of a telecom tower linked to containerized MariaDB clusters, with a security checklist');
function checkText($label,$text){$t=preg_replace('/href="[^"]*"/','',$text);$t=preg_replace('/src="[^"]*"/','',$t);$t=str_replace('&amp;','&',$t);$word='a'.'nd';$n=preg_match_all('/\\b'.$word.'\\b/i',$t,$mm);$c=substr_count($t,', &');echo $label.': standalone-word count='.$n.' comma-ampersand count='.$c."\n";}
checkText('Oracle article',$oracle);
checkText('Nokia article',$nokia);
echo "Done\n";
