<?php
$title='Colombia Is Building a Digital Government on Open Source';$desc='Colombia is investing in connected government.';
$index=file_get_contents('index.html');
if(preg_match('/<a[^>]*href="colombia-open-source-government\.html"[^>]*>.*?<\/a>/s',$index,$m)&&preg_match('/<a[^>]*href="amazon-agent-toll-booth\.html"[^>]*>.*?<\/a>/s',$index,$am)){
 if(strpos($index,$m[0])>strpos($index,$am[0])){$index=str_replace($m[0],'',$index);$index=str_replace($am[0],$m[0].$am[0],$index);file_put_contents('index.html',$index);echo "moved ";}
}
$reading=file_get_contents('reading.html');
if(strpos($reading,'colombia-open-source-government.html')===false){
 if(preg_match_all('/<a[^>]*href="amazon-agent-toll-booth\.html"[^>]*>.*?<\/a>/s',$reading,$ms)){
  foreach(array_unique($ms[0]) as $orig){$card=$orig;$card=str_replace('amazon-agent-toll-booth.html','colombia-open-source-government.html',$card);$card=preg_replace('/src="[^"]*"/','src="hero-colombia-open-source.jpg"',$card,1);$card=preg_replace('/alt="[^"]*"/','alt="'.$title.'"',$card,1);$card=str_replace('Amazon Built a Toll Booth for AI Agents',$title,$card);$card=preg_replace('/Amazon did not open[^<]*/',$desc,$card,1);$reading=str_replace($orig,$card.$orig,$reading);}
  file_put_contents('reading.html',$reading);echo "reading ";
 } else echo "reading-no-match ";
}
echo 'fixed2';?>
