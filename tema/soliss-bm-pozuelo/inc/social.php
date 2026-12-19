<?php
/*
 * «Me gusta» y compartir (noticias, productos y eventos).
 *  - Compartir son enlaces normales a WhatsApp, X y Facebook: no cargan nada de terceros en la web.
 *  - «Me gusta» solo suma un número. No se guarda quién lo pulsa: la dirección IP se convierte en una huella
 *    que caduca a las 12 horas y sirve para no contar dos veces seguidas la misma pulsación.
 */
if (!defined('ABSPATH')) exit;

function soliss_like_types() {
    return ['post', 'product', 'tribe_events'];
}

function soliss_likes($id) {
    return max(0, (int) get_post_meta($id, '_soliss_likes', true));
}

/* Botón de «Me gusta» con su contador */
function soliss_like_html($id) {
    $n = soliss_likes($id);
    return '<button type="button" class="lkb" data-like="' . (int) $id . '" aria-pressed="false"><span class="lkb-i">' . soliss_icon('heart', 18) . '</span><span class="lkb-t">Me gusta</span><b class="lkb-n" data-no-translation' . ($n ? '' : ' hidden') . '>' . $n . '</b></button>';
}

/* Fila de «Me gusta» + compartir */
function soliss_share_html($id, $titulo = '¿Te ha gustado? Compártelo') {
    $url = get_permalink($id);
    $tt = html_entity_decode(get_the_title($id), ENT_QUOTES, 'UTF-8');
    $tx = soliss_is_en() ? soliss_tr_texto($tt) : $tt;
    $l = [
        'whatsapp' => ['https://wa.me/?text=' . rawurlencode($tx . ' ' . $url), 'WhatsApp'],
        'facebook' => ['https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode($url), 'Facebook'],
        'x' => ['https://x.com/intent/post?text=' . rawurlencode($tx) . '&url=' . rawurlencode($url), 'X'],
    ];
    $h = '<div class="shr" data-url="' . esc_url($url) . '" data-tit="' . esc_attr($tx) . '">' . ($titulo !== '' ? '<span class="shr-t">' . esc_html($titulo) . '</span>' : '') . '<div class="shr-b">' . soliss_like_html($id);
    foreach ($l as $k => $x) {
        $h .= '<a class="si" href="' . esc_url($x[0]) . '" target="_blank" rel="noopener nofollow" aria-label="' . esc_attr(soliss_tr('Compartir en') . ' ' . $x[1]) . '" title="' . esc_attr($x[1]) . '">' . soliss_social_icon($k, 17) . '</a>';
    }
    $h .= '<button type="button" class="si" data-copiar aria-label="' . esc_attr(soliss_tr('Copiar enlace')) . '" title="' . esc_attr(soliss_tr('Copiar enlace')) . '">' . soliss_icon('link', 17) . '</button>';
    $h .= '<button type="button" class="si" data-compartir hidden aria-label="' . esc_attr(soliss_tr('Compartir')) . '" title="' . esc_attr(soliss_tr('Compartir')) . '">' . soliss_icon('share', 17) . '</button>';
    return $h . '</div></div>';
}

/* Contador pequeño para las tarjetas (solo se enseña si hay alguno) */
function soliss_like_chip($id) {
    $n = soliss_likes($id);
    return $n ? '<span class="lkc" data-no-translation>' . soliss_icon('heart', 13) . ' ' . $n . '</span>' : '';
}

function soliss_ajax_like() {
    global $wpdb;
    $id = isset($_POST['id']) ? absint($_POST['id']) : 0;
    $on = isset($_POST['on']) && $_POST['on'] === '1';
    $p = $id ? get_post($id) : null;
    $ref = wp_parse_url(isset($_SERVER['HTTP_REFERER']) ? wp_unslash($_SERVER['HTTP_REFERER']) : '', PHP_URL_HOST);
    if (!$p || $p->post_status !== 'publish' || !in_array($p->post_type, soliss_like_types(), true) || $ref !== wp_parse_url(home_url(), PHP_URL_HOST)) {
        wp_send_json_error(null, 400);
    }
    $ip = isset($_SERVER['REMOTE_ADDR']) ? (string) $_SERVER['REMOTE_ADDR'] : '';
    $ua = isset($_SERVER['HTTP_USER_AGENT']) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
    $k = 'soliss_like_' . substr(hash_hmac('sha256', $ip . '|' . $ua . '|' . $id, wp_salt('nonce')), 0, 32);
    $ya = (bool) get_transient($k);
    if ($on !== $ya) {
        add_post_meta($id, '_soliss_likes', 0, true);
        $wpdb->query($wpdb->prepare("UPDATE {$wpdb->postmeta} SET meta_value = GREATEST(0, CAST(meta_value AS SIGNED) + %d) WHERE post_id = %d AND meta_key = '_soliss_likes'", $on ? 1 : -1, $id));
        wp_cache_delete($id, 'post_meta');
        $on ? set_transient($k, 1, 12 * HOUR_IN_SECONDS) : delete_transient($k);
    }
    wp_send_json_success(['n' => soliss_likes($id)]);
}
add_action('wp_ajax_soliss_like', 'soliss_ajax_like');
add_action('wp_ajax_nopriv_soliss_like', 'soliss_ajax_like');
