<?php
header('Content-Type: text/plain; charset=utf-8');
$files=['claude-discipline-office.html','colombia-open-source-government.html','muse-at-work.html','muse-saas-displacement-evaluator.html','muse-three-phase-playbook.html','muse-uses-salesforce.html','remote-agents-cant-write.html','when-your-daughter-wont-talk.html'];
foreach($files as $f){
 $c=file_get_contents($f);
 preg_match_all('/<style[^>]*>(.*?)<\/style>/is',$c,$m);
 $css=implode("\n",$m[1]);
 $has=function($s) use($css){ return strpos($css,$s)!==false?'Y':'N'; };
 echo "$f | styleTags=".count($m[0])." .site-header=".$has('.site-header')." .site-footer=".$has('.site-footer')." .wrap=".$has('.wrap')." .nav-row=".$has('.nav-row')." .wordmark=".$has('.wordmark')." nav a=".$has('nav a')."\n";
}
