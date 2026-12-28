<?php
header('Content-Type: text/plain; charset=utf-8');
foreach(array('articles.html','index.html') as $f){ $c=file_get_contents($f); $n=0; foreach(array('claude-discipline-office.html','remote-agents-cant-write.html') as $s){ $p=strpos($c,$s); if($p!==false){ $seg=substr($c,$p,400); $seg2=str_replace('December 24, 2026','December 23, 2026',$seg); if($seg2!=$seg){ $c=substr_replace($c,$seg2,$p,strlen($seg)); $n=$n+1; } } } echo $f; echo ' reverted='; echo $n; echo ' '; if($n>0){ file_put_contents($f,$c); } }
echo 'DONE';
