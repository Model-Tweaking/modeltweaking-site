<?php
$f='muse-saas-replacements.html';
$h=file_get_contents($f);
$css='body{background:#070b16;color:#e8ecf5;margin:0;font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,sans-serif}.site-header{display:flex;justify-content:space-between;align-items:center;gap:24px;padding:18px 32px;border-bottom:1px solid rgba(255,255,255,.08)}.brand{color:#fff;font-weight:800;text-decoration:none;font-size:1.35rem}.brand span{color:#7c5cff}.site-header nav{display:flex;gap:20px;align-items:center;flex-wrap:wrap}.site-header nav a{color:#dbe2f0;text-decoration:none}.site-header nav a.btn{background:#6d4aff;color:#fff;padding:12px 20px;border-radius:999px;font-weight:700}.kicker{color:#8b6cff;letter-spacing:.14em;font-weight:800}.article-wrap a{color:#9d8cff}footer{max-width:820px;margin:0 auto;padding:24px;opacity:.75}';
if(strpos($h,'#070b16')===false){$h=str_replace('</style>',$css.'</style>',$h);file_put_contents($f,$h);echo "fixed\n";}else{echo "already fixed\n";}
?>