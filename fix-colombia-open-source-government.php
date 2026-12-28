<?php
$title='Colombia Is Building a Digital Government on Open Source';
$desc='Colombia is investing in connected government.';
// article style
$a=file_get_contents('colombia-open-source-government.html');
if(strpos($a,'.site-header{')===false){$style='<style>body{margin:0;font-family:Arial,Helvetica,sans-serif;color:#111;line-height:1.65}.site-header{background:#111827;color:#fff;padding:18px 24px;display:flex;justify-content:space-between}.site-header a{color:#fff;text-decoration:none;font-weight:bold;margin-left:16px}.site-header .brand{margin-left:0}.article{max-width:860px;margin:0 auto;padding:32px 20px 56px}.article h1{font-size:42px;line-height:1.15}.article h2{margin-top:36px}.date{color:#555}.hero{width:100%;height:auto;border-radius:12px;margin:20px 0}</style>';$a=str_replace('<link rel="stylesheet" href="styles.css">',$style,$a);file_put_contents('colombia-open-source-government.html',$a);echo "style ";}
// homepage clone first Latest card (ai-killing)
$index=file_get_contents('index.html');
if(strpos($index,'colombia-open-source-government.html')===false){
 if(preg_match('/<a[^>]*href="ai-killing-ad-spend\.html"[^>]*>.*?<\/a>/s',$index,$m)){
  $card=$m[0];
  $card=str_replace('ai-killing-ad-spend.html','colombia-open-source-government.html',$card);
  $card=preg_replace('/src="[^"]*"/','src="hero-colombia-open-source.jpg"',$card,1);
  $card=preg_replace('/alt="[^"]*"/','alt="'.$title.'"',$card,1);
  $card=preg_replace('/>\s*AI Is Killing[^<]*</','>'.$title.'<',$card,1);
  $card=preg_replace('/Posted[^<]*/','Posted December 22, 2026 - '.$desc,$card,1);
  $index=str_replace($m[0],$card.$m[0],$index);
  file_put_contents('index.html',$index);echo "index ";
 } else echo "index-no-match ";
}
// reading clone amazon card, insert before every occurrence (page duplicates list)
$reading=file_get_contents('reading.html');<?php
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

if(strpos($reading,'colombia-open-source-government.html')===false){
 if(preg_match_all('/<article class="reading-card"><a href="amazon-agent-toll-booth\.html">.*?<\/article>/s',$reading,$ms)){
  foreach(array_unique($ms[0]) as $orig){
   $card=$orig;
   $card=str_replace('amazon-agent-toll-booth.html','colombia-open-source-government.html',$card);
   $card=preg_replace('/src="[^"]*"/','src="hero-colombia-open-source.jpg"',$card,1);
   $card=preg_replace('/alt="[^"]*"/','alt="'.$title.'"',$card,1);
   $card=preg_replace('/(<h3[^>]*>)[^<]*(<\/h3>)/','$1'.$title.'$2',$card,1);
   $card=str_replace('Amazon Built a Toll Booth for AI Agents',$title,$card);
   $card=preg_replace('/Amazon did not open[^<]*/',$desc,$card,1);
   $reading=str_replace($orig,$card.$orig,$reading);
  }
  file_put_contents('reading.html',$reading);echo "reading ";
 } else echo "reading-no-match ";
}
echo 'fixed colombia';
?>
