<?php
header('Content-Type: text/plain; charset=utf-8');
$tpl=file_get_contents('index.html-backup-20261223-before-articles-page');
$cur=file_get_contents('articles.html');
$oS=strpos($cur,'<ol class="article-list">'); $oE=strpos($cur,'</ol>',$oS)+5; $list=substr($cur,$oS,$oE-$oS);
echo 'list_li='.substr_count($list,'<li><a href=').' list_img='.substr_count($list,'<img src=')."\n";
echo 'header_end_pos='.strpos($tpl,'</header>').' footer_start_pos='.strpos($tpl,'<footer')."\n";
$art=$tpl;
$art=preg_replace('/<title>.*?<\/title>/s','<title>All Articles | ModelTweaking</title>',$art,1);
$art=str_replace('href="#articles"','href="articles.html"',$art);
$css='<style>.article-list{list-style:none;margin:0;padding:0;display:grid;gap:18px}.article-list li a{display:flex;gap:16px;align-items:flex-start;text-decoration:none;color:inherit}.article-list li img{width:220px;height:132px;object-fit:cover;border-radius:8px;flex:0 0 auto}.article-list li strong{display:block;font-size:1.15rem;line-height:1.35}.article-list li .date{color:#666;font-size:.92rem}.all-articles{margin-top:14px}</style>';
$art=str_replace('</head>',$css.'</head>',$art);
$hEnd=strpos($art,'</header>')+9; $fStart=strpos($art,'<footer');
$main='<main><div class="wrap"><h1>All articles</h1><p class="lede">36 articles, newest first.</p>'.$list.'<p><a href="index.html">Back to the homepage</a></p></div></main>';
$art=substr($art,0,$hEnd)."\n".$main."\n".substr($art,$fStart);
file_put_contents('articles.html',$art);
echo 'articles.html bytes='.filesize('articles.html')."\n";
echo 'VERIFY latest_text='.substr_count($art,'LATEST ARTICLES').' hero_text='.substr_count($art,'Muse for Enterprise, deployed').' list_li='.substr_count($art,'<li><a href=').' list_img='.substr_count($art,'<img src=').' nav='. (strpos($art,'href="articles.html">Articles')!==false?'YES':'NO')."\n";
echo "DONE\n";
