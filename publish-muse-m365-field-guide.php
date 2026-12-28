<?php error_reporting(E_ALL);ini_set('display_errors',1);
$slug='muse-m365-field-guide.html';
$title='Muse Enterprise on Microsoft 365 Field Guide';
$desc='Keep M365 as system of record. Meeting intelligence &amp; lightweight PM playbooks, copy-ready prompts, 30-day rollout.';
$old='<article class="card"><a href="'.$slug.'"><img src="hero-m365-field-guide.jpg" alt="Muse Enterprise on Microsoft 365 field guide scorecard"></a><p class="eyebrow">December 21, 2026</p><h3><a href="'.$slug.'">'.$title.'</a></h3><p>'.$desc.'</p></article>';
$new='<article class="card"><a href="'.$slug.'"><img src="hero-m365-field-guide.jpg" alt="Muse Enterprise on Microsoft 365 field guide scorecard"><p class="eyebrow">December 21, 2026</p><h3>'.$title.'</h3></a><p>'.$desc.'</p></article>';
$read=file_get_contents('reading.html');
$read=str_replace($old,'',$read);
$read=str_replace($new,'',$read);
$read2=preg_replace('/(<h2>From ModelTweaking<\/h2>)/','$1'.$new,$read,1,$n);
if($n==0){$read2=preg_replace('/(From ModelTweaking<\/h2>)/','$1'.$new,$read,1,$n);}
file_put_contents('reading.html',$read2);
echo "reading_move=$n slugpos=".strpos($read2,$slug)." frompos=".strpos($read2,'From ModelTweaking').' DONE4 ';
?>
<?php error_reporting(E_ALL);ini_set('display_errors',1);
$slug='muse-m365-field-guide.html';
$title='Muse Enterprise on Microsoft 365 Field Guide';
$desc='Keep M365 as system of record. Meeting intelligence &amp; lightweight PM playbooks, copy-ready prompts, 30-day rollout.';
$card='<a class="hero-article" href="'.$slug.'"><img src="hero-m365-field-guide.jpg" alt="Muse Enterprise on Microsoft 365 field guide scorecard"><span><strong>'.$title.'</strong><small>Posted December 21, 2026 - '.$desc.'</small></span></a>';
$idx=file_get_contents('index.html');
$idx=str_replace($card,'',$idx);
$idx2=preg_replace('/(LATEST ARTICLES<\/h2>)/','$1'.$card,$idx,1,$n);
if($n==0){$idx2=preg_replace('/(<h2[^>]*>Latest articles<\/h2>)/i','$1'.$card,$idx,1,$n);}
file_put_contents('index.html',$idx2);
echo "move_insert=$n slugpos=".strpos($idx2,$slug)." latestpos=".stripos($idx2,'LATEST ARTICLES')." hero_count=".substr_count($idx2,'hero-article')." first_hero=".strpos($idx2,'hero-article').' ';
echo 'CTX='.htmlspecialchars(substr($idx2,max(0,stripos($idx2,'LATEST ARTICLES')-200),500)).' ENDCTX ';
echo 'DONE3';
?>
<?php error_reporting(E_ALL);ini_set('display_errors',1);
$slug='muse-m365-field-guide.html';
$title='Muse Enterprise on Microsoft 365 Field Guide';
$desc='Keep M365 as system of record. Meeting intelligence &amp; lightweight PM playbooks, copy-ready prompts, 30-day rollout.';
$card='<a class="hero-article" href="'.$slug.'"><img src="hero-m365-field-guide.jpg" alt="Muse Enterprise on Microsoft 365 field guide scorecard"><span><strong>'.$title.'</strong><small>Posted December 21, 2026 - '.$desc.'</small></span></a>';
$idx=file_get_contents('index.html');
if(strpos($idx,$slug)===false){$idx2=preg_replace('/(<h2>Latest articles<\/h2>)/','$1'.$card,$idx,1,$n);if($n==0){$idx2=preg_replace('/<a class="hero-article"/',$card.'<a class="hero-article"',$idx,1,$n);}file_put_contents('index.html',$idx2);echo "index_insert=$n ";}else echo 'index_exists ';
echo 'reading_has='.(strpos(file_get_contents('reading.html'),$slug)!==false?'1':'0').' ';
echo 'sitemap_has='.(strpos(file_get_contents('sitemap.xml'),$slug)!==false?'1':'0').' ';
echo 'evaluator_has='.(strpos(file_get_contents('muse-saas-displacement-evaluator.html'),'Interactive companion: https://modeltweaking.com/muse-m365-field-guide.html')!==false?'1':'0').' ';
echo 'DONE';
?><?php error_reporting(E_ALL);ini_set('display_errors',1);
$slug='muse-m365-field-guide.html';
$title='Muse Enterprise on Microsoft 365 Field Guide';
$desc='Keep M365 as system of record. Meeting intelligence &amp; lightweight PM playbooks, copy-ready prompts, 30-day rollout.';
foreach(['index','reading','muse-saas-displacement-evaluator'] as $p){copy($p.'.html',$p.'-backup-20261221-before-muse-m365-field-guide.html');}
copy('sitemap.xml','sitemap-backup-20261221-before-muse-m365-field-guide.xml');
$card='<article class="hero-article"><a href="'.$slug.'"><img src="hero-m365-field-guide.jpg" alt="Muse Enterprise on Microsoft 365 field guide scorecard"></a><p class="eyebrow">December 21, 2026</p><h3><a href="'.$slug.'">'.$title.'</a></h3><p>'.$desc.'</p></article>';
$idx=file_get_contents('index.html');
if(strpos($idx,$slug)===false){$idx=preg_replace('/<article class="[^"]*hero-article[^"]*">/',$card.'$0',$idx,1,$n);file_put_contents('index.html',$idx);echo "index_insert=$n ";}else echo 'index_exists ';
$read=file_get_contents('reading.html');
$ritem='<article class="card"><a href="'.$slug.'"><img src="hero-m365-field-guide.jpg" alt="Muse Enterprise on Microsoft 365 field guide scorecard"></a><p class="eyebrow">December 21, 2026</p><h3><a href="'.$slug.'">'.$title.'</a></h3><p>'.$desc.'</p></article>';
if(strpos($read,$slug)===false){$read=preg_replace('/<article class="[^"]*card[^"]*">/',$ritem.'$0',$read,1,$n);file_put_contents('reading.html',$read);echo "reading_insert=$n ";}else echo 'reading_exists ';
$sm=file_get_contents('sitemap.xml');
if(strpos($sm,$slug)===false){$sm=str_replace('</urlset>','<url><loc>https://modeltweaking.com/'.$slug.'</loc><lastmod>2026-12-21</lastmod></url></urlset>',$sm);file_put_contents('sitemap.xml',$sm);echo 'sitemap_insert=1 ';}else echo 'sitemap_exists ';
$ev=file_get_contents('muse-saas-displacement-evaluator.html');
$line='<p>Interactive companion: https://modeltweaking.com/muse-m365-field-guide.html</p>';
if(strpos($ev,'Interactive companion: https://modeltweaking.com/muse-m365-field-guide.html')===false){$ev2=preg_replace('/(Independent evaluator<\/p>)/','$1'.$line,$ev,1,$n);if($n==0){$ev2=preg_replace('/(<\/h1>)/','$1'.$line,$ev,1,$n);}file_put_contents('muse-saas-displacement-evaluator.html',$ev2);echo "evaluator_insert=$n ";}else echo 'evaluator_exists ';
$idx=file_get_contents('index.html');$pos=strpos($idx,'AI Is Killing');echo 'SIDEBAR_SNIP='.htmlspecialchars(substr($idx,max(0,$pos-600),700)).' ENDSNIP ';
echo 'DONE';
?>