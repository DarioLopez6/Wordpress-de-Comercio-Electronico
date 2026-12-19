<?php
/*
 * Resultados, calendario y clasificación oficiales (RFEBM · resultadosbalonmano.isquad.es).
 *
 * El tema lee las páginas públicas de la competición, extrae los datos, los guarda 15 minutos en caché
 * y los pinta con el diseño del club. Si la RFEBM cambia su web o no responde, se muestra la última
 * copia buena y, si no la hay, se incrusta la página oficial (iframe) para que nunca falte información.
 * Los números de la competición se cambian en Ajustes → Soliss BM Pozuelo.
 */
if (!defined('ABSPATH')) exit;

function soliss_rf_base() {
    return 'https://resultadosbalonmano.isquad.es/';
}

function soliss_rf_ids($comp = 'lgi') {
    if ($comp === 'lgi') {
        return [
            'id'  => (int) soliss_opt('rfebm_id', 1038107),
            'cat' => (int) soliss_opt('rfebm_cat', 3018),
            'cmp' => (int) soliss_opt('rfebm_comp', 211439),
        ];
    }
    // Otras competiciones: se pega la dirección de la clasificación y de ella se sacan los números
    $defaults = [
        'dhp' => 'https://resultadosbalonmano.isquad.es/clasificacion.php?seleccion=0&id=1038404&id_ambito=1&id_territorial=9999&id_superficie=1&iframe=0&id_categoria=3020&id_competicion=211441',
        'pnm' => 'https://resultadosbalonmano.isquad.es/competicion.php?seleccion=0&id=1038400&id_ambito=1&id_territorial=9999&id_superficie=1&iframe=0&id_categoria=3017&id_competicion=211438',
    ];
    $u = (string) soliss_opt('rfebm_' . $comp . '_url', isset($defaults[$comp]) ? $defaults[$comp] : '');
    $get = function ($re) use ($u) {
        return preg_match($re, $u, $m) ? (int) $m[1] : 0;
    };
    return ['id' => $get('/[?&]id=(\d+)/'), 'cat' => $get('/[?&]id_categoria=(\d+)/'), 'cmp' => $get('/[?&]id_competicion=(\d+)/')];
}

function soliss_rf_enabled($comp = 'lgi') {
    $i = soliss_rf_ids($comp);
    return $i['id'] > 0;
}

/*
 * page: competicion | clasificacion | calendario | estadisticas ; embed: versión para incrustar.
 * Las «_simple» son las que lee el tema: con clasica=1 la RFEBM sirve su versión clásica (HTML) en vez de la web nueva.
 */
function soliss_rf_url($page, $embed = false, $comp = 'lgi') {
    $i = soliss_rf_ids($comp);
    if ($page === 'resultados_completos') {
        return soliss_rf_base() . 'resultados_completos.php?seleccion=0&id=' . $i['id'];
    }
    if ($page === 'calendario_simple') {
        return soliss_rf_base() . 'calendario.php?seleccion=0&id=' . $i['id'] . '&id_superficie=1&clasica=1';
    }
    if ($page === 'clasificacion_simple') {
        return soliss_rf_base() . 'clasificacion.php?seleccion=0&id=' . $i['id'] . '&id_superficie=1&clasica=1';
    }
    $u = soliss_rf_base() . $page . '.php?seleccion=0&id=' . $i['id'] . '&id_ambito=1&id_territorial=9999&id_superficie=1&iframe=' . ($embed ? 1 : 0);
    if ($i['cat']) $u .= '&id_categoria=' . $i['cat'];
    if ($i['cmp']) $u .= '&id_competicion=' . $i['cmp'];
    return $u;
}

function soliss_rf_iframe($page, $title, $comp = 'lgi') {
    $url = soliss_rf_url($page, true, $comp);
    return '<div class="rfe" data-src="' . esc_url($url) . '" data-title="' . esc_attr(soliss_tr($title)) . '"><div class="cd" style="text-align:center"><p class="mu" style="margin-bottom:14px">Este contenido es de la web oficial de la RFEBM y puede usar cookies de terceros.</p><button class="btn p sm" onclick="ckSet(\'all\')">Aceptar cookies y ver</button> <a class="btn s sm" href="' . esc_url(soliss_rf_url($page, false, $comp)) . '" target="_blank" rel="noopener">Abrir en la RFEBM ↗</a></div></div>';
}

/*
 * Iframe oficial de la RFEBM («Más → Insertar en otra web»), con los menús elegidos:
 * global, clasificacion, calendario, pabellones, partidos, agenda, goleadores, clubs, arbitros, organos_disciplinarios, informacion
 */
function soliss_rf_embed($page, $menus, $title, $comp = 'lgi') {
    $url = soliss_rf_url($page, false, $comp) . '&embed=1&embed_menus=' . rawurlencode(base64_encode(implode('||', $menus)));
    return '<div class="rfe" data-src="' . esc_url($url) . '" data-title="' . esc_attr(soliss_tr($title)) . '"><div class="cd" style="text-align:center"><p class="mu" style="margin-bottom:14px">' . esc_html($title) . ': contenido de la web oficial de la RFEBM, que puede usar cookies de terceros.</p><button class="btn p sm" onclick="ckSet(\'all\')">Aceptar cookies y ver</button> <a class="btn s sm" href="' . esc_url(soliss_rf_url($page, false, $comp)) . '" target="_blank" rel="noopener">Abrir en la RFEBM ↗</a></div></div>';
}

function soliss_is_local() {
    $h = (string) wp_parse_url(home_url(), PHP_URL_HOST);
    return in_array($h, ['localhost', '127.0.0.1', '::1'], true) || substr($h, -6) === '.local' || (function_exists('wp_get_environment_type') && wp_get_environment_type() === 'local');
}

function soliss_rf_args() {
    return [
        'timeout' => 30,
        'redirection' => 3,
        'user-agent' => 'Mozilla/5.0 (compatible; SolissBM-web/1.0; +' . home_url('/') . ')',
        'headers' => ['Accept-Language' => 'es-ES,es;q=0.9'],
    ];
}

function soliss_rf_fetch($url) {
    $args = soliss_rf_args();
    $res = wp_remote_get($url, $args);
    // En XAMPP (ordenador local) es habitual que falle la verificación del certificado SSL: se reintenta sin verificarla, solo en local.
    if (is_wp_error($res) && soliss_is_local()) {
        $args['sslverify'] = false;
        $res = wp_remote_get($url, $args);
    }
    if (is_wp_error($res) || (int) wp_remote_retrieve_response_code($res) !== 200) {
        return '';
    }
    return (string) wp_remote_retrieve_body($res);
}

/* Prueba de conexión con la RFEBM para el panel de Ajustes */
function soliss_rf_diagnose($comp = 'lgi') {
    $url = soliss_rf_url('calendario_simple', false, $comp);
    $o = ['comp' => $comp, 'url' => $url, 'lines' => []];
    $args = soliss_rf_args();
    $res = wp_remote_get($url, $args);
    if (is_wp_error($res)) {
        $o['lines'][] = 'Error de conexión: ' . $res->get_error_message();
        $args['sslverify'] = false;
        $res2 = wp_remote_get($url, $args);
        if (!is_wp_error($res2)) {
            $o['lines'][] = 'Sin verificar el certificado SSL sí conecta: es un problema de certificados de XAMPP. En local el tema lo salta solo.';
            $res = $res2;
        }
    }
    if (is_wp_error($res)) {
        return $o;
    }
    $code = (int) wp_remote_retrieve_response_code($res);
    $body = (string) wp_remote_retrieve_body($res);
    $o['lines'][] = 'Respuesta HTTP: ' . $code . ' · tamaño de la página: ' . strlen($body) . ' bytes';
    $m = soliss_rf_parse_matches($body);
    $o['lines'][] = 'Partidos leídos de la página: ' . count($m);
    $n = 0;
    foreach ($m as $x) {
        if (soliss_is_us($x['local']) || soliss_is_us($x['visitante'])) $n++;
    }
    $o['lines'][] = 'Partidos del club: ' . $n;
    $st = soliss_rf_parse_standings(soliss_rf_fetch(soliss_rf_url('clasificacion_simple', false, $comp)));
    $o['lines'][] = 'Equipos en la clasificación: ' . count($st);
    return $o;
}

function soliss_rf_text($html) {
    $html = preg_replace('#<(script|style)\b[^>]*>.*?</\1>#is', ' ', $html);
    $html = preg_replace('#<br\s*/?>#i', ' ', $html);
    $text = wp_strip_all_tags(str_replace(['</td>', '</tr>', '</div>', '</p>', '</li>', '</h1>', '</h2>', '</h3>', '</h4>'], ' ', $html));
    $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = stripslashes($text);
    $text = preg_replace('/\s+/u', ' ', $text);
    return trim($text);
}

/*
 * Caché: datos válidos 15 min; se guarda la última copia buena; si falla, no se reintenta durante 15 min.
 * La página nunca espera a la RFEBM: muestra lo que hay guardado y pide la actualización a WP-Cron.
 */
function soliss_rf_cached($key) {
    $hit = get_transient('soliss_' . $key);
    if (is_array($hit) && $hit) {
        return $hit;
    }
    if (!get_transient('soliss_fail_' . $key) && !wp_next_scheduled('soliss_rf_refresh', [$key])) {
        wp_schedule_single_event(time(), 'soliss_rf_refresh', [$key]);
    }
    $last = get_option('soliss_last_' . $key, []);
    return is_array($last) ? $last : [];
}

/* Descarga en segundo plano. $key: matches | standings, con sufijo _dhp o _pnm en las otras competiciones */
function soliss_rf_refresh($key) {
    // Ya hay datos recientes (otra visita los pidió a la vez) o falló hace poco
    if (get_transient('soliss_' . $key) || get_transient('soliss_fail_' . $key)) {
        return;
    }
    // Se marca como fallo antes de empezar para que no haya dos descargas a la vez; si sale bien, se quita
    set_transient('soliss_fail_' . $key, 1, 900);
    list($type, $comp) = array_pad(explode('_', $key, 2), 2, 'lgi');
    if ($type === 'matches') {
        $data = soliss_rf_fetch_matches($comp);
    } elseif ($type === 'standings') {
        $data = soliss_rf_fetch_standings($comp);
    } else {
        return;
    }
    if (is_array($data) && $data) {
        set_transient('soliss_' . $key, $data, 900);
        update_option('soliss_last_' . $key, $data, false);
        delete_transient('soliss_fail_' . $key);
    }
}
add_action('soliss_rf_refresh', 'soliss_rf_refresh');

/* ---------- Partidos de toda la liga ---------- */
function soliss_rf_xpath($html) {
    if ($html === '' || !class_exists('DOMDocument')) {
        return null;
    }
    $dom = new DOMDocument();
    $prev = libxml_use_internal_errors(true);
    $dom->loadHTML('<' . '?xml encoding="utf-8" ?' . '>' . $html);
    libxml_clear_errors();
    libxml_use_internal_errors($prev);
    return new DOMXPath($dom);
}

function soliss_rf_node_text($node) {
    return $node ? stripslashes(trim(preg_replace('/\s+/u', ' ', $node->textContent))) : '';
}

/* Tabla del calendario clásico: una fila «JORNADA n (dd-mm-aaaa)» y debajo sus partidos: equipos | marcador | fecha | lugar */
function soliss_rf_parse_matches($html) {
    $xp = soliss_rf_xpath($html);
    if (!$xp) {
        return [];
    }
    $out = [];
    $tz = wp_timezone();
    $jornada = 0;
    $jfecha = '';
    foreach ($xp->query('//table[contains(@class,"tabla-calendario")]//tr') as $tr) {
        $tds = $xp->query('./td', $tr);
        if ($tds->length === 1 && preg_match('/JORNADA\s+(\d+)\s*(?:\((\d{2}-\d{2}-\d{4})\))?/iu', soliss_rf_node_text($tds->item(0)), $m)) {
            $jornada = (int) $m[1];
            $jfecha = isset($m[2]) ? str_replace('-', '/', $m[2]) : '';
            continue;
        }
        if ($tds->length !== 4) {
            continue;
        }
        $teams = $xp->query('.//div[contains(@class,"nombres-equipos")]//a', $tds->item(0));
        if ($teams->length !== 2) {
            continue;
        }
        // Sin fecha todavía: se usa la de la jornada y la hora queda por confirmar
        $fecha = preg_match('/\d{2}\/\d{2}\/\d{4}/', soliss_rf_node_text($tds->item(2)), $m) ? $m[0] : $jfecha;
        $hora = preg_match('/\b\d{1,2}:\d{2}\b/', soliss_rf_node_text($tds->item(2)), $m) ? $m[0] : '0:00';
        $dt = DateTime::createFromFormat('!d/m/Y G:i', $fecha . ' ' . $hora, $tz);
        if (!$dt) {
            continue;
        }
        $gl = null;
        $gv = null;
        if (preg_match('/^(\d+)\s*-\s*(\d+)$/', soliss_rf_node_text($tds->item(1)), $g)) {
            $gl = (int) $g[1];
            $gv = (int) $g[2];
        }
        $out[] = [
            'jornada' => $jornada, 'local' => soliss_rf_node_text($teams->item(0)), 'visitante' => soliss_rf_node_text($teams->item(1)),
            'gl' => $gl, 'gv' => $gv, 'ts' => $dt->getTimestamp(), 'hora' => $dt->format('H:i'), 'hora_ok' => $dt->format('H:i') !== '00:00',
            'lugar' => soliss_rf_node_text($tds->item(3)), 'estado' => $gl !== null ? 'Finalizado' : 'Pendiente',
        ];
    }
    return count($out) >= 5 ? $out : [];
}

function soliss_rf_fetch_matches($comp = 'lgi') {
    $html = soliss_rf_fetch(soliss_rf_url('calendario_simple', false, $comp));
    return $html ? soliss_rf_parse_matches($html) : [];
}

function soliss_matches($comp = 'lgi') {
    if (!soliss_rf_enabled($comp)) return [];
    return soliss_rf_cached('matches' . ($comp === 'lgi' ? '' : '_' . $comp));
}

function soliss_our_matches($comp = 'lgi') {
    $out = [];
    foreach (soliss_matches($comp) as $m) {
        if (soliss_is_us($m['local']) || soliss_is_us($m['visitante'])) {
            $out[] = $m;
        }
    }
    usort($out, function ($a, $b) {
        return $a['ts'] <=> $b['ts'];
    });
    return $out;
}

function soliss_next_matches($n = 3, $comp = 'lgi') {
    $out = [];
    foreach (soliss_our_matches($comp) as $m) {
        if ($m['estado'] !== 'Finalizado' && $m['ts'] > time() - 3 * HOUR_IN_SECONDS) {
            $out[] = $m;
        }
    }
    return array_slice($out, 0, $n);
}

function soliss_next_match() {
    $n = soliss_next_matches(1);
    return $n ? $n[0] : null;
}

/* Resultados del Soliss. Si la RFEBM no responde, se usan los de las jornadas ya jugadas guardados en /data */
function soliss_our_results($n = 6) {
    $out = [];
    foreach (soliss_our_matches() as $m) {
        if ($m['estado'] === 'Finalizado' && $m['gl'] !== null) {
            $out[] = $m;
        }
    }
    if (!$out) {
        foreach (soliss_data('resultados_base') as $r) {
            $out[] = ['jornada' => $r[0], 'local' => $r[1], 'visitante' => $r[2], 'gl' => $r[3], 'gv' => $r[4], 'ts' => 0,
                'hora' => '', 'hora_ok' => false, 'lugar' => '', 'estado' => 'Finalizado'];
        }
    }
    return array_slice(array_reverse($out), 0, $n);
}

/* ---------- Clasificación ---------- */
function soliss_rf_parse_standings($html) {
    $out = [];
    $xp = soliss_rf_xpath($html);
    if ($xp) {
        foreach ($xp->query('//tr') as $tr) {
            $tds = $xp->query('./td', $tr);
            if ($tds->length < 10) {
                continue;
            }
            $pos = trim($tds->item(0)->textContent);
            if (!ctype_digit($pos)) {
                continue;
            }
            // Solo el primer texto de la celda: detrás va la media («28.7 gol/part.») pegada al número
            $num = function ($i) use ($tds, $xp) {
                $t = $tds->item($i) ? $xp->query('.//text()[normalize-space()]', $tds->item($i))->item(0) : null;
                return $t && preg_match('/-?\d+/', $t->nodeValue, $m) ? (int) $m[0] : 0;
            };
            $out[] = [
                'pos' => (int) $pos, 'equipo' => preg_replace('/^[+\-]?\d+\s+/u', '', trim(preg_replace('/\s+/u', ' ', $tds->item(1)->textContent))),
                'pt' => $num(3), 'pj' => $num(4), 'pg' => $num(5), 'pe' => $num(6), 'pp' => $num(7), 'gf' => $num(8), 'gc' => $num(9), 'dif' => $num(10),
            ];
        }
    }
    if (count($out) >= 8) {
        return $out;
    }
    // Plan B: lectura por texto
    $out = [];
    $text = soliss_rf_text($html);
    $re = '/(?<!\d)(\d{1,2})\s+([A-ZÁÉÍÓÚÑ0-9][A-ZÁÉÍÓÚÑ0-9\.\- ]+?)\s+(?:(?:[GPE-]\s+){2,6})?(\d+)\s+(\d+)\s+(\d+)\s+\d+%\s+(\d+)\s+\d+%\s+(\d+)\s+\d+%\s+(\d+)\s+[\d.]+\s+gol\/part\.\s+(\d+)\s+[\d.]+\s+gol\/part\.\s+(-?\d+)/u';
    if (preg_match_all($re, $text, $mm, PREG_SET_ORDER)) {
        foreach ($mm as $m) {
            $out[] = ['pos' => (int) $m[1], 'equipo' => preg_replace('/^[+\-]?\d+\s+/u', '', trim($m[2])), 'pt' => (int) $m[3], 'pj' => (int) $m[4], 'pg' => (int) $m[5],
                'pe' => (int) $m[6], 'pp' => (int) $m[7], 'gf' => (int) $m[8], 'gc' => (int) $m[9], 'dif' => (int) $m[10]];
        }
    }
    return count($out) >= 8 ? $out : [];
}

function soliss_rf_fetch_standings($comp = 'lgi') {
    $html = soliss_rf_fetch(soliss_rf_url('clasificacion_simple', false, $comp));
    return $html ? soliss_rf_parse_standings($html) : [];
}

function soliss_standings($comp = 'lgi') {
    if (!soliss_rf_enabled($comp)) return [];
    return soliss_rf_cached('standings' . ($comp === 'lgi' ? '' : '_' . $comp));
}

function soliss_rf_flush() {
    foreach (['matches', 'standings', 'scorers', 'matches_dhp', 'standings_dhp', 'matches_pnm', 'standings_pnm'] as $k) {
        delete_transient('soliss_' . $k);
        delete_transient('soliss_fail_' . $k);
    }
}


/* ---------- Goleadoras (estadisticas.php) ---------- */
function soliss_rf_team_names() {
    return ['SOLISS BM POZUELO DE CVA', 'SUPER AMARA BERA BERA', 'CBM ELCHE', 'BALONMAN ATLÉTICO GUARDÉS', 'COSTA DEL SOL MÁLAGA', 'ELDA PRESTIGIO',
        'REPLASA BETI-ONAK', 'GRAFOMETAL SPORTING LA RIOJA', 'C.BM. MORVEDRE', 'ROCASA GRAN CANARIA', 'KH-7 BM. GRANOLLERS',
        'CONSERVAS ORBE ZENDAL BM PORRIÑO', 'LOBAS ALIMERKA OVIEDO', 'ZONZAMAS PLUS CAR LANZAROTE'];
}

function soliss_rf_parse_scorers($html) {
    $out = [];
    if (class_exists('DOMDocument')) {
        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML('<' . '?xml encoding="utf-8" ?' . '>' . $html);
        libxml_clear_errors();
        $xp = new DOMXPath($dom);
        foreach ($xp->query('//tr') as $tr) {
            $tds = $xp->query('./td', $tr);
            if ($tds->length < 6) {
                continue;
            }
            $pos = trim($tds->item(0)->textContent);
            if (!ctype_digit($pos)) {
                continue;
            }
            $out[] = [
                'pos' => (int) $pos,
                'jugadora' => trim(preg_replace('/\s+/u', ' ', $tds->item(1)->textContent)),
                'equipo' => trim(preg_replace('/\s+/u', ' ', $tds->item(2)->textContent)),
                'goles' => (int) trim($tds->item(3)->textContent),
                'pj' => (int) trim($tds->item(4)->textContent),
                'media' => (float) trim($tds->item(5)->textContent),
            ];
        }
    }
    if (count($out) >= 20) {
        return $out;
    }
    // Plan B: lectura por texto, usando los nombres de los equipos de la liga
    $out = [];
    $text = soliss_rf_text($html);
    $teams = implode('|', array_map(function ($t) {
        return preg_quote($t, '/');
    }, soliss_rf_team_names()));
    if (preg_match_all('/(?<!\d)(\d{1,3})\s+(\D+?)\s+(' . $teams . ')\s+(\d+)\s+(\d+)\s+([\d.]+)/u', $text, $mm, PREG_SET_ORDER)) {
        foreach ($mm as $m) {
            $out[] = ['pos' => (int) $m[1], 'jugadora' => trim($m[2]), 'equipo' => $m[3], 'goles' => (int) $m[4], 'pj' => (int) $m[5], 'media' => (float) $m[6]];
        }
    }
    return count($out) >= 20 ? $out : [];
}

function soliss_rf_fetch_scorers() {
    $html = soliss_rf_fetch(soliss_rf_url('estadisticas'));
    return $html ? soliss_rf_parse_scorers($html) : [];
}

/* La RFEBM ya no publica las goleadoras en HTML (solo desde su propia web, con acceso restringido): no se descargan y se enlaza su página */
function soliss_scorers() {
    $last = get_option('soliss_last_scorers', []);
    return is_array($last) ? $last : [];
}

function soliss_our_scorers($n = 10) {
    $out = [];
    foreach (soliss_scorers() as $r) {
        if (soliss_is_us($r['equipo'])) {
            $out[] = $r;
        }
    }
    return array_slice($out, 0, $n);
}
