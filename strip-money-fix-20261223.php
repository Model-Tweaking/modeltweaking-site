<?php
header('Content-Type: text/plain; charset=utf-8');
$f = __DIR__ . '/developers.html';
$html = file_get_contents($f);
$log = [];
$html = str_replace('</strong>check current Meta pricing in docs', '</strong>Check current Meta pricing in docs', $html, $n); $log['capitalize_after_strong'] = $n;
$html = str_replace('Check current Meta pricing in docs; Check current Meta pricing in docs.', 'Check current Meta pricing in docs.', $html, $n); $log['sam_duplicate'] = $n;
foreach (['Starter','Pro','Max'] as $p) {
  $html = str_replace('<strong>'.$p.':</strong>Check current Meta pricing in docs.</li>', '<strong>'.$p.':</strong>Check current Meta pricing in docs for the per-user monthly price.</li>', $html, $n); $log['code_'.$p] = $n;
}
$html = str_replace('<strong>Enterprise:</strong>Check current Meta pricing in docs.</li>', '<strong>Enterprise:</strong>Check current Meta pricing in docs for the per-user monthly price, with enterprise controls.</li>', $html, $n); $log['code_enterprise'] = $n;
$html = preg_replace('/Rates[^<]*?Confirm current rates[^<]*/', 'Check current Meta pricing in docs.', $html, -1, $n); $log['rates_plans_source_line'] = $n;
$html = preg_replace('/Rates[^<]*?as listed[^<]*/', 'Check current Meta pricing in docs.', $html, -1, $n); $log['rates_as_listed'] = $n;
foreach ($log as $k=>$v) echo "$k: $v\n";
echo 'Dollar signs: ' . substr_count($html, '$') . "\n";
echo 'Rates-as-listed present: ' . (strpos($html, 'as listed') !== false ? 'YES' : 'no') . "\n";
echo 'Lowercase check after strong: ' . (strpos($html, '</strong>check current') !== false ? 'YES' : 'no') . "\n";
file_put_contents($f, $html);
echo 'Wrote developers.html, bytes: ' . strlen($html) . "\n";
foreach (explode("\n", $html) as $line) {
  if (strpos($line, 'Check current Meta pricing') !== false || strpos($line, 'Starter') !== false || strpos($line, 'Enterprise:') !== false || strpos($line, 'Image generation') !== false || strpos($line, 'SAM segmentation') !== false) echo trim($line) . "\n";
}
echo "DONE\n";
