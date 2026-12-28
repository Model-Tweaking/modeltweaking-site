<?php
header('Content-Type: text/plain; charset=utf-8');
$f='index.html'; $b='index.html-backup-20261223-before-chat-chris';
$h=file_get_contents($f);
if(strpos($h,'chat-chris-float')!==false){echo "already applied\n"; exit;}
if(!file_exists($b)) copy($f,$b);
$contact='<section class="contact" id="contact"><div class="wrap"><p class="eyebrow">CONTACT CHRIS</p><h2>Ask Chris a question.</h2><p class="contact-sub">Questions welcome. If Chris does not know, Muse might.</p><p class="contact-links"><a href="mailto:chrisluckey@muse.ai?subject=Chat%20request%20ModelTweaking">Email Chris</a><a href="tel:+14153357529">Call 415-335-7529</a><a href="https://forms.gle/JvbtXJ3xvsUFLq3M9" target="_blank" rel="noopener">Newsletter signup</a></p></div></section>';
$h2=preg_replace('/<section class="contact" id="contact">.*?<\/section>/s', $contact, $h, 1, $n);
if($n!==1){echo "contact section not found count=$n\n"; exit;}
$float='<style>.contact-links{display:flex;flex-wrap:wrap;gap:12px;justify-content:center;margin-top:24px}.contact-links a{display:inline-block;padding:12px 20px;border:1px solid #0071e3;border-radius:999px;color:#0071e3;text-decoration:none;font-weight:600;background:#fff}.contact-links a:hover{background:#0071e3;color:#fff}.chat-chris-float{position:fixed;right:18px;bottom:18px;z-index:9999;max-width:min(340px,calc(100vw - 36px));box-sizing:border-box;background:#0071e3;color:#fff;text-decoration:none;border-radius:24px;padding:14px 20px;box-shadow:0 10px 30px rgba(0,0,0,.25);font-weight:700;line-height:1.25}.chat-chris-float span{display:block;font-weight:400;font-size:13px;margin-top:4px;opacity:.95}.chat-chris-float:hover,.chat-chris-float:focus{background:#005bb5;color:#fff}</style><a class="chat-chris-float" href="mailto:chrisluckey@muse.ai?subject=Chat%20request%20ModelTweaking">Ask Chris a question — chat<span>Questions welcome. If Chris does not know, Muse might.</span></a>';
$h2=str_replace('</body>', $float.'</body>', $h2);
file_put_contents($f,$h2);
foreach(['Ask Chris a question — chat','Questions welcome. If Chris does not know, Muse might.','mailto:chrisluckey@muse.ai?subject=Chat%20request%20ModelTweaking','tel:+14153357529','https://forms.gle/JvbtXJ3xvsUFLq3M9','Newsletter signup'] as $s) echo $s.': '.(strpos($h2,$s)!==false?'yes':'NO')."\n";
echo 'embedded form iframe: '.(strpos($h2,'docs.google.com/forms')!==false?'STILL PRESENT':'removed')."\n";
echo "backup: $b bytes=".filesize($b)." new=".strlen($h2)."\n";
