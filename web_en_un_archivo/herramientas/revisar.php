<?php
// php herramientas/revisar.php [archivo.html]
// Abre los datos del archivo único y lista lo que queda marcado como «no disponible» (#!/…)
// y los enlaces externos que aún llevan la dirección local (p. ej. botones de compartir).
$f = $argv[1] ?? __DIR__ . '/../Soliss-BM-Pozuelo.html';
$h = file_get_contents($f);
function bloque($h, $id) {
    $a = strpos($h, '<script type="text/plain" id="' . $id . '">');
    if ($a === false) return null;
    $a = strpos($h, '>', $a) + 1;
    return substr($h, $a, strpos($h, '</script>', $a) - $a);
}
$d = json_decode(gzdecode(base64_decode(trim(bloque($h, 'b-texto')))), true);
echo 'páginas: ', count($d['pags']), ' · rutas: ', count($d['rutas']), ' · hojas css: ', count($d['css']), ' · scripts: ', count($d['js']), "\n";
$nombre = [];
foreach ($d['rutas'] as $r => $n) if (!isset($nombre[$n])) $nombre[$n] = $r;
$cnt = []; $donde = []; $lh = []; $lhDonde = [];
foreach ($d['pags'] as $i => $p) {
    if (preg_match_all('~#!(/[^"\'\s<>)\x5c]*)~', $p, $mm)) foreach ($mm[1] as $u) {
        $k = preg_replace('~\?.*~', '?…', $u);
        $cnt[$k] = ($cnt[$k] ?? 0) + 1;
        $donde[$k] = $nombre[$i] ?? "#$i";
    }
    if (preg_match_all('~(?:href|src|content|action)=["\']([a-z]+:(?://)?[^/"\'?]*)[^"\']*localhost~i', $p, $mm)) foreach ($mm[1] as $u) {
        $lh[$u] = ($lh[$u] ?? 0) + 1;
        $lhDonde[$u] = $nombre[$i] ?? "#$i";
    }
    $resto = preg_replace('~(?:href|src|content|action)=["\'][a-z]+:[^"\']*~i', '', $p);
    if (preg_match_all('~.{0,50}localhost.{0,40}~', $resto, $mm)) foreach ($mm[0] as $u) { $k = 'otro: ' . $u; $lh[$k] = ($lh[$k] ?? 0) + 1; $lhDonde[$k] = $nombre[$i] ?? "#$i"; }
}
arsort($cnt);
echo count($cnt), " destinos marcados como no disponibles:\n";
foreach ($cnt as $k => $v) echo str_pad($v, 5), " $k   (p. ej. en {$donde[$k]})\n";
arsort($lh);
echo count($lh), " clases de enlaces que aún llevan «localhost»:\n";
foreach ($lh as $k => $v) echo str_pad($v, 5), " $k   (p. ej. en {$lhDonde[$k]})\n";
