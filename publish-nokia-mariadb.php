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
$jpgText="MODELTWEAKING TELECOM Nokia's MariaDB Bet Open source security is earned in operations. Transparency SBOM Accountability modeltweaking.com";
imagettftext($im,25,0,72,92,$amber,$bold,'MODELTWEAKING  ·  TELECOM');
imagettftext($im,64,0,70,205,$white,$bold,"Nokia's MariaDB Bet");
imagettftext($im,34,0,72,305,$muted,$reg,'Open source security is earned');
imagettftext($im,34,0,72,358,$muted,$reg,'in operations.');
imagettftext($im,25,0,72,520,$amber,$bold,'Transparency  ·  SBOM  ·  Accountability');
imagettftext($im,24,0,72,562,$muted,$reg,'modeltweaking.com');
imagejpeg($im,__DIR__.'/share-nokia-mariadb-bet.jpg',90);
imagedestroy($im);
echo "JPG bytes: ".filesize(__DIR__.'/share-nokia-mariadb-bet.jpg')."\n";
$article=file_get_contents(__DIR__.'/nokia-mariadb-bet.html');
echo 'Intro occurrences: '.substr_count($article,'Telecom networks cannot treat databases as back-office plumbing.')."\n";
$index=file_get_contents(__DIR__.'/index.html');
$card='<a class="hero-article" href="nokia-mariadb-bet.html"><img src="share-nokia-mariadb-bet.jpg" alt="Nokia MariaDB Bet graphic"><span><strong>Nokia\'s MariaDB Bet</strong><small>Posted Dec 20, 2026 · Containerized MariaDB, transparency, SBOM discipline &amp; patch accountability</small></span></a>' . "\n";
if(strpos($index,'nokia-mariadb-bet.html')===false){
$marker="<h2>Latest articles</h2>\n";$pos=strpos($index,$marker);
if($pos===false){echo "Latest marker NOT FOUND\n";exit;}
$index=substr_replace($index,$marker.$card,$pos,strlen($marker));
$count=preg_match_all('/<a class="hero-article".*?<\/a>\n/s',$index,$m,PREG_OFFSET_CAPTURE);
echo "Hero cards after insert: $count\n";
if($count>7){$last=$m[0][$count-1];$index=substr_replace($index,'',$last[1],strlen($last[0]));echo "Oldest hero card removed\n";}
file_put_contents(__DIR__.'/index.html',$index);echo "Latest card inserted\n";
}else{echo "Latest card already present\n";}
$commentary=<<<TXT
New on ModelTweaking: Nokia's MariaDB Bet

Telecom networks cannot treat databases as back-office plumbing. Nokia placed containerized MariaDB inside cloud-native network functions, close to 5G service delivery.

Open source brings transparency, never automatic safety. Public advisories help defenders & attackers alike. Advantage goes to operators with inventory, staging, rollback & rehearsed upgrades.

An SBOM for every image, signed provenance & a clear patch owner turn transparency into operations. Cost matters, yet people, tooling, response capacity & exit options belong in the ledger.

Bottom line: copy Nokia's discipline before copying Nokia's database choice.

Read: https://modeltweaking.com/nokia-mariadb-bet.html

#Nokia #MariaDB #Telecom #OpenSource #SBOM #CyberSecurity
TXT;
file_put_contents(__DIR__.'/linkedin-nokia-mariadb-bet.txt',$commentary."\n");
echo "Commentary bytes: ".strlen($commentary)."\n";
function checkText($label,$text){$t=preg_replace('/href="[^"]*"/','',$text);$t=preg_replace('/src="[^"]*"/','',$t);$t=str_replace('&amp;','&',$t);$word='a'.'nd';$n=preg_match_all('/\\b'.$word.'\\b/i',$t,$mm);$c=substr_count($t,', &');echo $label.': standalone-word count='.$n.' comma-ampersand count='.$c."\n";}
checkText('Article',$article);
checkText('Latest card',$card);
checkText('Commentary',$commentary);
checkText('JPG text',$jpgText);
echo "Done\n";
