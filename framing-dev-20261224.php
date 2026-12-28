<?php
header('Content-Type: text/plain; charset=utf-8');
$f = 'developers.html';
$c = file_get_contents($f);
$pairs = [
['Products &amp; hosted workflows', 'Expert &amp; hosted workflows'],
['nothing ships without approval', 'nothing goes out without approval'],
['human review before anything ships', 'human review before any expert output goes out'],
];
foreach ($pairs as $i => $pr) {
$n = substr_count($c, $pr[0]);
echo 'pair ' . $i . ' count=' . $n . "\n";
$c = str_replace($pr[0], $pr[1], $c);
}
file_put_contents($f, $c);
echo 'saved bytes=' . strlen($c) . "\n";
echo 'after ships=' . substr_count($c, 'ships') . ' shipping=' . substr_count($c, 'shipping') . ' launch=' . substr_count($c, 'launch') . ' dollar=' . substr_count($c, '$') . ' Build=' . substr_count($c, 'Build') . ' ReplaceSaaS=' . substr_count($c, 'Replace SaaS') . "\n";
echo 'lede=' . (strpos($c, 'You already know your craft.') !== false ? 'yes' : 'no') . ' newsection=' . (strpos($c, 'Experts, amplified') !== false ? 'yes' : 'no') . "\n";
