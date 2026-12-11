<?php
// php herramientas/busca_real.php palabra [en] -> títulos que devuelve el buscador de la web local, por grupos
$q = $argv[1]; $en = !empty($argv[2]);
$h = file_get_contents('http://localhost/wordpress/' . ($en ? 'en/' : '') . '?s=' . urlencode($q));
$a = strpos($h, '<main'); $h = substr($h, $a, strpos($h, '</main>') - $a);
preg_match_all('#<h2[^>]*>(.*?)</h2>|<a class="cd hv tile"[^>]*>.*?<b>(.*?)</b>#s', $h, $m, PREG_SET_ORDER);
$out = [];
foreach ($m as $x) { if (!empty($x[1])) $out[] = "\n  [" . trim(strip_tags($x[1])) . "]"; else $out[] = html_entity_decode(trim(strip_tags($x[2])), ENT_QUOTES, 'UTF-8'); }
echo "$q" . ($en ? ' (en)' : '') . ': ' . implode(' · ', $out) . "\n";
