<?php
/*
 * «Guardar en mi calendario»: los partidos del club en formato iCalendar (.ics), que abren Google Calendar, Outlook y el
 * calendario del móvil. Sirve para un partido (soliss_ics=lgi&j=11) o para suscribirse a toda la temporada (soliss_ics=lgi).
 */
if (!defined('ABSPATH')) exit;

function soliss_ics_teams() {
    return [
        'lgi' => ['Soliss BM Pozuelo', 'Liga Guerreras Iberdrola'],
        'dhp' => ['Ayto. Carrión – BM Pozuelo', 'División de Honor Plata femenina'],
        'pnm' => ['Limobel BM Pozuelo', 'Primera Nacional masculina'],
    ];
}

function soliss_ics_url($comp, $jornada = 0) {
    $a = ['soliss_ics' => $comp];
    if ($jornada) {
        $a['j'] = (int) $jornada;
    }
    return add_query_arg($a, home_url('/'));
}

function soliss_ics_text($t) {
    return str_replace(["\\", "\n", ',', ';'], ["\\\\", '\n', '\,', '\;'], (string) $t);
}

/* Las líneas de un .ics no pueden pasar de 75 bytes: se parten sin cortar letras con tilde */
function soliss_ics_fold($line) {
    $out = '';
    $len = 0;
    foreach (preg_split('//u', $line, -1, PREG_SPLIT_NO_EMPTY) as $c) {
        if ($len + strlen($c) > 73) {
            $out .= "\r\n ";
            $len = 1;
        }
        $out .= $c;
        $len += strlen($c);
    }
    return $out;
}

function soliss_ics_build($comp, $jornada = 0) {
    $teams = soliss_ics_teams();
    $host = (string) wp_parse_url(home_url(), PHP_URL_HOST);
    $l = ['BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//Soliss BM Pozuelo//Calendario//ES', 'CALSCALE:GREGORIAN', 'METHOD:PUBLISH'];
    if (!$jornada) {
        $l[] = 'X-WR-CALNAME:' . soliss_ics_text($teams[$comp][0]);
        $l[] = 'REFRESH-INTERVAL;VALUE=DURATION:PT6H';
        $l[] = 'X-PUBLISHED-TTL:PT6H';
    }
    $n = 0;
    foreach (soliss_our_matches($comp) as $m) {
        if ($jornada && (int) $m['jornada'] !== $jornada) {
            continue;
        }
        $n++;
        $done = ($m['estado'] === 'Finalizado' && $m['gl'] !== null);
        $sum = soliss_team_name($m['local']) . ($done ? ' ' . $m['gl'] . '-' . $m['gv'] . ' ' : ' – ') . soliss_team_name($m['visitante']);
        $l[] = 'BEGIN:VEVENT';
        $l[] = 'UID:' . $comp . '-' . soliss_rf_ids($comp)['id'] . '-j' . (int) $m['jornada'] . '@' . $host;
        $l[] = 'DTSTAMP:' . gmdate('Ymd\THis\Z');
        if ($m['hora_ok']) {
            $l[] = 'DTSTART:' . gmdate('Ymd\THis\Z', $m['ts']);
            $l[] = 'DTEND:' . gmdate('Ymd\THis\Z', $m['ts'] + 5400);
        } else {
            $l[] = 'DTSTART;VALUE=DATE:' . wp_date('Ymd', $m['ts']);
            $l[] = 'DTEND;VALUE=DATE:' . wp_date('Ymd', $m['ts'] + DAY_IN_SECONDS);
        }
        $l[] = 'SUMMARY:' . soliss_ics_text($sum);
        $l[] = 'LOCATION:' . soliss_ics_text(soliss_venue($m['lugar']));
        $l[] = 'DESCRIPTION:' . soliss_ics_text(soliss_tr($teams[$comp][1]) . (soliss_is_en() ? ' · Round ' : ' · Jornada ') . (int) $m['jornada'] . ($m['hora_ok'] ? '' : ' · ' . soliss_tr('Hora por confirmar')));
        $l[] = 'URL:' . soliss_route('calendario');
        $l[] = 'END:VEVENT';
    }
    $l[] = 'END:VCALENDAR';
    return $n ? implode("\r\n", array_map('soliss_ics_fold', $l)) . "\r\n" : '';
}

add_action('template_redirect', function () {
    if (empty($_GET['soliss_ics'])) {
        return;
    }
    $comp = sanitize_key(wp_unslash($_GET['soliss_ics']));
    $j = isset($_GET['j']) ? absint($_GET['j']) : 0;
    $body = array_key_exists($comp, soliss_ics_teams()) ? soliss_ics_build($comp, $j) : '';
    if ($body === '') {
        wp_safe_redirect(soliss_route('calendario'));
        exit;
    }
    while (ob_get_level()) {
        ob_end_clean();
    }
    header('Content-Type: text/calendar; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $comp . ($j ? (soliss_is_en() ? '-round-' : '-jornada-') . $j : (soliss_is_en() ? '-season' : '-temporada')) . '.ics"');
    header('Cache-Control: public, max-age=900');
    echo $body;
    exit;
}, 0);
