<?php
/*
 * Genera un único archivo HTML con toda la web: páginas en español e inglés, estilos, scripts, fuentes e imágenes.
 * Se abre con doble clic, sin servidor, y cada página se ve con el diseño de su aparato (ordenador, tablet o móvil).
 *
 * Uso (con XAMPP encendido):  php generar.php [paso]
 *   rastrear  recorre la web local y guarda cada página en cache/paginas
 *   recursos  descarga de la web local los estilos, scripts, fuentes, imágenes y documentos que usan las páginas
 *   imagenes  reduce las imágenes y las pasa a WebP (cache/opt)
 *   busqueda  saca de WordPress lo que usa el buscador del tema (herramientas/exporta_busqueda.php → cache/busqueda.json)
 *   montar    junta todo en el archivo final
 *   todo      todos los pasos seguidos (es lo que hace sin argumento)
 */
ini_set('memory_limit', '4G');
set_time_limit(0);
mb_internal_encoding('UTF-8');

const BASE = 'http://localhost/wordpress';
const UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36';
define('CACHE', __DIR__ . '/cache');
define('SALIDA', __DIR__ . '/Soliss-BM-Pozuelo.html');

/* ---------- utilidades ---------- */
function json_lee($f, $def = []) { return is_file($f) ? json_decode(file_get_contents($f), true) : $def; }
function json_guarda($f, $d) { file_put_contents($f, json_encode($d, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)); }
function nota($m) { fwrite(STDOUT, $m . "\n"); }

/* Ruta interna a partir de una URL de la web local: «/tienda/», «/en/», «/producto/x/?a=b» */
function ruta_de($url) {
    $url = html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    if (strpos($url, '//localhost/wordpress') !== false) $url = substr($url, strpos($url, '//localhost/wordpress') + strlen('//localhost/wordpress'));
    elseif (strpos($url, '/wordpress/') === 0 || $url === '/wordpress') $url = substr($url, strlen('/wordpress'));
    else return null;
    $url = preg_replace('/#.*$/', '', $url);
    if ($url === '' || $url[0] !== '/') $url = '/' . $url;
    return $url;
}

/* Qué es cada dirección, por su extensión o su consulta */
function tipo_de($ruta) {
    $path = strtok($ruta, '?');
    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    if ($ext === 'css') return 'css';
    if ($ext === 'js') return 'js';
    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'svg', 'ico', 'bmp'], true)) return 'img';
    if (in_array($ext, ['woff2', 'woff', 'ttf', 'otf', 'eot'], true)) return 'fuente';
    if ($ext === 'pdf') return 'pdf';
    if (in_array($ext, ['mp4', 'webm', 'mp3', 'ogg', 'zip'], true)) return 'otro';
    if (strpos($ruta, 'soliss_ics=') !== false) return 'ics';
    if (preg_match('#^/(en/)?event/[^/?]+/\?ical=1$#', $ruta)) return 'ics';   // «Añadir al calendario» de cada evento
    if ($ext !== '' && !in_array($ext, ['html', 'htm'], true)) return 'otro';
    return 'pagina';
}

/* Páginas que no se guardan: administración, feeds, y direcciones con consulta (carrito, filtros, búsquedas…) */
function excluir($ruta) {
    $path = strtok($ruta, '?');
    if (preg_match('#^/(en/)?(wp-admin|wp-login\.php|wp-json|xmlrpc\.php|wp-cron\.php|wp-content|wp-includes|wp-signup\.php)#', $path)) return 'sistema';
    if (preg_match('#/(feed|embed|trackback)/?$|/feed/#', $path)) return 'feed';
    if (strpos($ruta, '?') !== false) return 'consulta';
    return '';
}

/* Todas las direcciones de la web local que aparecen en un texto (HTML, JSON escapado o CSS) */
function direcciones($txt) {
    $t = str_replace(['\\/', '&#038;', '&amp;', '&#x2F;', '&#039;', '&#39;', '&#x27;', '&quot;', '&#034;', '&#34;'], ['/', '&', '&', '/', "'", "'", "'", '"', '"', '"'], $txt);
    $r = [];
    if (preg_match_all('#https?://localhost/wordpress(?:/[^"\'\s<>()\\\\,]*)?#', $t, $m)) foreach ($m[0] as $u) $r[] = $u;
    if (preg_match_all('#(?:href|src|action|data-src|poster)=["\'](/wordpress/[^"\'\s<>]*)#', $t, $m)) foreach ($m[1] as $u) $r[] = $u;
    return array_values(array_unique($r));
}

/* Descarga varias direcciones a la vez (sin seguir redirecciones) */
function descarga_varias($urls, $par = 6, $ua = UA) {
    $res = [];
    foreach (array_chunk($urls, $par) as $lote) {
        $mh = curl_multi_init();
        $cs = [];
        foreach ($lote as $u) {
            $c = curl_init($u);
            curl_setopt_array($c, [CURLOPT_RETURNTRANSFER => 1, CURLOPT_HEADER => 1, CURLOPT_FOLLOWLOCATION => 0, CURLOPT_TIMEOUT => 180,
                CURLOPT_USERAGENT => $ua, CURLOPT_HTTPHEADER => ['Accept-Language: es-ES,es;q=0.9']]);
            curl_multi_add_handle($mh, $c);
            $cs[$u] = $c;
        }
        do { curl_multi_exec($mh, $act); curl_multi_select($mh); } while ($act);
        foreach ($cs as $u => $c) {
            $r = (string) curl_multi_getcontent($c);
            $hz = curl_getinfo($c, CURLINFO_HEADER_SIZE);
            $h = substr($r, 0, $hz);
            $loc = preg_match('/^Location:\s*(\S+)/mi', $h, $m) ? trim($m[1]) : '';
            $ct = preg_match('/^Content-Type:\s*([^\r\n;]+)/mi', $h, $m) ? strtolower(trim($m[1])) : '';
            $cd = preg_match('/^Content-Disposition:\s*([^\r\n]+)/mi', $h, $m) ? trim($m[1]) : '';
            $res[$u] = ['code' => curl_getinfo($c, CURLINFO_HTTP_CODE), 'loc' => $loc, 'ct' => $ct, 'cd' => $cd, 'body' => substr($r, $hz)];
            curl_multi_remove_handle($mh, $c);
        }
        curl_multi_close($mh);
    }
    return $res;
}

/* ---------- 1. Rastrear todas las páginas ---------- */
function rastrear() {
    @mkdir(CACHE . '/paginas', 0777, true);
    $pend = ['/', '/en/', '/no-existe-esta-pagina/', '/en/no-existe-esta-pagina/'];
    $vistas = [];
    $pags = [];
    $fuera = [];
    while ($pend && count($pags) < 900) {
        $lote = array_splice($pend, 0, 12);
        foreach ($lote as $r) $vistas[$r] = 1;
        $urls = [];
        foreach ($lote as $r) $urls[BASE . $r] = $r;
        foreach (descarga_varias(array_keys($urls)) as $u => $x) {
            $r = $urls[$u];
            $info = ['code' => $x['code']];
            if (in_array($x['code'], [301, 302, 303, 307, 308], true)) {
                $dest = ruta_de($x['loc']);
                $info['a'] = $dest;
                if ($dest !== null && !isset($vistas[$dest]) && !in_array($dest, $pend, true) && !excluir($dest) && tipo_de($dest) === 'pagina') $pend[] = $dest;
            } else {
                $f = md5($r) . '.html';
                file_put_contents(CACHE . '/paginas/' . $f, $x['body']);
                $info['f'] = $f;
                $info['bytes'] = strlen($x['body']);
                if (preg_match('#<title>(.*?)</title>#s', $x['body'], $m)) $info['t'] = html_entity_decode(trim($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                foreach (direcciones($x['body']) as $d) {
                    $dr = ruta_de($d);
                    if ($dr === null || tipo_de($dr) !== 'pagina') continue;
                    $ex = excluir($dr);
                    if ($ex) { $fuera[$ex][$dr] = 1; continue; }
                    if (!isset($vistas[$dr]) && !in_array($dr, $pend, true)) $pend[] = $dr;
                }
            }
            $pags[$r] = $info;
        }
        nota(count($pags) . ' páginas, ' . count($pend) . ' pendientes');
    }
    ksort($pags);
    json_guarda(CACHE . '/paginas.json', $pags);
    foreach ($fuera as $k => $v) { ksort($v); $fuera[$k] = array_keys($v); }
    json_guarda(CACHE . '/fuera.json', $fuera);
    $c = array_count_values(array_map(fn($p) => $p['code'], $pags));
    nota('Rastreo terminado: ' . json_encode($c) . '; fuera: ' . json_encode(array_map('count', $fuera)));
}

/* Ruta absoluta de un url() de una hoja de estilos, relativo a la propia hoja */
function resuelve($base, $rel) {
    if (preg_match('#^(data:|\#|about:|javascript:)#i', $rel)) return null;
    if (preg_match('#^https?://#i', $rel)) return ruta_de($rel);
    if (strpos($rel, '//') === 0) return ruta_de('http:' . $rel);
    if ($rel[0] === '/') return ruta_de($rel);
    $dir = preg_replace('#[^/]*$#', '', strtok($base, '?'));
    $p = explode('/', $dir . $rel);
    $o = [];
    foreach ($p as $s) {
        if ($s === '..') array_pop($o);
        elseif ($s !== '.') $o[] = $s;
    }
    return preg_replace('#\#.*$#', '', implode('/', $o));
}

/* Los url() de una hoja de estilos, como rutas de la web */
function urls_css($css, $base) {
    $r = [];
    if (preg_match_all('#url\(\s*([\'"]?)([^\'")]+)\1\s*\)#i', $css, $m)) foreach ($m[2] as $u) { $x = resuelve($base, trim($u)); if ($x) $r[] = $x; }
    if (preg_match_all('#@import\s+[\'"]([^\'"]+)[\'"]#i', $css, $m)) foreach ($m[1] as $u) { $x = resuelve($base, trim($u)); if ($x) $r[] = $x; }
    return $r;
}

/* ---------- 2. Descargar los recursos que usan las páginas ---------- */
function recursos() {
    $pags = json_lee(CACHE . '/paginas.json');
    @mkdir(CACHE . '/recursos', 0777, true);
    $rec = json_lee(CACHE . '/recursos.json');
    $pend = [];
    foreach ($pags as $r => $i) {
        if (empty($i['f'])) continue;
        $h = file_get_contents(CACHE . '/paginas/' . $i['f']);
        foreach (direcciones($h) as $d) {
            $dr = ruta_de($d);
            if ($dr === null || ($t = tipo_de($dr)) === 'pagina' || $t === 'otro') continue;
            $pend[$dr] = $t;
        }
        /* estilos en línea de la página (style="" y <style>) */
        $en_linea = preg_match_all('#<style[^>]*>(.*?)</style>#s', $h, $m) ? $m[1] : [];
        if (preg_match_all('#\sstyle=("|\')(.*?)\1#s', $h, $m)) foreach ($m[2] as $st) $en_linea[] = html_entity_decode($st, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        foreach (urls_css(implode("\n", $en_linea), '/') as $dr) if (($t = tipo_de($dr)) !== 'pagina') $pend[$dr] = $t;
    }
    while ($pend) {
        $nuevos = array_diff_key($pend, $rec);
        $pend = [];
        if (!$nuevos) break;
        $urls = [];
        foreach ($nuevos as $r => $t) $urls[BASE . $r] = $r;
        foreach (descarga_varias(array_keys($urls), 8) as $u => $x) {
            $r = $urls[$u];
            $ext = strtolower(pathinfo(strtok($r, '?'), PATHINFO_EXTENSION)) ?: ($nuevos[$r] === 'ics' ? 'ics' : 'bin');
            $f = md5($r) . '.' . $ext;
            if ($x['code'] === 200) file_put_contents(CACHE . '/recursos/' . $f, $x['body']);
            $rec[$r] = ['t' => $nuevos[$r], 'code' => $x['code'], 'ct' => $x['ct'], 'bytes' => strlen($x['body']), 'f' => $x['code'] === 200 ? $f : null] + ($x['cd'] ? ['cd' => $x['cd']] : []) + ($x['loc'] ? ['a' => $x['loc']] : []);
            if ($nuevos[$r] === 'css' && $x['code'] === 200) foreach (urls_css($x['body'], $r) as $dr) if (($t = tipo_de($dr)) !== 'pagina' && $t !== 'otro') $pend[$dr] = $t;
        }
        nota(count($rec) . ' recursos');
    }
    ksort($rec);
    json_guarda(CACHE . '/recursos.json', $rec);
    $sum = [];
    foreach ($rec as $r => $i) { $k = $i['t'] . ($i['code'] !== 200 ? ' (' . $i['code'] . ')' : ''); $sum[$k]['n'] = ($sum[$k]['n'] ?? 0) + 1; $sum[$k]['MB'] = round((($sum[$k]['MB'] ?? 0) + $i['bytes'] / 1048576), 2); }
    ksort($sum);
    foreach ($sum as $k => $v) nota(sprintf('  %-14s %4d  %7.2f MB', $k, $v['n'], $v['MB']));
}

/* Ruta limpia de un recurso: sin consulta y sin los errores de traducción («/en/wp-content/…jpg/») */
function ruta_recurso($r) {
    $p = strtok($r, '?');
    $p = preg_replace('#^/en/(wp-content|wp-includes)/#', '/$1/', $p);
    $p = preg_replace('#(\.[a-z0-9]{2,5})/$#i', '$1', $p);
    return $p;
}

/* Calendario (.ics) sin enlaces a la web local: quita URL, X-ORIGINAL-URL y ATTACH que apuntan a ella */
function limpia_ics($s) {
    $s = preg_replace("/\r?\n[ \t]/", '', $s);                     // une las líneas partidas
    $fuera = [];
    foreach (preg_split("/\r?\n/", $s) as $l) {
        if (preg_match('/^(URL|X-ORIGINAL-URL|ATTACH)[;:]/i', $l) && stripos($l, 'localhost') !== false) continue;
        if (preg_match('/^UID:/i', $l)) $l = preg_replace('/@localhost$/i', '@soliss-bm-pozuelo', $l);
        while (strlen($l) > 75) {                                    // vuelve a partirlas a 75 bytes sin cortar letras
            $n = 75;
            while ($n > 1 && (ord($l[$n]) & 0xC0) === 0x80) $n--;
            $fuera[] = substr($l, 0, $n);
            $l = ' ' . substr($l, $n);
        }
        $fuera[] = $l;
    }
    return rtrim(implode("\r\n", $fuera)) . "\r\n";
}

/* SVG sin los datos del programa de dibujo (Inkscape/Sodipodi: rutas del ordenador donde se hizo, vista del editor…) */
function limpia_svg($s) {
    $s = preg_replace('#<!--.*?-->#s', '', $s);
    $s = preg_replace('#<metadata\b.*?</metadata>#s', '', $s);
    $s = preg_replace('#<sodipodi:namedview\b[^>]*?(/>|>.*?</sodipodi:namedview>)#s', '', $s);
    $s = preg_replace('#\s(?:inkscape|sodipodi):[a-z-]+="[^"]*"#i', '', $s);
    return $s;
}

/* ---------- 3. Imágenes: una sola versión de cada foto, reducida y en WebP ---------- */
const ANCHO_MAX = 1920;   // lado largo máximo de una foto
const CALIDAD_FOTO = 74;  // WebP para fotos (JPEG)
const CALIDAD_PNG = 86;   // WebP para logotipos y dibujos (PNG)

function lee_gd($f, $ext) {
    $im = match ($ext) { 'jpg', 'jpeg' => @imagecreatefromjpeg($f), 'png' => @imagecreatefrompng($f), 'webp' => @imagecreatefromwebp($f), 'gif' => @imagecreatefromgif($f), 'avif' => @imagecreatefromavif($f), default => false };
    if ($im && in_array($ext, ['jpg', 'jpeg'], true) && function_exists('exif_read_data')) {
        $o = (@exif_read_data($f) ?: [])['Orientation'] ?? 1;
        if ($o == 3) $im = imagerotate($im, 180, 0);
        elseif ($o == 6) $im = imagerotate($im, -90, 0);
        elseif ($o == 8) $im = imagerotate($im, 90, 0);
    }
    return $im;
}

function imagenes() {
    $rec = json_lee(CACHE . '/recursos.json');
    @mkdir(CACHE . '/opt', 0777, true);
    /* grupos: misma foto (sin el sufijo -300x200 de WordPress) y misma proporción */
    $grupos = [];
    foreach ($rec as $r => $i) {
        if ($i['t'] !== 'img' || $i['code'] !== 200 || !$i['f']) continue;
        $p = ruta_recurso($r);
        $ext = strtolower(pathinfo($p, PATHINFO_EXTENSION));
        $f = CACHE . '/recursos/' . $i['f'];
        if ($ext === 'svg' || $ext === 'ico') { $grupos[$p]['v'][$r] = ['f' => $f, 'w' => 0, 'h' => 0, 'ext' => $ext]; continue; }
        $sz = @getimagesize($f);
        if (!$sz) continue;
        [$w, $h] = $sz;
        $base = preg_replace('#-\d+x\d+(\.[a-z0-9]+)$#i', '$1', $p);
        $k = $base . '|' . round($w / max(1, $h) * 40);
        $grupos[$k]['v'][$r] = ['f' => $f, 'w' => $w, 'h' => $h, 'ext' => $ext];
    }
    $mapa = [];
    $tot = ['antes' => 0, 'despues' => 0];
    $porContenido = [];
    foreach ($grupos as $k => $g) {
        uasort($g['v'], fn($a, $b) => $b['w'] <=> $a['w']);
        $v = reset($g['v']);
        /* la misma foto subida dos veces (tema y biblioteca de medios) se guarda una sola vez */
        $hc = md5_file($v['f']);
        if (isset($porContenido[$hc])) {
            foreach ($g['v'] as $r => $x) $mapa[ruta_recurso($r)] = $porContenido[$hc];
            continue;
        }
        $id = substr(md5($k), 0, 12);
        $porContenido[$hc] = $id;
        $ext = $v['ext'];
        if ($ext === 'svg' || $ext === 'ico') {
            $out = CACHE . "/opt/$id.$ext";
            if (!is_file($out)) copy($v['f'], $out);
            $mime = $ext === 'svg' ? 'image/svg+xml' : 'image/x-icon';
        } else {
            $out = CACHE . "/opt/$id.webp";
            $mime = 'image/webp';
            if (!is_file($out)) {
                $im = lee_gd($v['f'], $ext);
                if (!$im) { nota("  no se pudo leer {$v['f']}"); continue; }
                $w = imagesx($im); $h = imagesy($im);
                if (max($w, $h) > ANCHO_MAX) {
                    $k2 = ANCHO_MAX / max($w, $h);
                    $im2 = imagecreatetruecolor(max(1, (int) round($w * $k2)), max(1, (int) round($h * $k2)));
                    imagealphablending($im2, false); imagesavealpha($im2, true);
                    imagecopyresampled($im2, $im, 0, 0, 0, 0, imagesx($im2), imagesy($im2), $w, $h);
                    $im = $im2;
                }
                if (!imageistruecolor($im)) imagepalettetotruecolor($im);
                imagealphablending($im, false); imagesavealpha($im, true);
                imagewebp($im, $out, $ext === 'png' || $ext === 'gif' ? CALIDAD_PNG : CALIDAD_FOTO);
                /* si el original ya era más ligero (logotipos pequeños), se queda el original */
                if (filesize($out) >= filesize($v['f']) && in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'gif'], true) && max($v['w'], $v['h']) <= ANCHO_MAX) {
                    unlink($out);
                    $out = CACHE . "/opt/$id.$ext";
                    copy($v['f'], $out);
                }
            }
            if (!is_file($out)) foreach (['png', 'jpg', 'jpeg', 'gif', 'webp'] as $e) if (is_file(CACHE . "/opt/$id.$e")) { $out = CACHE . "/opt/$id.$e"; break; }
            $e = pathinfo($out, PATHINFO_EXTENSION);
            $mime = ['webp' => 'image/webp', 'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'gif' => 'image/gif'][$e];
        }
        $sz = @getimagesize($out);
        foreach ($g['v'] as $r => $x) $mapa[ruta_recurso($r)] = $id;
        $mapa['@' . $id] = ['f' => basename($out), 'mime' => $mime, 'w' => $sz[0] ?? 0, 'h' => $sz[1] ?? 0];
        $tot['antes'] += array_sum(array_map(fn($x) => filesize($x['f']), $g['v']));
        $tot['despues'] += filesize($out);
    }
    json_guarda(CACHE . '/imagenes.json', $mapa);
    nota(sprintf('%d imágenes distintas: %.1f MB → %.1f MB', count($grupos), $tot['antes'] / 1048576, $tot['despues'] / 1048576));
}

/* ---------- 1b. Lo que no sale de los enlaces: plantillas de búsqueda y envío por provincia ---------- */
function extras() {
    $pags = json_lee(CACHE . '/paginas.json');
    $ex = ['busca' => [], 'prov' => ['es' => [], 'en' => []]];
    foreach (['es' => '/', 'en' => '/en/'] as $l => $b) {
        $x = descarga_varias([BASE . $b . '?s=zzzzqq'])[BASE . $b . '?s=zzzzqq'];
        $ex['busca'][$l] = $x['body'];
    }
    $codigos = [];
    foreach ($pags as $r => $i) {
        if (empty($i['f'])) continue;
        $h = file_get_contents(CACHE . '/paginas/' . $i['f']);
        if (strpos($h, 'provCheck') === false || !preg_match('#<select[^>]*provCheck.*?</select>#s', $h, $m)) continue;
        preg_match_all('#<option value="([^"]+)"#', $m[0], $o);
        foreach ($o[1] as $c) $codigos[$c] = 1;
    }
    foreach (array_keys($codigos) as $c) {
        foreach (['es' => '/tienda/', 'en' => '/en/tienda/'] as $l => $ref) {
            $ch = curl_init(BASE . '/wp-admin/admin-ajax.php?action=soliss_prov&state=' . rawurlencode($c));
            curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => 1, CURLOPT_TIMEOUT => 60, CURLOPT_REFERER => BASE . $ref, CURLOPT_USERAGENT => UA]);
            $j = json_decode((string) curl_exec($ch), true);
            if (!empty($j['success'])) $ex['prov'][$l][$c] = $j['data']['html'];
        }
    }
    /* Ajustes de cookies de la política de cookies: Complianz los pide a su API al abrir la página; sin servidor, los da el visor */
    $ex['cmplz'] = [];
    foreach ($pags as $r => $i) {
        if (empty($i['f'])) continue;
        $l = strpos($r, '/en/') === 0 ? 'en' : 'es';
        if (isset($ex['cmplz'][$l])) continue;
        $h = file_get_contents(CACHE . '/paginas/' . $i['f']);
        if (strpos($h, 'cmplz-manage-consent-container') === false || !preg_match('#"url":"(https?:[^"]*?complianz\\\\?/v1\\\\?/)","locale":"([^"]*)"#', $h, $m)) continue;
        $u = str_replace('\\/', '/', $m[1]) . 'manage_consent_html?' . str_replace('\\u0026', '&', $m[2]);
        $x = descarga_varias([$u])[$u];
        if ($x['code'] === 200) $ex['cmplz'][$l] = $x['body'];
    }
    json_guarda(CACHE . '/extras.json', $ex);
    nota('Extras: plantillas de búsqueda, ' . count($ex['prov']['es']) . ' provincias y ajustes de cookies en ' . (implode(' y ', array_keys($ex['cmplz'])) ?: 'ningún idioma'));
}

/* ---------- 4. Montar el archivo ---------- */
const JS_SI = [
    '/wp-includes/js/jquery/jquery.min.js', '/wp-includes/js/jquery/jquery-migrate.min.js',
    '/wp-content/plugins/woocommerce/assets/js/jquery-blockui/jquery.blockUI.min.js',
    '/wp-content/plugins/woocommerce/assets/js/js-cookie/js.cookie.min.js',
    '/wp-content/plugins/woocommerce/assets/js/frontend/woocommerce.min.js',
    '/wp-content/plugins/woocommerce/assets/js/frontend/single-product.min.js',
    '/wp-content/plugins/the-events-calendar/common/build/js/underscore-before.js',
    '/wp-includes/js/underscore.min.js',
    '/wp-content/plugins/the-events-calendar/common/build/js/underscore-after.js',
    '/wp-includes/js/wp-util.min.js',
    '/wp-content/plugins/woocommerce/assets/js/frontend/add-to-cart-variation.min.js',
    '/wp-content/themes/soliss-bm-pozuelo/assets/js/app.js',
    '/wp-content/plugins/complianz-gdpr/cookiebanner/js/complianz.min.js',
];
const SCRIPT_FUERA = ['wc-order-attribution-js-extra', 'trp-dynamic-translator-js-extra', 'wp-emoji-settings', 'fluent-form-submission-js-extra',
    'wc-cart-js-extra', 'wc-country-select-js-extra', 'wc-address-i18n-js-extra', 'wc-add-to-cart-js-extra'];

class Montaje {
    public $pags, $rec, $img, $porRuta = [];
    public $css = [], $cssIdx = [], $js = [], $jsIdx = [];
    public $usadas = [], $fuentes = [], $docs = [];

    function __construct() {
        $this->pags = json_lee(CACHE . '/paginas.json');
        $this->rec = json_lee(CACHE . '/recursos.json');
        $this->img = json_lee(CACHE . '/imagenes.json');
        foreach ($this->rec as $k => $i) if ($i['code'] === 200 && $i['f']) $this->porRuta[ruta_recurso($k)] = $k;
    }

    /* Página guardada a la que lleva una ruta (siguiendo redirecciones) */
    function destino($r) {
        $n = 0;
        while (isset($this->pags[$r]['a']) && $n++ < 6) $r = $this->pags[$r]['a'];
        if (!empty($this->pags[$r]['f'])) return $r;
        if (strpos($r, '?') === false && substr($r, -1) !== '/' && !empty($this->pags[$r . '/']['f'])) return $r . '/';
        return null;
    }

    function token($r, $t) {
        $p = ruta_recurso($r);
        if ($t === 'img') {
            $id = $this->img[$p] ?? null;
            if ($id === null) return null;
            $this->usadas[$id] = 1;
            return "§i:{$id}§";
        }
        if ($t === 'fuente') {
            $k = $this->porRuta[$p] ?? null;
            if (!$k || strtolower(pathinfo($p, PATHINFO_EXTENSION)) !== 'woff2') return null;
            $id = 'f' . substr(md5($p), 0, 11);
            $this->fuentes[$id] = CACHE . '/recursos/' . $this->rec[$k]['f'];
            return "§f:{$id}§";
        }
        if ($t === 'pdf') {
            $k = $this->porRuta[$p] ?? null;
            if (!$k) return null;
            $id = 'd' . substr(md5($p), 0, 11);
            $this->docs[$id] = ['n' => basename($p), 'm' => 'application/pdf', 'f' => CACHE . '/recursos/' . $this->rec[$k]['f']];
            return "§d:{$id}§";
        }
        if ($t === 'ics') {
            $i = $this->rec[$r] ?? null;
            if (!$i || !$i['f']) return null;
            $id = 'c' . substr(md5($r), 0, 11);
            $n = preg_match('#^/(?:en/)?event/([^/?]+)/#', $r, $m) ? $m[1] . '.ics'
                : (preg_match('#filename="?([^";]+)#i', $i['cd'] ?? '', $m) ? $m[1] : 'evento.ics');
            $this->docs[$id] = ['n' => $n, 'm' => 'text/calendar', 't' => limpia_ics(file_get_contents(CACHE . '/recursos/' . $i['f']))];
            return "§d:{$id}§";
        }
        return null;
    }

    /* Qué se pone en lugar de una dirección de la web local */
    function reemplazo($u) {
        $u = html_entity_decode($u, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $frag = '';
        if (($p = strpos($u, '#')) !== false) { $frag = substr($u, $p); $u = substr($u, 0, $p); }
        $r = ruta_de($u);
        if ($r === null) return null;
        $t = tipo_de($r);
        if ($t === 'pagina') {
            if (preg_match('#^/(en/)?\?s=#', $r)) return '#' . $r;
            $dst = $this->destino($r);
            return $dst !== null ? '#' . $dst . $frag : '#!' . $r;
        }
        return $this->token($r, $t) ?? '#!' . $r;
    }

    /* Cambia todas las direcciones de la web local de un texto (HTML, JSON o CSS) */
    function texto($s) {
        /* «Suscribirme» (webcal://): sin servidor no hay calendario al que suscribirse, así que abre la app de correo
           con un mensaje nuevo que solo lleva el asunto (lo pidió Darío el 2026-12-11; antes descargaba el .ics) */
        $s = preg_replace_callback('#webcal://localhost/wordpress(/en)?/[^"\'\s<>]*#', function ($m) {
            $en = !empty($m[1]);
            $eq = preg_match('#soliss_ics=(\w+)#', $m[0], $k) ? (['lgi' => 'Soliss BM Pozuelo', 'dhp' => 'Ayto. Carrión – BM Pozuelo', 'pnm' => 'Limobel BM Pozuelo'][$k[1]] ?? '') : '';
            $eq = $eq ?: 'BM Pozuelo';
            return 'mailto:?subject=' . rawurlencode($en ? $eq . ' match calendar' : 'Calendario de partidos · ' . $eq);
        }, $s);
        /* «Google Calendar» de los eventos: funciona igual sin el dato de la web de origen */
        $s = preg_replace('#(?:&amp;|&\#0?38;|&)sprop=website(?::|%3A)[^&"\'\s]*localhost[^&"\'\s]*#i', '', $s);
        /* Enlaces a otras webs que llevan dentro la dirección local (compartir en WhatsApp, Facebook, X…) */
        $s = preg_replace('#(\shref=)(["\'])(?:https?:)?//(?!localhost[/:"\'])[^"\'\s]*localhost[^"\']*\2#i', '$1$2#!/compartir$2', $s);
        $s = preg_replace_callback('#https?:\\\\/\\\\/localhost\\\\/wordpress((?:\\\\/(?:(?!&quot;|&\#0?39;|&\#0?34;)[^"\'\\\\\s<>])*)*)#', function ($m) {
            $x = $this->reemplazo('http://localhost/wordpress' . str_replace('\\/', '/', $m[1]));
            return $x ?? $m[0];
        }, $s);
        $s = preg_replace_callback('#https?://localhost/wordpress((?:/(?:(?!&quot;|&\#0?39;|&\#0?34;)[^"\'\s<>()\\\\,])*)*)#', function ($m) {
            return $this->reemplazo($m[0]) ?? $m[0];
        }, $s);
        $s = preg_replace_callback('#(\s(?:href|src|action|data-src|poster)=)(["\'])(/wordpress(?:/[^"\']*)?)\2#', function ($m) {
            $x = $this->reemplazo($m[3]);
            return $x === null ? $m[0] : $m[1] . $m[2] . $x . $m[2];
        }, $s);
        /* Rutas «/wordpress/…» que quedan entre comillas en ajustes de scripts y campos ocultos */
        $s = preg_replace_callback('#(["\'])(/wordpress/[^"\'\s<>]*)\1#', function ($m) {
            $x = $this->reemplazo($m[2]);
            return $x === null ? $m[0] : $m[1] . $x . $m[1];
        }, $s);
        return $s;
    }

    function hoja($r, $media) {
        $p = ruta_recurso($r);
        if (strpos($p, 'font-awesome') !== false) return null;
        $key = $p . '|' . $media;
        if (isset($this->cssIdx[$key])) return $this->cssIdx[$key];
        $k = $this->porRuta[$p] ?? null;
        if (!$k) return null;
        $css = file_get_contents(CACHE . '/recursos/' . $this->rec[$k]['f']);
        $css = preg_replace_callback('#url\(\s*([\'"]?)([^\'")]+)\1\s*\)#i', function ($m) use ($p) {
            $u = trim($m[2]);
            if (preg_match('#^(data:|\#|about:)#i', $u)) return $m[0];
            $x = resuelve($p, $u);
            if ($x === null) return $m[0];
            $t = tipo_de($x);
            $tok = $t === 'pagina' ? null : $this->token($x, $t);
            return 'url(' . ($tok ?? 'data:,') . ')';
        }, $css);
        $css = str_ireplace('</style', '<\/style', $css);
        $this->css[] = [$css, ($media !== '' && $media !== 'all') ? $media : ''];
        return $this->cssIdx[$key] = count($this->css) - 1;
    }

    function script($r) {
        $p = ruta_recurso($r);
        if (!in_array($p, JS_SI, true)) return null;
        if (isset($this->jsIdx[$p])) return $this->jsIdx[$p];
        $k = $this->porRuta[$p] ?? null;
        if (!$k) return null;
        $js = file_get_contents(CACHE . '/recursos/' . $this->rec[$k]['f']);
        $js = str_replace('<!--', '<\\!--', str_ireplace('</script', '<\\/script', $js));
        $this->js[] = $js;
        return $this->jsIdx[$p] = count($this->js) - 1;
    }

    function pagina($html) {
        $h = preg_replace_callback('#<link\b[^>]*>#i', function ($m) {
            $t = $m[0];
            if (!preg_match('#\srel=(["\'])([^"\']*)\1#i', $t, $rel) || stripos($rel[2], 'stylesheet') === false) return '';
            if (!preg_match('#\shref=(["\'])([^"\']*)\1#i', $t, $hr)) return '';
            $media = preg_match('#\smedia=(["\'])([^"\']*)\1#i', $t, $md) ? trim($md[2]) : '';
            $r = ruta_de($hr[2]);
            $n = $r === null ? null : $this->hoja($r, $media);
            if ($n === null) return '';
            /* El script de Complianz busca la hoja de su aviso por su id y, si no la encuentra, la pide al servidor.
               Su contenido ya va en la página: basta con un enlace vacío con ese id. */
            if (preg_match('#\sid=(["\'])(cmplz-banner-[\w-]+-css)\1#i', $t, $idm)) return "<!--§c:$n--><link rel=\"stylesheet\" id=\"{$idm[2]}\" href=\"data:text/css,\">";
            return "<!--§c:$n-->";
        }, $html);
        $h = preg_replace_callback('#<script\b([^>]*)>(.*?)</script>#is', function ($m) {
            $at = $m[1];
            $c = $m[2];
            if (preg_match('#\ssrc=(["\'])([^"\']*)\1#i', $at, $s)) {
                $r = ruta_de($s[2]);
                $n = $r === null ? null : $this->script($r);
                return $n === null ? '' : "<!--§j:$n-->";
            }
            $id = preg_match('#\sid=(["\'])([^"\']*)\1#i', $at, $x) ? $x[2] : '';
            $type = preg_match('#\stype=(["\'])([^"\']*)\1#i', $at, $x) ? strtolower($x[2]) : '';
            if (in_array($id, SCRIPT_FUERA, true) || in_array($type, ['speculationrules', 'application/ld+json', 'module'], true) || trim($c) === '') return '';
            if (preg_match('#(cff|sbi|ctf|sby|sbr|sbtt)ajaxurl|tribe_l10n_datatables|wp-emoji|sbjs\.init#', $c)) return '';
            if ($id === 'soliss-app-js-extra') $c .= "\nif(window.__V&&__V.ck){SOLISS.ck=__V.ck;}\n";
            return '<script' . $at . '>' . $c . '</script>';
        }, $h);
        $h = preg_replace('#<meta\s+(?:property|name)=(["\'])(?:og:|twitter:|generator|robots|msapplication)[^>]*>\s*#i', '', $h);
        $h = preg_replace_callback('#<(img|source)\b[^>]*>#i', function ($m) {
            $t = $m[0];
            if (!preg_match('#\ssrcset=(["\'])(.*?)\1#is', $t, $s)) return $t;
            $best = null;
            $bw = -1;
            foreach (preg_split('#,\s+#', trim($s[2])) as $c) {
                if (!preg_match('#^(\S+)(?:\s+(\d+)w)?#', trim($c), $x)) continue;
                if ((int) ($x[2] ?? 0) > $bw) { $bw = (int) ($x[2] ?? 0); $best = $x[1]; }
            }
            $t = preg_replace('#\s(?:srcset|sizes)=(["\']).*?\1#is', '', $t);
            if (strtolower($m[1]) === 'source') return $best ? preg_replace('#^<source\b#i', '<source srcset="' . $best . '"', $t) : $t;
            if ($best && !preg_match('#\ssrc=#i', $t)) $t = preg_replace('#^<img\b#i', '<img src="' . $best . '"', $t);
            return $t;
        }, $h);
        return $this->texto($h);
    }
}

function montar() {
    ini_set('pcre.backtrack_limit', '100000000');
    ini_set('pcre.jit', '0');
    $M = new Montaje();
    $ex = json_lee(CACHE . '/extras.json');
    $datos = ['rutas' => [], 'redir' => [], 'e404' => [], 'pags' => [], 'css' => [], 'js' => [], 'svg' => [], 'docs' => [], 'prov' => $ex['prov'] ?? null, 'busca' => []];
    $datos['cmplz'] = array_map(fn($b) => $M->texto($b), $ex['cmplz'] ?? []);
    $tarjetas = ['es' => [], 'en' => []];
    foreach ($M->pags as $r => $i) {
        if (isset($i['a'])) { $datos['redir'][$r] = $M->destino($r) ?? '/'; continue; }
        if (empty($i['f'])) continue;
        $html = file_get_contents(CACHE . '/paginas/' . $i['f']);
        $n = count($datos['pags']);
        $datos['pags'][] = $M->pagina($html);
        if ($i['code'] === 404) { $datos['e404'][strpos($r, '/en/') === 0 ? 'en' : 'es'] = $n; continue; }
        $datos['rutas'][$r] = $n;
        /* tarjetas de noticia (las mismas que pinta la búsqueda de la web), sacadas de los listados de noticias */
        if (preg_match('#^(/en)?/(noticias|blog|category)/#', $r) && preg_match_all('#<a class="cd nw hv" href="\#(/[^"]*)">.*?</a>#s', $datos['pags'][$n], $tm, PREG_SET_ORDER)) {
            foreach ($tm as $x) $tarjetas[strpos($r, '/en/') === 0 ? 'en' : 'es'][$x[1]] ??= $x[0];
        }
    }
    /* buscador: lo mismo que busca la web (soliss_search() del tema y la búsqueda de WordPress), ver herramientas/exporta_busqueda.php */
    $plant = [];
    foreach (['es', 'en'] as $l) {
        $h = $M->pagina($ex['busca'][$l]);
        $h = preg_replace('#(<div class="cd" style="text-align:center"><h3.*?</p></div>)#s', '<!--§sin-->$1<!--§/sin-->', $h, 1);
        $plant[$l] = $h;
    }
    $bq = json_lee(CACHE . '/busqueda.json');
    if (!$bq) exit("Falta cache/busqueda.json: ejecuta antes «php herramientas/exporta_busqueda.php»\n");
    $sinDestino = [];
    $ruta = function ($r, $l) use ($M, &$sinDestino) {
        $r = preg_replace('#^/en(?=/|$)#', '', $r);
        if ($l === 'en') $r = '/en' . preg_replace(['#^/producto/#', '#^/categoria-producto/#'], ['/product/', '/product-category/'], $r === '' ? '/' : $r);
        $d = $M->destino($r);
        if ($d === null) $sinDestino[$r] = 1;
        return $d ?? $r;
    };
    $items = [];
    foreach (['es', 'en'] as $l) foreach ($bq['items'][$l] as $it) $items[$l][] = ['g' => $it['g'], 't' => $it['t'], 'x' => $it['x'], 'r' => $ruta($it['r'], $l), 'h' => $it['h']];
    $prod = [];
    foreach ($bq['productos'] as $p) $prod[] = ['r' => $ruta($p['r'], 'es'), 're' => $ruta($p['r'], 'en'), 't' => $p['t'], 'te' => $p['te'], 'he' => $p['he'], 'ct' => $p['ct'], 'ce' => $p['ce'], 'cc' => $p['cc'], 'f' => $p['f'], 'id' => $p['id']];
    $nots = [];
    foreach ($bq['noticias'] as $p) {
        $p['re'] = $ruta($p['r'], 'en');
        $p['r'] = $ruta($p['r'], 'es');
        if (!isset($tarjetas['es'][$p['r']]) || !isset($tarjetas['en'][$p['re']])) $sinDestino['tarjeta ' . $p['r']] = 1;
        $nots[] = $p;
    }
    if ($sinDestino) nota('Buscador: sin página guardada para ' . implode(', ', array_keys($sinDestino)));
    $datos['busca'] = ['plantilla' => $plant, 'grupos' => $bq['grupos'], 'items' => $items, 'prod' => $prod, 'nots' => $nots, 'tarj' => $tarjetas, 'stop' => $bq['stop']];
    $datos['css'] = $M->css;
    $datos['js'] = $M->js;
    /* imágenes y fuentes: los SVG van como texto (se comprimen), el resto en binario aparte */
    $img = json_lee(CACHE . '/imagenes.json');
    $lineas = [];
    $pesoImg = 0;
    foreach (array_keys($M->usadas) as $id) {
        $x = $img['@' . $id];
        $f = CACHE . '/opt/' . $x['f'];
        if ($x['mime'] === 'image/svg+xml') { $datos['svg'][$id] = limpia_svg(file_get_contents($f)); continue; }
        $b = file_get_contents($f);
        $pesoImg += strlen($b);
        $lineas[] = $id . ' ' . $x['mime'] . ' ' . base64_encode($b);
    }
    foreach ($M->fuentes as $id => $f) $lineas[] = $id . ' font/woff2 ' . base64_encode(file_get_contents($f));
    $docs = [];
    foreach ($M->docs as $id => $x) {
        if (isset($x['t'])) $datos['docs'][$id] = ['n' => $x['n'], 'm' => $x['m'], 't' => $x['t']];
        else { $datos['docs'][$id] = ['n' => $x['n'], 'm' => $x['m']]; $docs[] = $id . ' ' . $x['m'] . ' ' . base64_encode(file_get_contents($x['f'])); }
    }
    $json = json_encode($datos, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    $gz = gzencode($json, 9);
    $icono = 'data:image/png;base64,' . base64_encode(file_get_contents(__DIR__ . '/../htdocs/wordpress/wp-content/themes/soliss-bm-pozuelo/assets/img/club/icono-32.png'));
    $apple = 'data:image/png;base64,' . base64_encode(file_get_contents(__DIR__ . '/../htdocs/wordpress/wp-content/themes/soliss-bm-pozuelo/assets/img/club/icono-180.png'));
    $escudo = 'data:image/png;base64,' . base64_encode(file_get_contents(__DIR__ . '/../htdocs/wordpress/wp-content/themes/soliss-bm-pozuelo/assets/img/club/icono-192.png'));
    /* el visor va sin comentarios (son para quien lo mantenga, no hacen falta en el archivo) */
    $visor = preg_replace(['#^[ \t]*/\*.*?\*/[ \t]*\n#ms', '#;[ \t]+// [^\n]*$#m'], ['', ';'], file_get_contents(__DIR__ . '/visor.js'));
    $out = '<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Soliss BM Pozuelo</title>
<meta name="theme-color" content="#ffffff">
<link rel="icon" href="' . $icono . '" sizes="32x32" type="image/png">
<link rel="apple-touch-icon" href="' . $apple . '">
<style>
html,body{margin:0;height:100%;overflow:hidden;background:#fff}
html.oscuro,html.oscuro body{background:#0f0f10}
iframe.pag{position:fixed;top:0;left:0;width:100%;height:100%;border:0;display:block;background:transparent}
iframe.oculto{visibility:hidden;z-index:-1}
#arranque{position:fixed;top:0;left:0;right:0;bottom:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:26px;z-index:9;background:inherit;font:15px/1.5 system-ui,-apple-system,Segoe UI,Roboto,sans-serif;color:#555}
html.oscuro #arranque{color:#bbb}
#arranque img{width:96px;height:96px}
#arranque i{display:block;width:132px;height:3px;border-radius:3px;background:linear-gradient(90deg,transparent 0,#b5121b 35%,#b5121b 65%,transparent 100%) 0 0/50% 100% no-repeat,rgba(127,127,127,.22);animation:barra 1.15s ease-in-out infinite}
@keyframes barra{from{background-position:-100% 0,0 0}to{background-position:200% 0,0 0}}
</style>
<noscript><style>#arranque i{display:none}</style></noscript>
<script>try{if(localStorage.getItem("soliss_theme")==="dark")document.documentElement.className="oscuro"}catch(e){}</script>
</head>
<body>
<div id="arranque"><img src="' . $escudo . '" alt="Soliss BM Pozuelo"><i></i>
<noscript><p style="max-width:22em;margin:0 20px;text-align:center">Para ver la web, abre este archivo con un navegador: Chrome, Safari, Edge o Firefox. Desde la vista previa de otras aplicaciones no se puede ver.</p></noscript></div>
<script type="text/plain" id="b-texto">' . base64_encode($gz) . '</script>
<script type="text/plain" id="b-bin">' . implode("\n", $lineas) . '</script>
<script>' . $visor . '</script>
<script type="text/plain" id="b-docs">' . implode("\n", $docs) . '</script>
</body>
</html>
';
    file_put_contents(SALIDA, $out);
    nota(sprintf('Archivo: %s  %.1f MB  (páginas %d, texto %.1f MB → %.1f MB comprimido; imágenes %d, %.1f MB; documentos %d)',
        basename(SALIDA), strlen($out) / 1048576, count($datos['pags']), strlen($json) / 1048576, strlen($gz) / 1048576, count($M->usadas), $pesoImg / 1048576, count($M->docs)));
}

$paso = $argv[1] ?? 'todo';
if ($paso === 'rastrear' || $paso === 'todo') { rastrear(); extras(); }
if ($paso === 'extras') extras();
if ($paso === 'recursos' || $paso === 'todo') recursos();
if ($paso === 'imagenes' || $paso === 'todo') imagenes();
if ($paso === 'busqueda' || $paso === 'todo') passthru(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__DIR__ . '/herramientas/exporta_busqueda.php'));   // carga WordPress aparte
if ($paso === 'montar' || $paso === 'todo') montar();
