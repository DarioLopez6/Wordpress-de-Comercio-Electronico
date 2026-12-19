<?php
/*
 * El público solo lee: en la web no se puede comentar, registrarse, publicar ni editar nada.
 * Lo único que puede hacer quien la visita es dar «me gusta», compartir, comprar y escribir por el formulario de contacto.
 */
if (!defined('ABSPATH')) exit;

/* Sin comentarios ni avisos de enlaces, aunque una entrada los tuviera abiertos */
add_filter('comments_open', '__return_false', 99);
add_filter('pings_open', '__return_false', 99);
add_filter('feed_links_show_comments_feed', '__return_false');
add_filter('rest_allow_anonymous_comments', '__return_false');
add_filter('option_users_can_register', '__return_zero');

/* Sin XML-RPC (publicar desde fuera) ni pistas sobre la versión */
add_filter('xmlrpc_enabled', '__return_false');
add_filter('xmlrpc_methods', '__return_empty_array');
add_filter('wp_headers', function ($h) {
    unset($h['X-Pingback']);
    return $h;
});
add_action('init', function () {
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'wp_generator');
});
add_filter('the_generator', '__return_empty_string');

/* Los nombres de quienes administran la web no se pueden consultar desde fuera */
add_filter('rest_endpoints', function ($e) {
    if (!is_user_logged_in()) {
        unset($e['/wp/v2/users'], $e['/wp/v2/users/(?P<id>[\d]+)'], $e['/wp/v2/users/me']);
    }
    return $e;
});
add_filter('oembed_response_data', function ($d) {
    unset($d['author_name'], $d['author_url']);
    return $d;
});
add_filter('wp_sitemaps_add_provider', function ($p, $n) {
    return $n === 'users' ? false : $p;
}, 10, 2);
add_action('template_redirect', function () {
    if (is_author() || (isset($_GET['author']) && !is_user_logged_in())) {
        wp_safe_redirect(soliss_route('noticias'), 301); // permanente: los buscadores no guardan la página de autor
        exit;
    }
}, 1);
add_filter('login_errors', function () {
    return 'Los datos de acceso no son correctos.';
});

/* Cabeceras básicas */
add_action('send_headers', function () {
    if (is_admin() || headers_sent()) {
        return;
    }
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
});
