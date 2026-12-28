<?php
header('Content-Type: text/plain; charset=utf-8');
$f = __DIR__ . '/developers.html';
$html = file_get_contents($f);
$html = str_replace('Check current Meta pricing in docs; check current Meta pricing in docs.', 'Check current Meta pricing in docs.', $html, $n);
echo "sam_duplicate_fixed: $n\n";
echo 'Dollar signs: ' . substr_count($html, '$') . "\n";
file_put_contents($f, $html);
echo 'Wrote developers.html, bytes: ' . strlen($html) . "\n";
foreach (explode("\n", $html) as $line) { if (stripos($line, 'SAM segmentation') !== false) echo trim($line) . "\n"; }
echo "DONE\n";
