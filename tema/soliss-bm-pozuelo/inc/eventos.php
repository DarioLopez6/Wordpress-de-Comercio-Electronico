<?php
/*
 * Eventos del club (The Events Calendar): tarjetas de la agenda y página de cada evento con el diseño de la web.
 * Las fechas del plugin son «hora de aquí»: se tratan sin cambiarlas de zona.
 */
if (!defined('ABSPATH')) exit;

function soliss_ev_fmt($ts, $f) {
    return wp_date($f, $ts, new DateTimeZone('UTC'));
}

/* «Lunes 28 de diciembre de 2026», «Del 28 al 30 de diciembre de 2026», «Del 28 de junio al 2 de julio de 2027» */
function soliss_ev_fecha($ini, $fin) {
    $en = soliss_is_en();
    $de = $en ? ' ' : ' \d\e ';
    if (gmdate('Y-m-d', $ini) === gmdate('Y-m-d', $fin)) {
        $t = soliss_ev_fmt($ini, 'l j' . $de . 'F' . $de . 'Y');
        return mb_strtoupper(mb_substr($t, 0, 1)) . mb_substr($t, 1);
    }
    $mes = gmdate('Y-m', $ini) === gmdate('Y-m', $fin);
    if ($en) {
        return soliss_ev_fmt($ini, $mes ? 'j' : 'j F') . ($mes ? '–' : ' – ') . soliss_ev_fmt($fin, 'j F Y');
    }
    return 'Del ' . soliss_ev_fmt($ini, $mes ? 'j' : 'j \d\e F') . ' al ' . soliss_ev_fmt($fin, 'j \d\e F \d\e Y');
}

/* Todo lo que hace falta para pintar un evento */
function soliss_ev($id) {
    $ini = strtotime(tribe_get_start_date($id, true, 'Y-m-d H:i:s'));
    $fin = strtotime(tribe_get_end_date($id, true, 'Y-m-d H:i:s'));
    $t = wp_get_post_terms($id, 'tribe_events_cat');
    $tipos = soliss_cal_types();
    $h = soliss_is_en() ? '' : ' h';
    $lugar = (string) tribe_get_venue($id);
    $dir = implode(', ', array_filter([tribe_get_address($id), trim(tribe_get_zip($id) . ' ' . tribe_get_city($id))]));
    if (trim((string) tribe_get_city($id)) === $lugar) {
        $dir = '';
    }
    return [
        'ini' => $ini, 'fin' => $fin, 'fecha' => soliss_ev_fecha($ini, $fin), 'dias' => gmdate('Y-m-d', $ini) !== gmdate('Y-m-d', $fin),
        'hora' => tribe_event_is_all_day($id) ? soliss_tr('Todo el día') : gmdate('H:i', $ini) . ' – ' . gmdate('H:i', $fin) . $h,
        'empieza' => tribe_event_is_all_day($id) ? soliss_tr('Todo el día') : gmdate('H:i', $ini) . $h,
        'cat' => (!is_wp_error($t) && $t) ? $t[0]->name : $tipos['evento'][0],
        'lugar' => $lugar, 'dir' => $dir,
        'maps' => $lugar !== '' ? 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($lugar . ($dir ? ', ' . $dir : '')) : '',
    ];
}

/* Próximos eventos en tarjetas con foto */
function soliss_agenda_html($n = 4, $menos = 0) {
    if (!function_exists('tribe_get_events')) {
        return '';
    }
    $h = '';
    $i = 0;
    foreach (tribe_get_events(['posts_per_page' => $n + ($menos ? 1 : 0), 'ends_after' => 'now', 'eventDisplay' => 'custom', 'order' => 'ASC']) as $p) {
        if ($p->ID === $menos || $i >= $n) {
            continue;
        }
        $i++;
        $e = soliss_ev($p->ID);
        $img = get_the_post_thumbnail_url($p->ID, 'medium_large');
        $cuando = $e['dias'] ? (soliss_is_en() ? 'Until ' . soliss_ev_fmt($e['fin'], 'j F') : 'Hasta el ' . soliss_ev_fmt($e['fin'], 'j \d\e F')) : $e['empieza'];
        $h .= '<a class="ag" href="' . esc_url(get_permalink($p)) . '"><span class="ag-i' . ($img ? '' : ' sin') . '"' . ($img ? ' style="background-image:url(\'' . esc_url($img) . '\')"' : '') . '><span class="ag-d" data-no-translation><b>' . gmdate('j', $e['ini']) . '</b>' . esc_html(mb_strtoupper(mb_substr(soliss_ev_fmt($e['ini'], 'M'), 0, 3))) . '</span></span>'
            . '<span class="ag-t"><span class="bd o">' . esc_html($e['cat']) . '</span><b>' . esc_html(get_the_title($p)) . '</b><small class="mu"><span data-no-translation>' . esc_html($cuando) . '</span>' . ($e['lugar'] !== '' ? '<span>' . esc_html($e['lugar']) . '</span>' : '') . '</small></span></a>';
    }
    return $h ? '<div class="ags">' . $h . '</div>' : '';
}

/* La página de un evento usa single-tribe_events.php del tema (el plugin pondría la suya) */
add_filter('template_include', function ($t) {
    if (is_singular('tribe_events') && ($x = locate_template('single-tribe_events.php'))) {
        return $x;
    }
    return $t;
}, PHP_INT_MAX);
