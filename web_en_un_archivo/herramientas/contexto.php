<?php
// php herramientas/contexto.php palabra [palabra…] -> dónde aparece cada palabra dentro de los datos del archivo único
$h = file_get_contents(__DIR__ . '/../Soliss-BM-Pozuelo.html');
$a = strpos($h, 'id="b-texto">') + 13;
$d = json_decode(gzdecode(base64_decode(substr($h, $a, strpos($h, '</script>', $a) - $a))), true);
$partes = ['pags' => $d['pags'], 'css' => array_map(fn($c) => $c[0], $d['css']), 'js' => $d['js'], 'svg' => array_values($d['svg'])];
foreach (array_slice($argv, 1) as $q) {
    $cnt = []; $ej = [];
    foreach ($partes as $k => $arr) foreach ($arr as $i => $t) {
        $o = 0;
        while (($p = stripos($t, $q, $o)) !== false) {
            $ctx = preg_replace('/\s+/', ' ', substr($t, max(0, $p - 80), 170));
            $cnt[$k] = ($cnt[$k] ?? 0) + 1;
            $tipo = preg_replace('/[^a-z]/', '', strtolower(substr($t, max(0, $p - 25), 25)));
            if (count($ej[$k] ?? []) < 3) $ej[$k][] = '[' . $k . ' ' . $i . '] ' . $ctx;
            $o = $p + 1;
        }
    }
    echo '== ', $q, ' ', json_encode($cnt), "\n";
    foreach ($ej as $l) foreach ($l as $x) echo '   ', $x, "\n";
}
