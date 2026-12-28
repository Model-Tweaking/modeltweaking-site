<?php
foreach(['index.html','reading.html'] as $f){
 $c=file_get_contents($f);
 echo $f.' len='.strlen($c).' slug='.(strpos($c,'meta-real-ai-strategy')===false?'NO':'YES').' latest-grid='.(strpos($c,'latest-grid')===false?'NO':'YES').' reading-grid='.(strpos($c,'reading-grid')===false?'NO':'YES').' '; 
 $p=strpos($c,'latest-grid'); if($p!==false){ echo 'GRIDCTX='.htmlspecialchars(substr($c,max(0,$p-80),400)).' '; }
 $q=strpos($c,'meta-enterprise-desai'); if($q!==false){ echo 'DESAICTX='.htmlspecialchars(substr($c,max(0,$q-200),600)).' '; }
 echo "\n";
}
