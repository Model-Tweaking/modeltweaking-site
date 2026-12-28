<?php
header('Content-Type: text/plain; charset=utf-8');
$run=isset($_GET['run'])&&$_GET['run']==='1';
$files=['claude-discipline-office.html','colombia-open-source-government.html','muse-at-work.html','muse-three-phase-playbook.html','muse-uses-salesforce.html','remote-agents-cant-write.html','when-your-daughter-wont-talk.html'];
$wrote=0;
foreach($files as $f){
 $c=file_get_contents($f);
 if(strpos($c,'styles.css')!==false){ echo "$f | SKIP already has styles.css\n"; continue; }
 $link='<link rel="stylesheet" href="styles.css">' . "\n";
 $where='none';
 if(strpos($c,'<style')!==false){ $new=str_replace('<style',$link.'<style',$c); $where='before first <style>'; }
 elseif(strpos($c,'</head>')!==false){ $new=str_replace('</head>',$link.'</head>',$c); $where='before </head>'; }
 else { echo "$f | SKIP no style/head\n"; continue; }
 echo "$f | would insert $where\n";
 if($run){ $bak=preg_replace('/\.html$/','-backup-20261223-before-styles-link.html',$f); if(!file_exists($bak)) file_put_contents($bak,$c); file_put_contents($f,$new); $wrote++; }
}
echo "WROTE=$wrote\n";
