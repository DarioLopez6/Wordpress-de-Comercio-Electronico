<?php
/*
 * Datos y ayudas del tema. Los datos del club (plantilla, patrocinadores, productos…)
 * están en la carpeta /data en archivos .json que se pueden editar con cualquier editor de texto.
 */
if (!defined('ABSPATH')) exit;

define('SOLISS_CLUBER', 'https://app.cluber.es/clubes/6a3179ffcce73411302482/portal');
define('SOLISS_CLUBER_SOCIOS', 'https://app.cluber.es/clubs/6a3179ffcce73411302482/members/join');
define('SOLISS_CLUBER_ENTRADAS', 'https://app.cluber.es/legacy/clubes/6a3179ffcce73411302482/portal/tickets');
define('SOLISS_WHATSAPP', 'https://www.whatsapp.com/channel/0029VaqiWpR7z4kkGh6IME2B');
define('SOLISS_CATALOGO', 'https://drive.google.com/file/d/1znpyjl_vTrGYq-k7bHXVVgW0v8lcGdzG/view');

function soliss_data($name) {
    static $cache = [];
    if (!isset($cache[$name])) {
        $file = get_template_directory() . '/data/' . $name . '.json';
        $json = is_readable($file) ? json_decode(file_get_contents($file), true) : null;
        $cache[$name] = is_array($json) ? $json : [];
    }
    return $cache[$name];
}

/* Ajustes editables desde Ajustes → Soliss BM Pozuelo */
function soliss_opt($key, $default = '') {
    $o = get_option('soliss_options', []);
    return (is_array($o) && isset($o[$key]) && $o[$key] !== '') ? $o[$key] : $default;
}

function soliss_img($rel) {
    return esc_url(get_template_directory_uri() . '/assets/img/' . $rel);
}

function soliss_doc($file) {
    return esc_url(get_template_directory_uri() . '/assets/docs/' . $file);
}

/* Sin foto todavía: bloque con el escudo del club. Quien administra la web ve además qué foto falta. */
function soliss_nofoto($label, $ratio = '16/9', $extra = '', $lema = '') {
    $nota = current_user_can('edit_theme_options') ? '<small>Falta: ' . esc_html($label) . '</small>' : '';
    if ($lema !== '') {
        $nota = '<b class="nf-l">' . esc_html($lema) . '</b>' . $nota;
    }
    return '<div class="nofoto' . ($lema !== '' ? ' lema' : '') . '" style="aspect-ratio:' . esc_attr($ratio) . ';' . esc_attr($extra) . '"><img src="' . soliss_img('club/escudo-claro.png') . '" alt="" loading="lazy">' . $nota . '</div>';
}

/* Foto "de verdad" si existe el archivo assets/img/fotos/<nombre>.jpg|png|webp; si no, bloque con el escudo */
function soliss_photo($slug, $label, $ratio = '16/9', $extra = '', $lema = '') {
    $dir = get_template_directory() . '/assets/img/fotos/';
    foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
        if (file_exists($dir . $slug . '.' . $ext)) {
            return '<img class="foto" src="' . esc_url(get_template_directory_uri() . '/assets/img/fotos/' . $slug . '.' . $ext . '?v=' . filemtime($dir . $slug . '.' . $ext)) . '" alt="' . esc_attr($label) . '" loading="lazy" style="aspect-ratio:' . esc_attr($ratio) . ';' . esc_attr($extra) . '">';
        }
    }
    return soliss_nofoto($label, $ratio, $extra, $lema);
}

/* La dirección lleva la fecha del archivo: al cambiar una foto con el mismo nombre se ve al momento */
function soliss_photo_url($slug) {
    $dir = get_template_directory() . '/assets/img/fotos/';
    foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
        if (file_exists($dir . $slug . '.' . $ext)) {
            return get_template_directory_uri() . '/assets/img/fotos/' . $slug . '.' . $ext . '?v=' . filemtime($dir . $slug . '.' . $ext);
        }
    }
    return '';
}

function soliss_social() {
    return [
        'instagram' => soliss_opt('instagram', 'https://www.instagram.com/bmpozuelocva'),
        'x'        => soliss_opt('x', 'https://x.com/BMPozueloCva'),
        'facebook' => soliss_opt('facebook', 'https://www.facebook.com/p/Balonmano-Pozuelo-de-Calatrava-61554418262316/'),
        'youtube'  => soliss_opt('youtube', 'https://www.youtube.com/@bmpozuelocva'),
        'whatsapp' => soliss_opt('whatsapp', SOLISS_WHATSAPP),
    ];
}

function soliss_email() {
    return soliss_opt('email', 'balonmanopozuelocva@gmail.com');
}

function soliss_phone() {
    return soliss_opt('telefono', '666 67 66 86');
}

/* Equipos del club (tarjetas de la portada y de Equipos) */
function soliss_teams() {
    return [
        'primera' => ['t' => 'Soliss BM Pozuelo', 'b' => 'Liga Guerreras Iberdrola', 'e' => '',
            'l' => 'Primer equipo femenino del club y máxima categoría del balonmano español desde 2026.'],
        'masc' => ['t' => 'Limobel BM Pozuelo', 'b' => 'Primera Nacional masculina', 'e' => '',
            'l' => 'Primer equipo masculino del club, en Primera Nacional tras su ascenso en 2022.'],
        'filial' => ['t' => 'Ayto. Carrión · BM Pozuelo', 'b' => 'División de Honor Plata femenina', 'e' => '',
            'l' => 'Segundo equipo femenino nacional del club, antesala del primer equipo. Compite como Carrión-Pozuelo.'],
        'reg' => ['t' => 'Equipos regionales', 'b' => 'Territorial, juvenil, cadete e infantil', 'e' => '',
            'l' => 'Los equipos federados que compiten en categorías autonómicas y alimentan a los equipos nacionales.'],
        'cantera' => ['t' => 'Cantera y Escuela', 'b' => 'Alevín, benjamín y prebenjamín', 'e' => '⚪',
            'l' => 'La base del club: escuelas deportivas donde los más pequeños aprenden balonmano y valores.'],
    ];
}

function soliss_team_head($key, $lead = '') {
    $t = soliss_teams();
    $m = isset($t[$key]) ? $t[$key] : ['t' => '', 'b' => '', 'l' => ''];
    $lead = $lead !== '' ? $lead : $m['l'];
    echo '<div class="pgh"><div class="w"><div class="crumb"><a href="' . esc_url(soliss_route('home')) . '" data-p="home">Inicio</a> / <a href="' . esc_url(soliss_route('equipos')) . '" data-p="equipos">Equipos</a> / ' . esc_html($m['t']) . '</div>';
    echo '<span class="bd o">' . esc_html($m['b']) . '</span><h1>' . esc_html($m['t']) . '</h1><p>' . esc_html($lead) . '</p></div></div>';
}

function soliss_team_tabs($active) {
    echo '<div class="w"><div class="row eqn">';
    foreach (soliss_teams() as $k => $m) {
        echo '<a class="btn ' . ($k === $active ? 'p' : 's') . ' sm" href="' . esc_url(soliss_route($k)) . '" data-p="' . esc_attr($k) . '">' . esc_html($m['t']) . '</a>';
    }
    echo '</div></div>';
}

/* ---------- Escudos de los rivales (nombre RFEBM -> archivo local) ---------- */
function soliss_crest($raw) {
    $map = [
        'POZUELO' => '', 'BERA BERA' => 'bera-bera', 'BETI' => 'beti-onak', 'COSTA DEL SOL' => 'costa-del-sol', 'ELDA' => 'elda',
        'ELCHE' => 'elche', 'GRAFOMETAL' => 'grafometal-la-rioja', 'GRAN CANARIA' => 'gran-canaria', 'GRANOLLERS' => 'granollers',
        'LOBAS' => 'lobas-oviedo', 'MORVEDRE' => 'morvedre', 'PORRI' => 'porrino', 'ZONZAMAS' => 'zonzamas', 'GUARD' => 'atletico-guardes',
        // División de Honor Plata
        'AGUSTINOS' => 'agustinos', 'CIUDAD IMPERIAL' => 'ciudad-imperial', 'ESTUDIANTES' => 'estudiantes', 'CASERIO' => 'caserio', 'CASERÍO' => 'caserio',
        'MIJAS' => 'mijas', 'T-MARAVILLA' => 'melilla-maravilla', 'ALCOBENDAS' => 'alcobendas', 'SANSE' => 'sanse', 'MONTEQUINTO' => 'montequinto',
        'ABARANERA' => 'abaranera', 'URCI' => 'urci',
        // Primera Nacional
        'VIRGEN DE LA VICTORIA' => 'melilla-virgen', 'AGRINOVA' => 'agrinova-vicar', 'TROPS' => 'trops-malaga', 'HOSTEL CLEANING' => 'bm-malaga', 'BM. MALAGA' => 'bm-malaga',
        'KUTXABANK' => 'cordoba', 'CAJASUR' => 'cordoba', 'MOGUER' => 'moguer', 'ALGECIRAS' => 'algeciras', 'PALMA DEL RIO' => 'ars-palma',
        'BOLAÑOS' => 'bolanos', 'PROIN' => 'triana', 'CANTERA SUR' => 'cantera-sur',
    ];
    $u = mb_strtoupper($raw, 'UTF-8');
    foreach ($map as $needle => $file) {
        if (mb_strpos($u, $needle) !== false) {
            if ($file === '') {
                return '<img class="rc rc-us" src="' . soliss_img('club/escudo-claro.png') . '" alt="" loading="lazy">';
            }
            return '<img class="rc" src="' . soliss_img('rivales/' . $file . '.png') . '" alt="" loading="lazy">';
        }
    }
    return '<span class="rc rc-t">' . esc_html(soliss_initials(soliss_team_name($raw))) . '</span>';
}

/* Iniciales de un equipo sin escudo: «Fundación Agustinos Alicante» → FAA */
function soliss_initials($name) {
    $w = array_values(array_filter(preg_split('/[^\p{L}]+/u', $name), function ($x) {
        return mb_strlen($x) > 2 && !in_array(mb_strtolower($x), ['del', 'las', 'los', 'club', 'cbm', 'balonmano', 'ciudad', 'asoc'], true);
    }));
    if (!$w) {
        $w = [$name];
    }
    if (count($w) === 1) {
        return mb_strtoupper(mb_substr($w[0], 0, 3));
    }
    return mb_strtoupper(implode('', array_map(function ($x) { return mb_substr($x, 0, 1); }, array_slice($w, 0, 3))));
}

/* Textos en mayúsculas de la RFEBM → escritura normal: siglas, preposiciones y tildes */
function soliss_nice($raw) {
    static $sig = ['BM', 'CBM', 'CB', 'CD', 'HC', 'CAB', 'ARS', 'ARZ', 'AD', 'UD', 'CDE'];
    static $til = [
        'fundacion' => 'Fundación', 'almeria' => 'Almería', 'malaga' => 'Málaga', 'carrion' => 'Carrión', 'caserio' => 'Caserío', 'rio' => 'Río',
        'vicar' => 'Vícar', 'asis' => 'Asís', 'pabellon' => 'Pabellón', 'jose' => 'José', 'perez' => 'Pérez', 'cordoba' => 'Córdoba', 'cadiz' => 'Cádiz',
        'bartolome' => 'Bartolomé', 'encarnacion' => 'Encarnación', 'garcia' => 'García', 'martinez' => 'Martínez', 'lopez' => 'López', 'sebastian' => 'Sebastián',
    ];
    $t = preg_replace(['/\s+/u', '/\(\s+/u', '/\s+\)/u'], [' ', '(', ')'], trim((string) $raw));
    $out = [];
    foreach (explode(' ', $t) as $i => $w) {
        if (!preg_match('/^([^\p{L}\p{N}]*)(.*?)([^\p{L}\p{N}]*)$/us', $w, $m) || $m[2] === '') {
            $out[] = $w;
            continue;
        }
        $core = $m[2];
        $low = mb_strtolower($core, 'UTF-8');
        $sin = mb_strtoupper(str_replace('.', '', $core), 'UTF-8');
        $prev = $i > 0 ? mb_strtolower($out[$i - 1], 'UTF-8') : '';
        if (in_array($sin, $sig, true)) {
            $out[] = $m[1] . $sin;
            continue;
        }
        if ($i > 0 && (in_array($low, ['de', 'del', 'y', 'e', 'en'], true) || ($prev === 'de' && in_array($low, ['la', 'las', 'los', 'el'], true)))) {
            $core = $low;
        } elseif (isset($til[$low])) {
            $core = $til[$low];
        } elseif (preg_match("/^d['’](.+)$/u", $low, $d)) {
            $core = "d'" . mb_convert_case($d[1], MB_CASE_TITLE, 'UTF-8');
        } else {
            $core = preg_replace_callback('/\p{L}+/u', function ($x) { return mb_convert_case($x[0], MB_CASE_TITLE, 'UTF-8'); }, $low);
        }
        $out[] = $m[1] . $core . $m[3];
    }
    return implode(' ', $out);
}

function soliss_team_name($raw) {
    static $names = [
        'SOLISS BM POZUELO DE CVA' => 'Soliss BM Pozuelo', 'SUPER AMARA BERA BERA' => 'Super Amara Bera Bera', 'CBM ELCHE' => 'CBM Elche',
        'BALONMAN ATLÉTICO GUARDÉS' => 'BM Atlético Guardés', 'COSTA DEL SOL MÁLAGA' => 'Costa del Sol Málaga', 'ELDA PRESTIGIO' => 'Elda Prestigio',
        'REPLASA BETI-ONAK' => 'Replasa Beti-Onak', 'GRAFOMETAL SPORTING LA RIOJA' => 'Grafometal Sporting La Rioja', 'C.BM. MORVEDRE' => 'CBM Morvedre',
        'ROCASA GRAN CANARIA' => 'Rocasa Gran Canaria', 'KH-7 BM. GRANOLLERS' => 'KH-7 BM Granollers',
        'CONSERVAS ORBE ZENDAL BM PORRIÑO' => 'Conservas Orbe Zendal BM Porriño', 'LOBAS ALIMERKA OVIEDO' => 'Lobas Alimerka Oviedo',
        'ZONZAMAS PLUS CAR LANZAROTE' => 'Zonzamas Plus Car Lanzarote',
        'AYTO CARRION - BM POZUELO DE CVA.' => 'Ayto. Carrión – BM Pozuelo', 'LIMOBEL BM POZUELO DE CVA' => 'Limobel BM Pozuelo',
        'HOSTEL CLEANING. BM. MALAGA.' => 'Hostel Cleaning BM Málaga', 'AGRINGENIA ASOC. ABARANERA' => 'Agringenia Asoc. Abaranera',
    ];
    $k = trim($raw);
    return isset($names[$k]) ? $names[$k] : soliss_nice($k);
}

function soliss_is_us($raw) {
    return mb_stripos($raw, 'POZUELO') !== false;
}

/* ---------- Partidos (datos de la RFEBM, ver inc/rfebm.php) ---------- */
function soliss_date_label($ts) {
    $meses = soliss_is_en() ? ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'] : ['ENE', 'FEB', 'MAR', 'ABR', 'MAY', 'JUN', 'JUL', 'AGO', 'SEP', 'OCT', 'NOV', 'DIC'];
    return wp_date('j', $ts) . ' ' . $meses[(int) wp_date('n', $ts) - 1];
}

function soliss_day_label($ts) {
    if (soliss_is_en()) {
        $dias = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        $meses = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        return $dias[(int) wp_date('w', $ts)] . ' ' . wp_date('j', $ts) . ' ' . $meses[(int) wp_date('n', $ts) - 1];
    }
    $dias = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];
    $meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    return $dias[(int) wp_date('w', $ts)] . ' ' . wp_date('j', $ts) . ' ' . $meses[(int) wp_date('n', $ts) - 1];
}

function soliss_venue($raw) {
    return soliss_nice($raw);
}

function soliss_score_text($m) {
    return ($m['gl'] !== null && $m['gv'] !== null) ? ($m['gl'] . ' – ' . $m['gv']) : '';
}

/* Fila de partido con el diseño del club */
function soliss_match_row($m, $buttons = true) {
    $home = soliss_is_us($m['local']);
    $title = soliss_team_name($m['local']) . ' – ' . soliss_team_name($m['visitante']);
    $done = ($m['estado'] === 'Finalizado');
    $hora = $m['hora_ok'] ? $m['hora'] . ' H' : 'Hora por confirmar';
    $color = $home ? 'var(--rd)' : '#2563eb';
    $out = '<div class="cd it" style="border-left-color:' . $color . '">';
    $out .= '<div><div class="f" style="font-size:1.1rem">' . esc_html(soliss_date_label($m['ts'])) . '</div><small class="mu">' . esc_html($done ? 'Finalizado' : $hora) . '</small></div>';
    $out .= '<div><b>' . esc_html($title) . '</b>';
    if ($done) {
        $out .= ' <span class="bd o">' . esc_html(soliss_score_text($m)) . '</span>';
    }
    $out .= '<br><small class="mu"> ' . esc_html(soliss_venue($m['lugar'])) . ' · Jornada ' . (int) $m['jornada'] . ($home ? ' · Local' : ' · Visitante') . '</small></div>';
    $out .= '<div class="row">';
    if ($buttons && !$done) {
        if ($home) {
            $out .= '<button class="btn p sm" onclick="cl(\'entradas\',' . esc_attr(wp_json_encode($title)) . ')">Entradas</button>';
            $out .= '<button class="btn s sm" onclick="cl(\'asistencia\')">Asistencia</button>';
        } else {
            $out .= '<span class="bd">Fuera de casa</span>';
        }
    }
    $out .= '</div></div>';
    return $out;
}

/* Datos de partidos para el calendario de JavaScript */
function soliss_js_matches() {
    $out = [];
    foreach (soliss_our_matches() as $m) {
        $out[] = [
            'y' => (int) wp_date('Y', $m['ts']), 'm' => (int) wp_date('n', $m['ts']) - 1, 'd' => (int) wp_date('j', $m['ts']),
            'h' => $m['hora_ok'] ? $m['hora'] : '', 'tit' => soliss_team_name($m['local']) . ' – ' . soliss_team_name($m['visitante']),
            'lugar' => soliss_venue($m['lugar']), 'estado' => $m['estado'], 'res' => soliss_score_text($m),
            'j' => (int) $m['jornada'], 'home' => soliss_is_us($m['local']),
        ];
    }
    return $out;
}

/* ---------- Tabla de clasificación con el diseño del club ---------- */
function soliss_standings_html($rows) {
    $h = '<div class="tw"><table class="std"><thead><tr><th>#</th><th>Equipo</th><th>PT</th><th>PJ</th><th>PG</th><th>PE</th><th>PP</th><th>GF</th><th>GC</th><th>DIF</th></tr></thead><tbody>';
    foreach ($rows as $r) {
        $us = soliss_is_us($r['equipo']);
        $h .= '<tr' . ($us ? ' class="us"' : '') . '><td>' . (int) $r['pos'] . '</td><td class="tmn"><span class="rcw">' . soliss_crest($r['equipo']) . '</span>' . esc_html(soliss_team_name($r['equipo'])) . '</td>'
            . '<td><b>' . (int) $r['pt'] . '</b></td><td>' . (int) $r['pj'] . '</td><td>' . (int) $r['pg'] . '</td><td>' . (int) $r['pe'] . '</td><td>' . (int) $r['pp'] . '</td>'
            . '<td>' . (int) $r['gf'] . '</td><td>' . (int) $r['gc'] . '</td><td>' . ((int) $r['dif'] > 0 ? '+' : '') . (int) $r['dif'] . '</td></tr>';
    }
    return $h . '</tbody></table></div>';
}

/* Tarjeta de persona del cuerpo técnico */
function soliss_staff_card($s) {
    $s += ['foto' => '', 'nombre' => '', 'rol' => ''];
    $img = $s['foto'] ? '<img src="' . soliss_img('plantilla/' . $s['foto']) . '" alt="' . esc_attr($s['nombre']) . '" loading="lazy">' : soliss_nofoto('foto de ' . $s['nombre'], '3/4', 'height:100%;border-radius:0');
    return '<div class="cd pc"><div class="v">' . $img . '</div><div class="b"><h4>' . esc_html($s['nombre']) . '</h4><small class="mu">' . esc_html($s['rol']) . '</small></div></div>';
}

/* Tarjeta de jugadora: al pulsar enseña su ficha en la propia tarjeta */
function soliss_player_card($p) {
    $p += ['grupo' => '', 'nombre' => '', 'dorsal' => '', 'posicion' => '', 'foto' => '', 'altura' => '', 'lugar' => '', 'pais' => '', 'bandera' => '', 'instagram' => '', 'procedencia' => '', 'detalle_publico' => true];
    $foto = $p['foto'] ? '<img src="' . soliss_img('plantilla/' . $p['foto']) . '" alt="' . esc_attr($p['nombre']) . ', dorsal ' . (int) $p['dorsal'] . '" loading="lazy">' : soliss_nofoto('foto de ' . $p['nombre'], '3/4', 'height:100%;border-radius:0');
    $alt = !empty($p['foto']) && file_exists(get_template_directory() . '/assets/img/plantilla/alt/' . $p['foto']) ? '<img class="f2" data-src="' . soliss_img('plantilla/alt/' . $p['foto']) . '" alt="">' : '';
    $li = '';
    if (!empty($p['detalle_publico'])) {
        $lugar = ($p['lugar'] && $p['lugar'] !== $p['pais']) ? $p['lugar'] . ' · ' . $p['pais'] : $p['pais'];
        if ($p['altura']) $li .= '<li>' . esc_html($p['altura']) . ' m</li>';
        if ($lugar) $li .= '<li>' . esc_html(trim($p['bandera'] . ' ' . $lugar)) . '</li>';
        if ($p['procedencia']) $li .= '<li>Procede de ' . esc_html($p['procedencia']) . '</li>';
        if ($p['instagram']) $li .= '<li><a href="https://www.instagram.com/' . esc_attr($p['instagram']) . '" target="_blank" rel="noopener" onclick="event.stopPropagation()">@' . esc_html($p['instagram']) . '</a></li>';
    }
    $abre = $li ? ' hv ab" tabindex="0" role="button" aria-expanded="false" onclick="ficha(this)" onkeydown="if(event.target===this&&(event.key===\'Enter\'||event.key===\' \')){event.preventDefault();ficha(this)}"' : '"';
    return '<div class="cd pc' . $abre . ' data-g="' . esc_attr($p['grupo']) . '"><div class="v"><span class="dz">' . (int) $p['dorsal'] . '</span>' . $foto . $alt . ($li ? '<ul class="pcx">' . $li . '</ul>' : '') . '</div><div class="b"><h4>' . esc_html($p['nombre']) . '</h4><small class="mu">' . esc_html($p['posicion']) . '</small></div></div>';
}

/* ---------- Patrocinadores: datos del archivo + enlaces escritos en Ajustes ---------- */
function soliss_sponsors($todos = false) {
    $o = get_option('soliss_options', []);
    $urls = (is_array($o) && isset($o['sp']) && is_array($o['sp'])) ? $o['sp'] : [];
    $out = [];
    foreach (soliss_data('patrocinadores') as $s) {
        $k = sanitize_title($s['nombre']);
        if (!empty($urls[$k])) {
            $s['url'] = $urls[$k];
        }
        $s['key'] = $k;
        if (!$todos && !empty($s['oculto'])) {
            continue;
        }
        $out[] = $s;
    }
    return $out;
}

/* ---------- Tabla de goleadoras ---------- */
function soliss_scorers_html($rows, $limit = 20) {
    $h = '<div class="tw"><table class="std"><thead><tr><th>#</th><th>Jugadora</th><th>Equipo</th><th>Goles</th><th>PJ</th><th>Media</th></tr></thead><tbody>';
    foreach (array_slice($rows, 0, $limit) as $r) {
        $us = soliss_is_us($r['equipo']);
        $h .= '<tr' . ($us ? ' class="us"' : '') . '><td>' . (int) $r['pos'] . '</td><td class="tmn">' . esc_html(mb_convert_case(mb_strtolower($r['jugadora'], 'UTF-8'), MB_CASE_TITLE, 'UTF-8')) . '</td>'
            . '<td class="tmn"><span class="rcw">' . soliss_crest($r['equipo']) . '</span>' . esc_html(soliss_team_name($r['equipo'])) . '</td>'
            . '<td><b>' . (int) $r['goles'] . '</b></td><td>' . (int) $r['pj'] . '</td><td>' . esc_html(number_format((float) $r['media'], 2, ',', '')) . '</td></tr>';
    }
    return $h . '</tbody></table></div>';
}

/* ---------- Buscador ---------- */
function soliss_norm($s) {
    return remove_accents(mb_strtolower((string) $s, 'UTF-8'));
}

function soliss_search($q) {
    $qn = soliss_norm(trim($q));
    $out = [];
    if ($qn === '') return $out;
    $add = function ($group, $title, $url, $extra = '') use (&$out, $qn) {
        $hay = $title . ' ' . $extra . (soliss_is_en() ? ' ' . soliss_en_o_igual($title) . ' ' . soliss_en_o_igual($extra) : '');
        if (mb_strpos(soliss_norm($hay), $qn) !== false) {
            $out[$group][] = ['t' => $title, 'u' => $url, 'x' => $extra];
        }
    };
    $pages = [
        ['Inicio', 'home', 'portada principal'], ['El club', 'club', 'historia hitos logros palmares junta directiva organigrama instalaciones pabellon documentos valores compromiso social campus spartan'],
        ['Equipos', 'equipos', 'todos los equipos'], ['Soliss BM Pozuelo', 'primera', 'primer equipo plantilla jugadoras liga guerreras iberdrola altas bajas cuerpo tecnico goleadoras'],
        ['Limobel BM Pozuelo', 'masc', 'primera nacional masculino'], ['Ayto. Carrión · BM Pozuelo', 'filial', 'division de honor plata femenina filial carrion'],
        ['Equipos regionales', 'reg', 'juvenil cadete infantil territorial segunda nacional'], ['Cantera y Escuela', 'cantera', 'alevin benjamin prebenjamin escuela horarios inscripcion'],
        ['Calendario de partidos', 'calendario', 'proximos partidos fechas horarios entradas asistencia eventos agenda'], ['Competición y resultados', 'resultados', 'clasificacion goleadoras resultados jornadas'],
        ['Noticias', 'noticias', 'actualidad cronicas prensa'], ['Redes y blog', 'blog', 'instagram youtube twitter facebook whatsapp'],
        ['Socios', 'socios', 'hazte socio cluber carnet abono ventajas'], ['Tienda oficial', 'tienda', 'ropa merchandising camiseta polo chandal sudadera tallas medidas apoyo apoyar cantera cromos fondos catalogo'],
        ['Patrocinadores', 'patro', 'colaboradores empresas hazte patrocinador dosier'], ['Contacto', 'contacto', 'email telefono direccion donde estamos mapa'],
        ['Aviso legal', 'aviso', 'legal condiciones de uso propiedad intelectual'], ['Política de privacidad', 'privacidad', 'datos personales proteccion de datos rgpd derechos'],
        ['Política de cookies', 'cookies', 'cookies privacidad consentimiento'], ['Condiciones de venta y devoluciones', 'condiciones', 'compras envios devoluciones desistimiento tienda pedidos'], ['Devoluciones y desistimiento', 'devoluciones', 'devolver devolucion cambio reembolso desistimiento garantia formulario'],
    ];
    foreach ($pages as $p) $add('Secciones', $p[0], soliss_route($p[1]), $p[2]);
    foreach (soliss_data('jugadoras') as $j) $add('Plantilla', $j['nombre'] . ' · dorsal ' . $j['dorsal'], soliss_route('primera'), $j['posicion']);
    foreach (soliss_data('staff') as $j) $add('Cuerpo técnico', $j['nombre'], soliss_route('primera'), $j['rol']);
    foreach (soliss_sponsors() as $s) $add('Patrocinadores', $s['nombre'], soliss_route('patro'));
    if (function_exists('tribe_get_events')) {
        foreach (tribe_get_events(['posts_per_page' => 60, 'ends_after' => 'now', 'eventDisplay' => 'custom', 'order' => 'ASC']) as $pe) $add('Eventos', get_the_title($pe), get_permalink($pe));
    }
    if (class_exists('WooCommerce')) {
        $pq = new WP_Query(['post_type' => 'product', 's' => soliss_is_en() ? '' : $q, 'posts_per_page' => soliss_is_en() ? 100 : 8, 'post_status' => 'publish', 'no_found_rows' => true]);
        foreach ($pq->posts as $pp) {
            if (soliss_is_en() && mb_strpos(soliss_norm(get_the_title($pp) . ' ' . soliss_en_o_igual(get_the_title($pp))), $qn) === false) continue;
            $out['Tienda'][] = ['t' => get_the_title($pp), 'u' => get_permalink($pp), 'x' => ''];
        }
        wp_reset_postdata();
    } else {
        foreach (soliss_data('productos') as $p) $add('Tienda', $p['nombre'], soliss_route('tienda'));
    }
    return $out;
}


/* Precio con el formato del idioma: 52,42 € / €52.42 */
function soliss_euros($n) {
    $dec = abs($n - round($n)) < .005 ? 0 : 2;
    return soliss_is_en() ? '€' . number_format($n, $dec, '.', ',') : number_format($n, $dec, ',', '.') . ' €';
}

/* ---------- Iconos sencillos (SVG) ---------- */
function soliss_icon($name, $size = 18) {
    $p = [
        'search' => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/>',
        'bag' => '<path d="M5 8h14l-1 12H6L5 8z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
        'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'vuelta' => '<path d="M9 14L4 9l5-5"/><path d="M4 9h10.5a5.5 5.5 0 0 1 0 11H11"/>',
        'pin' => '<path d="M12 21s7-6.2 7-11a7 7 0 0 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
        'theme' => '<circle cx="12" cy="12" r="8"/><path d="M12 4a8 8 0 0 1 0 16z" fill="currentColor"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
        'phone' => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>',
        'ticket' => '<path d="M3 9V7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2a3 3 0 0 0 0 6v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2a3 3 0 0 0 0-6z"/><path d="M13 5v2M13 11v2M13 17v2"/>',
        'check' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M9 16l2 2 4-4"/>',
        'tag' => '<path d="M20.6 13.4l-7.2 7.2a2 2 0 0 1-2.8 0L2 12V2h10l8.6 8.6a2 2 0 0 1 0 2.8z"/><circle cx="7" cy="7" r="1.2"/>',
        'case' => '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
        'card' => '<rect x="2" y="5" width="20" height="14" rx="2"/><circle cx="8" cy="11" r="2"/><path d="M5 16c.6-1.6 1.7-2.3 3-2.3s2.4.7 3 2.3M14 10h5M14 14h5"/>',
        'heart' => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21.2l7.8-7.7 1-1.1a5.5 5.5 0 0 0 0-7.8z"/>',
        'cal' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M12 13v6M9 16h6"/>',
        'play' => '<path d="M8 5l11 7-11 7V5z" fill="currentColor"/>',
        'tv' => '<rect x="2" y="6" width="20" height="13" rx="2"/><path d="M8 2l4 4 4-4M8 22h8"/>',
        'bolt' => '<path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/>',
        'shirt' => '<path d="M8 3l4 2 4-2 5 4-3 4-2-1v11H8V10l-2 1-3-4 5-4z"/>',
        'flag' => '<path d="M5 22V3M5 4h13l-2.5 4L18 12H5"/>',
        'share' => '<circle cx="18" cy="5" r="2.6"/><circle cx="6" cy="12" r="2.6"/><circle cx="18" cy="19" r="2.6"/><path d="M8.4 10.8l7.2-4.4M8.4 13.2l7.2 4.4"/>',
        'link' => '<path d="M10 14a4.5 4.5 0 0 0 6.4 0l3-3a4.5 4.5 0 0 0-6.4-6.4l-1.2 1.2M14 10a4.5 4.5 0 0 0-6.4 0l-3 3A4.5 4.5 0 0 0 11 19.4l1.2-1.2"/>',
        'star' => '<path d="M12 2.8l2.8 5.8 6.4.9-4.6 4.5 1.1 6.3L12 17.3l-5.7 3 1.1-6.3L2.8 9.5l6.4-.9L12 2.8z"/>',
        'down' => '<path d="M12 3v12M7 10l5 5 5-5M4 21h16"/>',
        'truck' => '<path d="M2 6h12v11H2zM14 10h4l4 4v3h-8z"/><circle cx="7" cy="18.5" r="2"/><circle cx="18" cy="18.5" r="2"/>',
        'ruler' => '<path d="M3 16L16 3l5 5L8 21l-5-5z"/><path d="M7 12l2 2M10 9l2 2M13 6l2 2"/>',
        'shield' => '<path d="M12 2l8 3v7c0 5-3.4 8.4-8 10-4.6-1.6-8-5-8-10V5l8-3z"/>',
        'home' => '<path d="M3 11l9-7 9 7"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
    ];
    return '<svg class="svg-i" viewBox="0 0 24 24" width="' . (int) $size . '" height="' . (int) $size . '" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . (isset($p[$name]) ? $p[$name] : '') . '</svg>';
}

/* ---------- Galería de fotos (archivos galeria-1.jpg, galeria-2.jpg… en assets/img/fotos) ---------- */
function soliss_gallery_html($max = 8) {
    $files = glob(get_template_directory() . '/assets/img/fotos/galeria-*.{jpg,jpeg,png,webp}', GLOB_BRACE);
    if (!$files) return '';
    natsort($files);
    $h = '<div class="gal">';
    $i = 0;
    foreach (array_slice(array_values($files), 0, $max) as $f) {
        $h .= '<a class="g' . ($i === 0 ? ' big' : '') . '" href="' . esc_url(get_template_directory_uri() . '/assets/img/fotos/' . basename($f)) . '" target="_blank" rel="noopener"><img src="' . esc_url(get_template_directory_uri() . '/assets/img/fotos/' . basename($f)) . '" alt="Momentos del club" loading="lazy"></a>';
        $i++;
    }
    return $h . '</div>';
}

/* ---------- Marcador del próximo partido ---------- */
function soliss_next_card($nm) {
    if (!$nm) {
        return '';
    }
    $h = '<div class="sb"><div class="sb-i"><div class="sb-l"><span class="k">Liga Guerreras Iberdrola</span><h3>Próximo partido</h3><span class="bd">Jornada ' . (int) $nm['jornada'] . '</span></div>';
    $h .= '<div class="sb-c"><div class="sb-t"><span class="rcw big">' . soliss_crest($nm['local']) . '</span><b>' . esc_html(soliss_team_name($nm['local'])) . '</b></div>';
    $h .= '<div class="sb-m"><span>' . esc_html(soliss_day_label($nm['ts'])) . '</span><strong>' . ($nm['hora_ok'] ? esc_html($nm['hora']) : '—') . '</strong><small>' . ($nm['hora_ok'] ? 'horas' : 'hora por confirmar') . '</small></div>';
    $h .= '<div class="sb-t"><span class="rcw big">' . soliss_crest($nm['visitante']) . '</span><b>' . esc_html(soliss_team_name($nm['visitante'])) . '</b></div></div>';
    $h .= '<div class="sb-r"><p>' . soliss_icon('pin', 16) . ' ' . esc_html(soliss_venue($nm['lugar'])) . '</p>';
    /* Sin botón de entradas: ya está arriba a la derecha en todas las páginas. Guardar en el calendario es la única acción. */
    $h .= '<a class="btn p" href="' . esc_url(soliss_ics_url('lgi', (int) $nm['jornada'])) . '">' . soliss_icon('cal', 17) . ' Guardar en mi calendario</a>';
    return $h . '</div></div></div>';
}
/* ---------- Partido en el calendario (tarjeta) ---------- */
function soliss_fixture($m, $buttons = true, $comp = 'lgi') {
    $home = soliss_is_us($m['local']);
    $done = ($m['estado'] === 'Finalizado' && $m['gl'] !== null);
    $cls = 'fx ' . ($home ? 'home' : 'away');
    if ($done) {
        $our = $home ? $m['gl'] : $m['gv'];
        $opp = $home ? $m['gv'] : $m['gl'];
        $cls .= $our > $opp ? ' w' : ($our < $opp ? ' l' : ' d');
    }
    $title = soliss_team_name($m['local']) . ' – ' . soliss_team_name($m['visitante']);
    $h = '<article class="' . $cls . '" data-h="' . ($home ? 'home' : 'away') . '">';
    $h .= '<div class="fx-d"><b>' . esc_html(wp_date('j', $m['ts'])) . '</b><span>' . esc_html(mb_substr(soliss_date_label($m['ts']), -3)) . '</span><small>' . esc_html(mb_substr(soliss_day_label($m['ts']), 0, 3)) . '</small></div>';
    $h .= '<div class="fx-t"><div class="fx-team"><span class="rcw big">' . soliss_crest($m['local']) . '</span><b>' . esc_html(soliss_team_name($m['local'])) . '</b></div>';
    $h .= '<div class="fx-m">' . ($done ? '<strong>' . esc_html(soliss_score_text($m)) . '</strong>' : '<strong>' . ($m['hora_ok'] ? esc_html($m['hora']) : 'VS') . '</strong>') . '</div>';
    $h .= '<div class="fx-team r"><b>' . esc_html(soliss_team_name($m['visitante'])) . '</b><span class="rcw big">' . soliss_crest($m['visitante']) . '</span></div></div>';
    $h .= '<div class="fx-i"><span>Jornada ' . (int) $m['jornada'] . '</span><span>' . soliss_icon('pin', 13) . ' ' . esc_html(soliss_venue($m['lugar'])) . '</span><em>' . ($home ? 'En casa' : 'Fuera') . '</em></div>';
    $h .= '<div class="fx-b">';
    if ($buttons && !$done && $home) {
        $h .= '<button class="btn p sm" onclick="cl(\'entradas\',' . esc_attr(wp_json_encode($title)) . ')">Entradas</button><button class="btn s sm" onclick="cl(\'asistencia\')">Asistencia</button>';
    } elseif (!$done) {
        $h .= '<a class="btn s sm" href="' . esc_url(soliss_ics_url($comp, (int) $m['jornada'])) . '" title="Guardar en mi calendario">' . soliss_icon('cal', 15) . ' Guardar</a>';
    } else {
        $h .= '<span class="res">' . ($cls && strpos($cls, ' w') !== false ? 'Victoria' : (strpos($cls, ' l') !== false ? 'Derrota' : 'Empate')) . '</span>';
    }
    return $h . '</div></article>';
}


function soliss_youtube_id($url) {
    return preg_match('~(?:youtu\.be/|[?&]v=|/embed/|/shorts/)([A-Za-z0-9_-]{11})~', (string) $url, $m) ? $m[1] : '';
}

/* Vídeo de YouTube que solo se carga si se aceptan las cookies */
function soliss_youtube_embed($url) {
    $id = soliss_youtube_id($url);
    if (!$id) return '';
    $bg = soliss_photo_url('partido-espartanas');
    return '<div class="rfe vid" data-src="https://www.youtube-nocookie.com/embed/' . esc_attr($id) . '" data-title="' . esc_attr(soliss_tr('Vídeo destacado del club')) . '" data-ratio="16/9"><div class="vid-p"' . ($bg ? ' style="background-image:linear-gradient(rgba(21,9,11,.62),rgba(21,9,11,.78)),url(\'' . esc_url($bg) . '\')"' : '') . '><span class="si big">' . soliss_icon('play', 26) . '</span><p>Este vídeo es de YouTube y puede usar cookies de terceros.</p><div class="row"><button class="btn p sm" onclick="ckSet(\'all\')">Aceptar cookies y ver</button> <a class="btn o sm" href="https://youtu.be/' . esc_attr($id) . '" target="_blank" rel="noopener">Ver en YouTube ↗</a></div></div></div>';
}

/* ---------- Logos de redes sociales (SVG) ---------- */
function soliss_social_icon($k, $size = 18) {
    $f = [
        'youtube' => 'M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2C0 8.1 0 12 0 12s0 3.9.5 5.8a3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1c.5-1.9.5-5.8.5-5.8s0-3.9-.5-5.8zM9.5 15.6V8.4l6.3 3.6-6.3 3.6z',
        'x' => 'M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z',
        'facebook' => 'M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z',
        'whatsapp' => 'M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.39-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.07c.15.2 2.1 3.2 5.08 4.49.71.3 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2-1.41.25-.69.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35M12.05 21.8h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.88 9.89-9.88 2.64 0 5.12 1.03 6.99 2.9a9.83 9.83 0 0 1 2.89 6.99c0 5.45-4.44 9.88-9.88 9.88M20.46 3.49A11.8 11.8 0 0 0 12.05 0C5.5 0 .16 5.34.16 11.89c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.9 11.9 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.89 0-3.18-1.24-6.17-3.48-8.42z',
    ];
    $a = 'class="svg-i" viewBox="0 0 24 24" width="' . (int) $size . '" height="' . (int) $size . '" aria-hidden="true"';
    if ($k === 'instagram') {
        return '<svg ' . $a . ' fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.4" cy="6.6" r="1" fill="currentColor" stroke="none"/></svg>';
    }
    return isset($f[$k]) ? '<svg ' . $a . ' fill="currentColor"><path d="' . $f[$k] . '"/></svg>' : '';
}

function soliss_social_label($k) {
    $l = ['instagram' => 'Instagram', 'youtube' => 'YouTube', 'x' => 'X', 'facebook' => 'Facebook', 'whatsapp' => 'Canal de WhatsApp'];
    return isset($l[$k]) ? $l[$k] : $k;
}

/* Franja de logos de patrocinadores que se desplaza sola. Cada logo cabe entero en su caja. */
function soliss_logo_band($list) {
    $h = '<div class="mq"><div class="mq-in">';
    for ($r = 0; $r < 2; $r++) {
        foreach ($list as $s) {
            $img = '<img src="' . soliss_img('patrocinadores/' . $s['logo']) . '" alt="' . ($r ? '' : esc_attr($s['nombre'])) . '" loading="lazy">';
            $cls = 'pill lgp' . (!empty($s['fondo_oscuro']) ? ' d' : '');
            $dup = $r ? ' aria-hidden="true"' . (!empty($s['url']) ? ' tabindex="-1"' : '') : '';
            $h .= !empty($s['url'])
                ? '<a class="' . $cls . '" href="' . esc_url($s['url']) . '" target="_blank" rel="noopener" title="' . esc_attr($s['nombre']) . '"' . $dup . '>' . $img . '</a>'
                : '<span class="' . $cls . '" title="' . esc_attr($s['nombre']) . '"' . $dup . '>' . $img . '</span>';
        }
    }
    return $h . '</div></div>';
}

/* Tarjetas de redes sociales con su logo */
function soliss_social_tiles() {
    $soc = soliss_social();
    $redes = [
        ['instagram', 'Instagram', '@bmpozuelocva'],
        ['youtube', 'YouTube', '@bmpozuelocva'],
        ['x', 'X', '@BMPozueloCva'],
        ['facebook', 'Facebook', 'Balonmano Pozuelo de Calatrava'],
        ['whatsapp', 'WhatsApp', 'Grupo premium y novedades'],
    ];
    $h = '<div class="gr cinco redes">';
    foreach ($redes as $r) {
        if (empty($soc[$r[0]])) {
            continue;
        }
        $h .= '<a class="cd hv rs" href="' . esc_url($soc[$r[0]]) . '" target="_blank" rel="noopener"><span class="si big">' . soliss_social_icon($r[0], 22) . '</span><div><b>' . esc_html($r[1]) . '</b><p class="mu">' . esc_html($r[2]) . '</p></div></a>';
    }
    return $h . '</div>';
}

/* ---------- Calendario mensual: partidos de la RFEBM + eventos de The Events Calendar ---------- */
function soliss_cal_types() {
    return [
        'liga'    => ['Liga Guerreras Iberdrola', '#b5121b'],
        'plata'   => ['Filial · DH Plata femenina', '#b8902b'],
        'primera' => ['Limobel · Primera Nacional', '#2563eb'],
        'evento'  => ['Eventos del club', '#059669'],
    ];
}

function soliss_cal_data() {
    $types = soliss_cal_types();
    $ev = [];
    foreach (['lgi' => 'liga', 'dhp' => 'plata', 'pnm' => 'primera'] as $comp => $ty) {
        foreach (soliss_our_matches($comp) as $m) {
            $home = soliss_is_us($m['local']);
            $done = ($m['estado'] === 'Finalizado' && $m['gl'] !== null);
            $ev[] = [
                'd' => wp_date('Y-m-d', $m['ts']), 'h' => $m['hora_ok'] ? $m['hora'] : '', 'ty' => $ty,
                'l' => soliss_team_name($m['local']), 'v' => soliss_team_name($m['visitante']),
                'cl' => soliss_crest($m['local']), 'cv' => soliss_crest($m['visitante']),
                'lugar' => soliss_venue($m['lugar']), 'j' => (int) $m['jornada'], 'res' => $done ? soliss_score_text($m) : '',
                'home' => $home, 'done' => $done, 'comp' => $types[$ty][0], 'ic' => $done ? '' : soliss_ics_url($comp, (int) $m['jornada']),
            ];
        }
    }
    if (post_type_exists('tribe_events')) {
        $palette = ['#7c3aed', '#0d9488', '#ea580c', '#db2777', '#4f46e5', '#65a30d'];
        $pi = 0;
        $posts = [];
        if (function_exists('tribe_get_events')) {
            $posts = tribe_get_events([
                'eventDisplay' => 'custom', 'posts_per_page' => 300,
                'start_date' => wp_date('Y-m-d', strtotime('-3 months')), 'end_date' => wp_date('Y-m-d', strtotime('+18 months')),
            ]);
        }
        if (!$posts) {
            $posts = get_posts(['post_type' => 'tribe_events', 'post_status' => 'publish', 'numberposts' => 300, 'meta_key' => '_EventStartDate', 'orderby' => 'meta_value', 'order' => 'ASC']);
        }
        foreach ($posts as $p) {
            if (function_exists('tribe_get_start_date')) {
                $start = tribe_get_start_date($p->ID, true, 'Y-m-d H:i:s');
                $end = tribe_get_end_date($p->ID, true, 'Y-m-d H:i:s');
                $allday = function_exists('tribe_event_is_all_day') ? (bool) tribe_event_is_all_day($p->ID) : false;
            } else {
                $start = get_post_meta($p->ID, '_EventStartDate', true);
                $end = get_post_meta($p->ID, '_EventEndDate', true);
                $allday = get_post_meta($p->ID, '_EventAllDay', true) === 'yes';
            }
            if (!$start) continue;
            $terms = wp_get_post_terms($p->ID, 'tribe_events_cat');
            $ty = 'evento';
            if (!empty($terms) && !is_wp_error($terms)) {
                $ty = 'cat-' . $terms[0]->slug;
                if (!isset($types[$ty])) {
                    $fijo = ['actos-del-club' => '#7c3aed', 'campus-y-torneos' => '#db2777', 'cantera-y-escuela' => '#ea580c', 'solidarios' => '#0d9488'];
                    $types[$ty] = [$terms[0]->name, isset($fijo[$terms[0]->slug]) ? $fijo[$terms[0]->slug] : $palette[$pi++ % count($palette)]];
                }
            }
            $s = strtotime($start);
            $e = $end ? strtotime($end) : $s;
            for ($t = strtotime(gmdate('Y-m-d', $s) . ' 00:00'), $n = 0; $t <= max($s, $e) && $n < 14; $t += DAY_IN_SECONDS, $n++) {
                $ev[] = ['d' => gmdate('Y-m-d', $t), 'h' => ($n === 0 && !$allday) ? gmdate('H:i', $s) : '', 'ty' => $ty, 't' => get_the_title($p),
                    'url' => get_permalink($p), 'lugar' => function_exists('tribe_get_venue') ? tribe_get_venue($p->ID) : '', 'comp' => $types[$ty][0]];
            }
        }
    }
    if (get_option('soliss_demo_cal') === '1') {
        $dm = soliss_demo_events();
        $ev = array_merge($ev, $dm['events']);
        foreach ($dm['types'] as $k => $t) {
            $types[$k] = $t;
        }
    }
    usort($ev, function ($a, $b) {
        return strcmp($a['d'] . $a['h'], $b['d'] . $b['h']);
    });
    $used = [];
    foreach ($ev as $e) $used[$e['ty']] = true;
    $leg = [];
    foreach ($types as $k => $t) {
        if (isset($used[$k]) || $k === 'liga') $leg[$k] = ['l' => $t[0], 'c' => $t[1]];
    }
    if (soliss_is_en()) {
        $tx = array_column($leg, 'l');
        foreach ($ev as $e) foreach (['t', 'comp', 'lugar'] as $k) if (!empty($e[$k])) $tx[] = $e[$k];
        $tx = soliss_tr_all(array_unique($tx));
        foreach ($ev as &$e) foreach (['t', 'comp', 'lugar'] as $k) if (!empty($e[$k])) $e[$k] = $tx[$e[$k]];
        unset($e);
        foreach ($leg as &$x) $x['l'] = $tx[$x['l']];
        unset($x);
    }
    return ['types' => $leg, 'events' => $ev];
}


/* Banda de fotos reales (no ocupa nada si no hay archivos) */
function soliss_band($slugs) {
    $h = '';
    foreach ($slugs as $s) {
        $u = soliss_photo_url($s);
        if ($u) $h .= '<span class="pb-i" style="background-image:url(\'' . esc_url_raw($u) . '\')"></span>';
    }
    return $h ? '<div class="pband n' . substr_count($h, 'pb-i') . '">' . $h . '</div>' : '';
}


/* ---------- Eventos de prueba del calendario (no se guardan en la base de datos; se activan en Ajustes) ---------- */
function soliss_demo_events() {
    $P = 'Pabellón Las Espartanas';
    $C = 'Pabellón de Carrión de Calatrava';
    $types = [
        'cat-cantera' => ['Cantera y escuela', '#7c3aed'], 'cat-solidarios' => ['Solidarios', '#0d9488'],
        'cat-actos' => ['Actos del club', '#ea580c'], 'cat-campus' => ['Campus y torneos', '#db2777'],
    ];
    $comp = ['liga' => 'Liga Guerreras Iberdrola', 'plata' => 'Filial · DH Plata femenina', 'primera' => 'Limobel · Primera Nacional'];
    $matches = [
        ['2026-11-14', '20:30', 'Soliss BM Pozuelo', 'Lobas Alimerka Oviedo', 'liga', 8, $P],
        ['2026-11-15', '12:00', 'Limobel BM Pozuelo', 'BM Bolaños', 'primera', 8, $P],
        ['2026-11-21', '17:00', 'Ayto. Carrión – BM Pozuelo', 'Casa Álvarez Ciudad Imperial', 'plata', 8, $C],
        ['2026-11-21', '19:00', 'Costa del Sol Málaga', 'Soliss BM Pozuelo', 'liga', 9, 'Málaga'],
        ['2026-11-22', '12:30', 'Caserío Ciudad Real', 'Limobel BM Pozuelo', 'primera', 9, 'Ciudad Real'],
        ['2026-11-28', '18:00', 'Soliss BM Pozuelo', 'Super Amara Bera Bera', 'liga', 10, $P],
        ['2026-11-28', '17:00', 'Fundación Agustinos Alicante', 'Ayto. Carrión – BM Pozuelo', 'plata', 9, 'Alicante'],
        ['2026-12-05', '19:30', 'Elda Prestigio', 'Soliss BM Pozuelo', 'liga', 11, 'Elda'],
        ['2026-12-06', '12:00', 'Limobel BM Pozuelo', 'Cajasol Sevilla BM Proin', 'primera', 10, $P],
        ['2026-12-12', '18:00', 'Soliss BM Pozuelo', 'Grafometal Sporting La Rioja', 'liga', 12, $P],
        ['2026-12-12', '17:00', 'Ayto. Carrión – BM Pozuelo', 'Club BM Estudiantes', 'plata', 10, $C],
        ['2026-12-19', '18:00', 'Soliss BM Pozuelo', 'Conservas Orbe Zendal BM Porriño', 'liga', 13, $P],
        ['2026-12-20', '12:00', 'Trops Málaga', 'Limobel BM Pozuelo', 'primera', 11, 'Málaga'],
    ];
    $ev = [];
    foreach ($matches as $m) {
        $ev[] = ['d' => $m[0], 'h' => $m[1], 'ty' => $m[4], 'l' => $m[2], 'v' => $m[3], 'cl' => soliss_crest($m[2]), 'cv' => soliss_crest($m[3]),
            'lugar' => $m[6], 'j' => $m[5], 'res' => '', 'home' => ($m[6] === $P || $m[6] === $C), 'done' => false, 'comp' => $comp[$m[4]] . ' (prueba)'];
    }
    $others = [
        ['2026-11-07', '11:00', 'Jornada de puertas abiertas de la Escuela', 'cat-cantera', $P, '2026-11-07'],
        ['2026-11-25', '12:00', 'Acto contra la violencia de género (25N)', 'cat-solidarios', $P, '2026-11-25'],
        ['2026-11-27', '20:00', 'Asamblea general de socios', 'cat-actos', 'Por confirmar', '2026-11-27'],
        ['2026-11-28', '10:30', 'Entrenamiento abierto de la cantera', 'cat-cantera', $P, '2026-11-28'],
        ['2026-12-11', '21:00', 'Cena de patrocinadores', 'cat-actos', 'Por confirmar', '2026-12-11'],
        ['2026-12-12', '', 'Recogida solidaria de juguetes', 'cat-solidarios', $P, '2026-12-12'],
        ['2026-12-13', '10:00', 'Concentración de porteras y porteros', 'cat-cantera', $C, '2026-12-13'],
        ['2026-12-19', '10:00', 'Torneo de Navidad benjamín y alevín', 'cat-campus', $C, '2026-12-19'],
        ['2026-12-20', '14:30', 'Comida de Navidad del club', 'cat-actos', 'Por confirmar', '2026-12-20'],
        ['2026-12-23', '17:00', 'Visita navideña al Hospital General', 'cat-solidarios', 'Hospital General de Ciudad Real', '2026-12-23'],
        ['2026-12-28', '09:00', 'Campus de Navidad', 'cat-campus', $P, '2026-12-30'],
    ];
    foreach ($others as $o) {
        for ($t = strtotime($o[0] . ' 12:00'), $n = 0; $t <= strtotime($o[5] . ' 12:00'); $t += DAY_IN_SECONDS, $n++) {
            $ev[] = ['d' => wp_date('Y-m-d', $t), 'h' => $n === 0 ? $o[1] : '', 'ty' => $o[3], 't' => $o[2], 'url' => '', 'lugar' => $o[4], 'comp' => $types[$o[3]][0] . ' (prueba)'];
        }
    }
    return ['types' => $types, 'events' => $ev];
}


/* ---------- Selector de idioma propio (usa los datos de TranslatePress, sin depender de su diseño) ---------- */
function soliss_lang_switch_html() {
    if (!class_exists('TRP_Translate_Press')) {
        return '';
    }
    try {
        global $TRP_LANGUAGE;
        $trp = TRP_Translate_Press::get_trp_instance();
        $settings = $trp->get_component('settings')->get_settings();
        $codes = isset($settings['publish-languages']) ? (array) $settings['publish-languages'] : [];
        if (count($codes) < 2) {
            return '';
        }
        $names = $trp->get_component('languages')->get_language_names($codes);
        $conv = $trp->get_component('url_converter');
        $cur = !empty($TRP_LANGUAGE) ? $TRP_LANGUAGE : (isset($settings['default-language']) ? $settings['default-language'] : '');
        $h = '';
        foreach ($codes as $c) {
            if ($c === $cur) {
                continue;
            }
            $url = $conv->get_url_for_language($c);
            $name = isset($names[$c]) ? $names[$c] : $c;
            $flag = defined('TRP_PLUGIN_URL') ? TRP_PLUGIN_URL . 'assets/images/flags/' . $c . '.png' : '';
            $h .= '<a class="si lang" href="' . esc_url($url) . '" hreflang="' . esc_attr(substr($c, 0, 2)) . '" title="' . esc_attr($name) . '" aria-label="' . esc_attr($name) . '" data-no-translation>'
                . ($flag ? '<img src="' . esc_url($flag) . '" alt="" width="18" height="12">' : esc_html(strtoupper(substr($c, 0, 2)))) . '</a>';
        }
        return $h;
    } catch (Throwable $e) {
        return '';
    }
}
