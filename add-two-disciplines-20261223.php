<?php
$html=file_get_contents('index.html');
if(strpos($html,'Two disciplines, one quarterback')!==false){echo 'ALREADY PRESENT';exit;}
$anchor='<section class="section" id="large-business"';
if(strpos($html,$anchor)===false){echo 'ERROR anchor not found';exit;}
$frag=file_get_contents('two-disciplines-fragment.html');
if($frag===false){echo 'ERROR fragment missing';exit;}
file_put_contents('index.html-backup-20261223-before-two-disciplines',$html);
$html=str_replace($anchor,$frag.$anchor,$html,$c);
file_put_contents('index.html',$html);
echo 'INSERTED count='.$c.' size='.strlen($html);
