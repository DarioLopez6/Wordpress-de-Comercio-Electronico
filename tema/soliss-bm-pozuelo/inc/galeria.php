<?php
/*
 * Fotos, carteles y vídeos del club.
 *  - Todo lo que lleva data-zoom se amplía al pulsarlo, sin salir de la página.
 *  - Los vídeos se ven en la propia web si se han aceptado las cookies; si no, se abren en YouTube.
 */
if (!defined('ABSPATH')) exit;

/* Banda de fotos con su pie: [[archivo de assets/img/fotos, pie], …] */
function soliss_zoom_band($list) {
    $h = '';
    $n = 0;
    foreach ($list as $f) {
        $u = soliss_photo_url($f[0]);
        if (!$u) {
            continue;
        }
        $tam = @getimagesize(get_template_directory() . '/assets/img/fotos/' . basename(strtok($u, '?')));
        $h .= '<a class="zb' . ($tam && $tam[1] > $tam[0] ? ' v' : '') . '" href="' . esc_url($u) . '" data-zoom="' . esc_attr(soliss_tr($f[1])) . '"><img src="' . esc_url($u) . '" alt="' . esc_attr($f[1]) . '" loading="lazy">' . ($f[1] !== '' ? '<span>' . esc_html($f[1]) . '</span>' : '') . '</a>';
        $n++;
    }
    return $h ? '<div class="zbs n' . $n . '" data-zoom-g>' . $h . '</div>' : '';
}

/* Carteles oficiales: [[archivo de assets/img/carteles, pie], …] */
function soliss_carteles($list) {
    $h = '';
    foreach ($list as $c) {
        $rel = 'carteles/' . $c[0] . '.jpg';
        if (!file_exists(get_template_directory() . '/assets/img/' . $rel)) {
            continue;
        }
        $h .= '<a class="ct" href="' . soliss_img($rel) . '" data-zoom="' . esc_attr(soliss_tr($c[1])) . '"><img src="' . soliss_img($rel) . '" alt="' . esc_attr($c[1]) . '" loading="lazy"><span>' . esc_html($c[1]) . '</span></a>';
    }
    return $h ? '<div class="cts" data-zoom-g>' . $h . '</div>' : '';
}

/* Atajos para las noticias: [soliss_fotos fotos="archivo|pie,archivo|pie"], [soliss_carteles fotos="…"] y [soliss_videos ids="…"].
   En los pies, el punto y coma se enseña como coma. */
function soliss_atajo_lista($t) {
    $l = [];
    foreach (explode(',', (string) $t) as $x) {
        $p = explode('|', $x, 2);
        $f = preg_replace('/[^a-z0-9-]/', '', strtolower(trim($p[0])));
        if ($f !== '') {
            $l[] = [$f, isset($p[1]) ? str_replace(';', ',', trim($p[1])) : ''];
        }
    }
    return $l;
}

add_shortcode('soliss_fotos', function ($a) {
    $a = shortcode_atts(['fotos' => ''], $a);
    return soliss_zoom_band(soliss_atajo_lista($a['fotos']));
});
add_shortcode('soliss_carteles', function ($a) {
    $a = shortcode_atts(['fotos' => ''], $a);
    return soliss_carteles(soliss_atajo_lista($a['fotos']));
});
add_shortcode('soliss_videos', function ($a) {
    $a = shortcode_atts(['ids' => ''], $a);
    return soliss_videos_html(array_map('trim', explode(',', $a['ids'])), '');
});

/* Vídeos del canal oficial de YouTube (data/videos.json): la miniatura está en assets/img/videos/<id>.jpg */
function soliss_videos_html($ids = [], $titulo = 'Más vídeos del club') {
    $h = '';
    foreach (soliss_data('videos') as $v) {
        if ($ids && !in_array($v['id'], $ids, true)) {
            continue;
        }
        $rel = 'videos/' . $v['id'] . '.jpg';
        if (!preg_match('/^[A-Za-z0-9_-]{11}$/', $v['id']) || !file_exists(get_template_directory() . '/assets/img/' . $rel)) {
            continue;
        }
        $h .= '<a class="vd" href="https://youtu.be/' . esc_attr($v['id']) . '" target="_blank" rel="noopener" data-yt="' . esc_attr($v['id']) . '"><span class="vd-i"><img src="' . soliss_img($rel) . '" alt="" loading="lazy"><i class="si big">' . soliss_icon('play', 22) . '</i></span><b>' . esc_html($v['titulo']) . '</b></a>';
    }
    return $h ? ($titulo !== '' ? '<h3 class="h3">' . esc_html($titulo) . '</h3>' : '') . '<div class="vds">' . $h . '</div>' : '';
}
