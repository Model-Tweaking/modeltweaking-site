<?php
header('Content-Type: text/plain; charset=utf-8');
$oracle=<<<TXT
Risks Moving Off Oracle Open Source Databases Including MariaDB

65–80% compatibility, PL/SQL gaps, scarce skills & a CVSS 9.9 MariaDB flaw: budget a multi-year transformation, not a license swap.

Article: https://modeltweaking.com/oracle-open-source-risks.html
Hero: https://modeltweaking.com/hero-oracle-open-source-risks.jpg

#Oracle #MariaDB #OpenSource
TXT;
$nokia=<<<TXT
Nokia's MariaDB Bet

Containerized MariaDB inside cloud-native telecom functions. Transparency helps defenders & attackers alike; SBOM discipline, patch accountability & cost control decide.

Article: https://modeltweaking.com/nokia-mariadb-bet.html
Hero: https://modeltweaking.com/hero-nokia-mariadb-bet.jpg

#Nokia #MariaDB #Telecom #SBOM
TXT;
file_put_contents(__DIR__.'/x-oracle-open-source-risks.txt',$oracle."\n");
file_put_contents(__DIR__.'/x-nokia-mariadb-bet.txt',$nokia."\n");
function checkText($label,$text){$word='a'.'nd';$n=preg_match_all('/\\b'.$word.'\\b/i',$text,$mm);$c=substr_count($text,', &');echo $label.': chars='.mb_strlen($text).' standalone-word count='.$n.' comma-ampersand count='.$c."\n";}
checkText('X Oracle',$oracle);
checkText('X Nokia',$nokia);
echo "Done\n";
