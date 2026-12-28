<?php
header('Content-Type: text/plain; charset=utf-8');
$f='muse-enterprise-transition.html';
$bak='muse-enterprise-transition-backup-20261223-before-amp-fix.html';
$s=file_get_contents($f);
preg_match_all('/<script\b[^>]*>(.*?)<\/script>/s',$s,$sm);
$scriptAnd=0; foreach($sm[1] as $c){$scriptAnd+=substr_count($c,' and ');}
echo 'BEFORE raw bytes: '.strlen($s).' | raw " and ": '.substr_count($s,' and ').' | raw "&": '.substr_count($s,'&').' | " and " inside <script> (JSON-LD, not visible text): '.$scriptAnd."\n";
$parts=preg_split('/(<[^>]+>)/',$s,-1,PREG_SPLIT_DELIM_CAPTURE);
$inScript=false;$inStyle=false;$log=[];$counts=['comma-and'=>0,'emdash-and'=>0,'and'=>0,'comma-amp'=>0,'emdash-amp'=>0];
$out='';
foreach($parts as $tok){
 if($tok==='' ){continue;}
 if($tok[0]==='<'){
  if(preg_match('/^<\s*script\b/i',$tok))$inScript=true;
  if(preg_match('/^<\s*\/\s*script\b/i',$tok))$inScript=false;
  if(preg_match('/^<\s*style\b/i',$tok))$inStyle=true;
  if(preg_match('/^<\s*\/\s*style\b/i',$tok))$inStyle=false;
  $out.=$tok; continue;
 }
 if($inScript||$inStyle){$out.=$tok; continue;}
 $t=$tok;
 $steps=[[", and "," & ",'comma-and'],[" \u{2014} and "," & ",'emdash-and'],[" \u{2013} and "," & ",'emdash-and'],[", &"," &",'comma-amp'],[", &amp;"," &",'comma-amp'],[" \u{2014} &"," &",'emdash-amp'],[" \u{2014} &amp;"," &",'emdash-amp'],[" and "," & ",'and']];
 foreach($steps as $st){list($from,$to,$k)=$st; $c=substr_count($t,$from); if($c>0){preg_match_all('/.{0,45}'.preg_quote($from,'/').'.{0,45}/u',$t,$mm); foreach($mm[0] as $ctx){$log[]='['.$k.'] ...'.trim($ctx).'... => ...'.trim(str_replace($from,$to,$ctx)).'...';} $t=str_replace($from,$to,$t); $counts[$k]+=$c;}}
 if(preg_match('/^and /',$t)){$log[]='[and-start] ...'.trim(substr($t,0,90)).'...'; $t=preg_replace('/^and /','& ',$t); $counts['and']++;}
 if(preg_match('/ and$/',$t)){$log[]='[and-end] ...'.trim(substr($t,-90)).'...'; $t=preg_replace('/ and$/',' &',$t); $counts['and']++;}
 $out.=$t;
}
$vis=preg_replace('/<script\b[^>]*>.*?<\/script>/s','',$out);
$vis=preg_replace('/<style\b[^>]*>.*?<\/style>/s','',$vis);
$vis=strip_tags($vis);
$remAnd=substr_count($vis,' and '); $remCommaAmp=substr_count($vis,', &'); $remEmAmp=substr_count($vis,'\u{2014} &');
echo 'REPLACEMENTS: '.json_encode($counts).' | total: '.array_sum($counts)."\n";
echo 'AFTER visible text: " and " remaining: '.$remAnd.' | ", &" remaining: '.$remCommaAmp.' | "\u{2014} &" remaining: '.$remEmAmp.' | "&" in visible text: '.substr_count($vis,'&')."\n";
if(array_sum($counts)>0 && $remAnd===0 && $remCommaAmp===0 && $remEmAmp===0){copy($f,$bak); file_put_contents($f,$out); echo 'WROTE '.$f.' ('.strlen($out).' bytes). BACKUP: '.$bak."\n";} else {echo "NOT WRITTEN - check counts above.\n";}
echo "=== FIX LOG ===\n";
foreach($log as $i=>$l){echo ($i+1).'. '.$l."\n";}
echo 'LOG TOTAL: '.count($log)."\n";
