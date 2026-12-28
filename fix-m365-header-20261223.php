<?php
header('Content-Type: text/plain; charset=utf-8');
$run=isset($_GET['run'])&&$_GET['run']==='1';
function blk($h,$tag){ if(preg_match('/<'.$tag.'\b[^>]*>.*?<\/'.$tag.'>/is',$h,$m)) return $m[0]; return ''; }
$idx=file_get_contents('index.html');
$hdr=blk($idx,'header');
$newHdr=str_replace(['href="#enterprise"','href="#large-business"','href="#contact"'],['href="index.html#enterprise"','href="index.html#large-business"','href="index.html#contact"'],$hdr);
$f='muse-m365-field-guide.html';
$c=file_get_contents($f);
echo 'hasStylesCss='. (strpos($c,'styles.css')!==false?'Y':'N').' hasStdNav='. (strpos($c,'>Enterprise<')!==false?'Y':'N')."\n";
echo 'newHeaderMd5='.md5($newHdr)."\n";
if(strpos($c,'>Enterprise<')!==false){ echo "ALREADY HAS STANDARD NAV - nothing to do\n"; exit; }
if(!$run){ echo "DRY-RUN: would insert styles.css link before first <style> and standard header after <body>\n"; exit; }
$bak='muse-m365-field-guide-backup-20261223-before-m365-header.html';
if(!file_exists($bak)) file_put_contents($bak,$c);
if(strpos($c,'styles.css')===false && strpos($c,'<style')!==false) $c=str_replace('<style','<link rel="stylesheet" href="styles.css">' . "\n" . '<style',$c);
if(preg_match('/<body\b[^>]*>/i',$c,$bm)) $c=str_replace($bm[0],$bm[0]."\n".$newHdr,$c);
file_put_contents($f,$c);
echo "WROTE header insert + styles.css link. new size=".strlen($c)."\n";
