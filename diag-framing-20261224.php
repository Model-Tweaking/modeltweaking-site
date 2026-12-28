<?php
header('Content-Type: text/plain; charset=utf-8');
$c = file_get_contents('developers.html');
$keys = ['shipping', 'Pick Direct', 'replace many', 'human verification', 'builder', 'Build', ' and ', ', &amp;', '— &amp;', 'launch', 'product', 'ship'];
foreach ($keys as $k) {
echo '==KEY==' . $k . "==\n";
$o = 0; $n = 0;
while (($p = strpos($c, $k, $o)) !== false && $n < 6) {
$s = max(0, $p - 160);
echo substr($c, $s, 340) . "\n---\n";
$o = $p + strlen($k); $n++;
}
}
