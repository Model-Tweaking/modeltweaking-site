<?php
if(defined('FIXAMP_RUN'))return;define('FIXAMP_RUN',1);
header('Content-Type: text/plain; charset=utf-8');
function fixseg($s,&$c){
 $st=[[', and ','comma_and'],['— and ','emdash_and'],['– and ','emdash_and'],[', &amp;','comma_amp'],[', &','comma_amp'],['— &amp;','emdash_amp'],['— &','emdash_amp'],['– &amp;','emdash_amp'],['– &','emdash_amp'],[' and ','and']];
 foreach($st as $p){$n=substr_count($s,$p[0]);if($n){$c[$p[1]]=($c[$p[1]]??0)+$n;$c['total']=($c['total']??0)+$n;$s=str_replace($p[0],' & ',$s);}}
 $n=substr_count($s,', & ');if($n){$c['comma_and']=($c['comma_and']??0)+$n;$c['total']+=$n;$s=str_replace(', & ',' & ',$s);}
 $n=substr_count($s,'— & ');if($n){$c['emdash_and']=($c['emdash_and']??0)+$n;$c['total']+=$n;$s=str_replace('— & ',' & ',$s);}
 $n=substr_count($s,'– & ');if($n){$c['emdash_and']=($c['emdash_and']??0)+$n;$c['total']+=$n;$s=str_replace('– & ',' & ',$s);}
 if(trim($s)==='and'){$c['and']=($c['and']??0)+1;$c['total']++;return '&';}
 if(strpos($s,'and ')===0){$c['edge']=($c['edge']??0)+1;$c['total']++;$s='& '.substr($s,4);}
 if(substr($s,-4)===' and'){$c['edge']=($c['edge']??0)+1;$c['total']++;$s=substr($s,0,-4).' &';}
 return $s;
}
function fixhtml($h,&$c,&$q){
 $toks=preg_split('/(<[^>]+>)/',$h,-1,PREG_SPLIT_DELIM_CAPTURE);$skip=false;$out='';
 foreach($toks as $t){
  if(preg_match('/^<\s*(script|style)\b/i',$t))$skip=true;
  if(preg_match('/^<\s*\/(script|style)\b/i',$t)){$skip=false;$out.=$t;continue;}
  if($skip||$t===''||$t[0]==='<'){$out.=$t;continue;}
  $parts=preg_split('/("[^"]*"|“[^”]*”)/',$t,-1,PREG_SPLIT_DELIM_CAPTURE);
  if($parts===false){$out.=$t;continue;}
  foreach($parts as $p){if($p==='')continue;$isq=($p[0]==='"')||(mb_substr($p,0,1)==='“');if($isq){$tmp=['total'=>0];fixseg($p,$tmp);foreach($tmp as $k=>$v)$q[$k]=($q[$k]??0)+$v;$out.=$p;}else{$out.=fixseg($p,$c);}}
 }
 return $out;
}
$fs=glob('*.html');sort($fs);$live=[];foreach($fs as $f){if(strpos($f,'backup')!==false)continue;if($f==='two-disciplines-fragment.html')continue;$live[]=$f;}
$gt=['total'=>0];$gq=['total'=>0];
foreach($live as $f){
 $raw=file_get_contents($f);$c=['total'=>0];$q=['total'=>0];$new=fixhtml($raw,$c,$q);
 if($c['total']>0){$bk=str_replace('.html','-backup-20261223-before-amp-fix-all.html',$f);if(!file_exists($bk))copy($f,$bk);file_put_contents($f,$new);echo $f.' | FIXED='.$c['total'].' '.json_encode($c).' | QUOTED-SKIPPED='.$q['total']."\n";}
 else echo $f.' | FIXED=0 | QUOTED-SKIPPED='.$q['total']."\n";
 $gt['total']+=$c['total'];foreach($c as $k=>$v)if($k!=='total')$gt[$k]=($gt[$k]??0)+$v;
 $gq['total']+=$q['total'];foreach($q as $k=>$v)if($k!=='total')$gq[$k]=($gq[$k]??0)+$v;
}
$f='two-disciplines-fragment.html';$raw=file_get_contents($f);$c=['total'=>0];$q=['total'=>0];$new=fixhtml($raw,$c,$q);
if($c['total']>0){$bk=str_replace('.html','-backup-20261223-before-amp-fix-all.html',$f);if(!file_exists($bk))copy($f,$bk);file_put_contents($f,$new);}
echo 'FRAGMENT '.$f.' | FIXED='.$c['total'].' '.json_encode($c).' | QUOTED-SKIPPED='.$q['total']."\n";
echo 'GRAND FIXED (live pages): '.$gt['total'].' '.json_encode($gt)."\nGRAND QUOTED-SKIPPED: ".$gq['total'].' '.json_encode($gq)."\n";
