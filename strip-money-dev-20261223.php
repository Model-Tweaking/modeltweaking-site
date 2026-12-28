<?php
// Strip ONLY money numbers from developers.html (per Chris correction Dec 23).
// Keep context sizes (256K/1M), model versions, and all other numeric specs.
header('Content-Type: text/plain; charset=utf-8');
$f = __DIR__ . '/developers.html';
$bak = __DIR__ . '/developers-backup-20261223-before-money-clean.html';
if (!file_exists($bak)) { copy($f, $bak); echo "Backup: $bak\n"; } else { echo "Backup already exists, not overwritten.\n"; }
$html = file_get_contents($f);
$before = substr_count($html, '$');
echo "Dollar signs before: $before\n";
$log = [];
$html = preg_replace('/Rates below are per 1M tokens unless noted\. Check current Meta docs before quoting a rate\./', 'Check current Meta pricing in docs before quoting a rate.', $html, -1, $n); $log['model_detail_intro'] = $n;
$html = preg_replace('/ Input \$[0-9][0-9.,]*, cached(?: input)? \$[0-9][0-9.,]*, output \$[0-9][0-9.,]*/', ' Check current Meta pricing in docs for input, cached input and output rates.', $html, -1, $n); $log['model_token_rates'] = $n;
$html = preg_replace('/<li><strong>(Image generation|Video generation|Transcription|Realtime voice|SAM segmentation):<\/strong>\$[^<]+<\/li>/', '<li><strong>$1:</strong>Check current Meta pricing in docs.</li>', $html, -1, $n); $log['media_rates'] = $n;
$html = preg_replace('/<li><strong>(Starter|Pro|Max):<\/strong>\$[0-9][0-9.,]* per user per month\./', '<li><strong>$1:</strong>Check current Meta pricing in docs for the per-user monthly price.</li>', $html, -1, $n); $log['code_plans'] = $n;
$html = preg_replace('/<li><strong>Enterprise:<\/strong>\$[0-9][0-9.,]* per user per month, with enterprise controls\./', '<li><strong>Enterprise:</strong>Check current Meta pricing in docs for the per-user monthly price, with enterprise controls.</li>', $html, -1, $n); $log['code_enterprise'] = $n;
$html = preg_replace('/Rates&amp;plans as listed[^<]*/', 'Check current Meta pricing in docs.', $html, -1, $n); $log['rates_plans_source_line'] = $n;
$html = preg_replace('/\$[0-9][0-9.,]*(?: per [a-zA-Z0-9 ,]+)?/', 'check current Meta pricing in docs', $html, -1, $n); $log['safety_net_dollar_amounts'] = $n;
foreach ($log as $k=>$v) echo "$k: $v\n";
$after = substr_count($html, '$');
echo "Dollar signs after: $after\n";
file_put_contents($f, $html);
echo "Wrote developers.html, bytes: " . strlen($html) . "\n";
foreach (['256K context','1M context','Spark 1.3','Ember 1.1','Glimmer 1.5','SAM 3.1','SOC 2','ISO 27001'] as $keep) {
  echo "KEEP [" . $keep . "]: " . (strpos($html, $keep) !== false ? 'present' : 'MISSING') . "\n";
}
echo "DONE\n";
