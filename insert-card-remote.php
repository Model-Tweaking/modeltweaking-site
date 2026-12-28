<?php
$index=file_get_contents(__DIR__.'/index.html');
if(strpos($index,'remote-agents-cant-write.html')===false){
$card='<a href="remote-agents-cant-write.html" style="display:flex;gap:14px;align-items:center;padding:14px 0;border-bottom:1px solid #e5e7eb;text-decoration:none;color:inherit;"><img src="hero-remote-agents-cant-write.jpg" alt="" style="width:72px;height:52px;object-fit:cover;border-radius:8px;flex:none;"><span><span style="display:block;font-size:13px;color:#6b7280;">December 23, 2026</span><strong>Remote Runs AI Agents That Can\'t Write</strong></span></a>';
$anchor='<h2>Latest articles</h2>';
$pos=strpos($index,$anchor);
if($pos!==false){$index=substr_replace($index,$anchor.$card,$pos,strlen($anchor));file_put_contents(__DIR__.'/index.html',$index);echo 'index inserted ';}else{echo 'index anchor missing ';}
}else{echo 'index already ';}
$reading=file_get_contents(__DIR__.'/reading.html');
if(strpos($reading,'remote-agents-cant-write.html')===false){
$card='<a href="remote-agents-cant-write.html" style="display:flex;gap:14px;align-items:center;padding:14px 0;border-bottom:1px solid #e5e7eb;text-decoration:none;color:inherit;"><img src="hero-remote-agents-cant-write.jpg" alt="" style="width:72px;height:52px;object-fit:cover;border-radius:8px;flex:none;"><span><span style="display:block;font-size:13px;color:#6b7280;">December 23, 2026</span><strong>Remote Runs AI Agents That Can\'t Write</strong></span></a>';
$done=false;
foreach(array('meta-enterprise-desai.html','meta-real-productivity.html','muse-hardware-week.html') as $target){$p=strpos($reading,$target);if($p!==false){$a=strrpos(substr($reading,0,$p),'<a ');if($a!==false){$reading=substr_replace($reading,$card,$a,0);file_put_contents(__DIR__.'/reading.html',$reading);echo 'reading inserted ';$done=true;break;}}}
if(!$done){echo 'reading anchor missing ';}
}else{echo 'reading already ';}
echo 'done';
