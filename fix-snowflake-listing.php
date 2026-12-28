<?php
$card='<a class="card" href="snowflake-more-than-dashboard.html"><img src="hero-snowflake-dashboard.jpg" alt="Your Snowflake Data Deserves More Than Another Dashboard"><h3>Your Snowflake Data Deserves More Than Another Dashboard</h3><p class="meta">December 22, 2026</p></a>';
$idx=file_get_contents('index.html');
if(strpos($idx,'snowflake-more-than-dashboard.html')===false){copy('index.html','index.html-backup-20261222-snowflake-listing');$idx2=preg_replace('/(<h2[^>]*>Latest articles<\/h2>)/i','$1'.$card,$idx,1);if($idx2!==$idx){file_put_contents('index.html',$idx2);echo 'index ok ';}}
$rd=file_get_contents('reading.html');
if(strpos($rd,'snowflake-more-than-dashboard.html')===false){copy('reading.html','reading.html-backup-20261222-snowflake-listing');$rcard='<a class="reading-card" href="snowflake-more-than-dashboard.html"><img src="hero-snowflake-dashboard.jpg" alt="Your Snowflake Data Deserves More Than Another Dashboard"><span>December 22, 2026</span><h3>Your Snowflake Data Deserves More Than Another Dashboard</h3><p>Looking at data is not doing something with it.</p></a>';$rd2=preg_replace('/(Every article, newest first\.)/i','$1</p>'.$rcard.'<p>',$rd,1);if($rd2!==$rd){file_put_contents('reading.html',$rd2);echo 'reading ok ';}}
echo 'done';
