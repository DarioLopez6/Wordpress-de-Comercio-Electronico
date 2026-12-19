<?php
if (!defined('ABSPATH')) exit;

define('SOLISS_VER', '1.12.8');

require_once get_template_directory() . '/inc/data.php';
require_once get_template_directory() . '/inc/ingles.php';
require_once get_template_directory() . '/inc/galeria.php';
require_once get_template_directory() . '/inc/rfebm.php';
require_once get_template_directory() . '/inc/ics.php';
require_once get_template_directory() . '/inc/seo.php';
require_once get_template_directory() . '/inc/indexacion.php';
require_once get_template_directory() . '/inc/settings.php';
require_once get_template_directory() . '/inc/woo.php';
require_once get_template_directory() . '/inc/perso.php';
require_once get_template_directory() . '/inc/pago.php';
require_once get_template_directory() . '/inc/seguridad.php';
require_once get_template_directory() . '/inc/eventos.php';
require_once get_template_directory() . '/inc/social.php';
require_once get_template_directory() . '/inc/tienda.php';
require_once get_template_directory() . '/inc/legal.php';
require_once get_template_directory() . '/inc/devoluciones.php';
require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/setup8.php';
require_once get_template_directory() . '/inc/setup11.php';

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('responsive-embeds');
    add_theme_support('automatic-feed-links');
    add_theme_support('woocommerce');
});

/* WooCommerce: usa las cajas del tema y no las suyas */
add_action('init', function () {
    remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
    remove_action('woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10);
    remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
    remove_action('woocommerce_before_shop_loop', 'woocommerce_result_count', 20);
    remove_action('woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30);
});
add_filter('woocommerce_show_page_title', '__return_false');

/* Páginas del menú: clave usada en el diseño => ruta de la página en WordPress */
function soliss_routes() {
    static $out = null;
    if ($out !== null) return $out;
    $paths = [
        'club' => 'club', 'equipos' => 'equipos',
        'primera' => 'equipos/primera', 'masc' => 'equipos/masculino', 'filial' => 'equipos/filial',
        'reg' => 'equipos/regionales', 'cantera' => 'equipos/cantera',
        'calendario' => 'calendario', 'resultados' => 'resultados', 'noticias' => 'noticias',
        'blog' => 'blog', 'socios' => 'socios', 'tienda' => 'tienda', 'patro' => 'patrocinadores', 'contacto' => 'contacto',
        'aviso' => 'aviso-legal', 'privacidad' => 'politica-de-privacidad', 'cookies' => 'politica-de-cookies', 'condiciones' => 'condiciones-de-venta', 'devoluciones' => 'devoluciones',
    ];
    $out = ['home' => home_url('/')];
    foreach ($paths as $key => $path) {
        $page = get_page_by_path($path);
        $out[$key] = $page ? get_permalink($page) : home_url('/');
    }
    return $out;
}

function soliss_route($key) {
    $r = soliss_routes();
    return isset($r[$key]) ? $r[$key] : home_url('/');
}

/* Qué opción del menú debe quedar marcada en la página actual */
function soliss_current_key() {
    if (is_front_page()) return 'home';
    if (function_exists('is_woocommerce') && (is_woocommerce() || is_cart() || is_checkout())) return 'tienda';
    if (is_post_type_archive('tribe_events') || is_singular('tribe_events')) return 'calendario';
    if (is_singular('post')) return 'articulo';
    if (is_home() || is_archive()) return 'noticias';
    if (is_page()) {
        $slug = get_post_field('post_name', get_queried_object_id());
        $map = ['patrocinadores' => 'patro', 'masculino' => 'masc', 'regionales' => 'reg'];
        return isset($map[$slug]) ? $map[$slug] : $slug;
    }
    return '';
}

/* Lo que se enseña de una noticia en su tarjeta: el extracto o, si no tiene, su primer párrafo */
function soliss_entradilla() {
    $p = get_post();
    if (trim((string) $p->post_excerpt) !== '') {
        return $p->post_excerpt;
    }
    $t = strip_shortcodes((string) $p->post_content);
    return preg_match('~<p[^>]*>(.*?)</p>~su', $t, $m) ? $m[1] : $t;
}

/* Resumen de una noticia en el idioma de la página, sin cortar palabras */
function soliss_resumen($t, $max) {
    $t = trim(preg_replace('/\s+/u', ' ', wp_strip_all_tags(html_entity_decode((string) $t, ENT_QUOTES, 'UTF-8'))));
    $t = preg_replace('/\s*(?:\[…\]|\[\.\.\.\])$/u', '', $t);
    if (soliss_is_en()) {
        $t = soliss_tr_texto($t);
    }
    if (mb_strlen($t) <= $max) {
        return $t;
    }
    return rtrim(preg_replace('/\s+\S*$/u', '', mb_substr($t, 0, $max)), ' ,.;:') . '…';
}

/* Fondo de las tarjetas de noticia: foto destacada o, si no hay, el fondo del club con el escudo (clase «sin») y, en las crónicas, el marcador del título */
function soliss_cover($i, $size = 'large') {
    $thumb = get_the_post_thumbnail_url(null, $size);
    if ($thumb) {
        return ['has' => true, 'style' => "background:linear-gradient(180deg,rgba(0,0,0,.05),rgba(0,0,0,.4)),url('" . esc_url_raw($thumb) . "') center 22%/cover"];
    }
    return ['has' => false, 'style' => '', 'score' => preg_match('/\((\d{1,2})\s*[-–]\s*(\d{1,2})\)/u', get_the_title(), $m) ? $m[1] . ' – ' . $m[2] : ''];
}

add_filter('body_class', function ($c) {
    foreach (['portada', 'cabecera'] as $n) {
        if (soliss_photo_url($n)) $c[] = 'has-' . $n;
    }
    return $c;
});

add_action('wp_head', function () {
    $css = '';
    $base = in_array(soliss_current_key(), ['cantera', 'reg'], true) && soliss_photo_url('cabecera-cantera');
    foreach (['portada' => 'portada', 'cabecera' => $base ? 'cabecera-cantera' : 'cabecera'] as $n => $file) {
        $u = soliss_photo_url($file);
        if ($u) $css .= '--img-' . $n . ':url("' . esc_url_raw($u) . '");';
    }
    $css .= $base ? '--pos-cabecera:center;--velo:.82;' : '--pos-cabecera:center 12%;--velo:.42;';
    if ($css) echo '<style>:root{' . $css . '}</style>';
});

add_action('wp_enqueue_scripts', function () {
    $dir = get_template_directory();
    $uri = get_template_directory_uri();
    wp_enqueue_style('soliss-app', $uri . '/assets/css/app.css', ['wp-block-library'], filemtime($dir . '/assets/css/app.css'));
    wp_enqueue_style('soliss-movil', $uri . '/assets/css/movil.css', ['soliss-app'], filemtime($dir . '/assets/css/movil.css'));
    wp_enqueue_script('soliss-app', $uri . '/assets/js/app.js', [], filemtime($dir . '/assets/js/app.js'), true);

    wp_localize_script('soliss-app', 'SOLISS', [
        'routes' => soliss_routes(),
        'page' => soliss_current_key(),
        'cal' => (soliss_current_key() === 'calendario') ? soliss_cal_data() : null,
        'ck' => soliss_ck_value(),
        'cmplz' => soliss_cmplz(),
        'ajax' => admin_url('admin-ajax.php'),
        'cluber' => [
            'socio' => soliss_opt('cluber_socio', SOLISS_CLUBER_SOCIOS),
            'entradas' => soliss_opt('cluber_entradas', SOLISS_CLUBER_ENTRADAS),
            'asistencia' => soliss_opt('cluber_asistencia', SOLISS_CLUBER),
        ],
        'woo' => class_exists('WooCommerce'),
        'email' => soliss_email(),
        'lang' => soliss_is_en() ? 'en' : 'es',
        'tx' => soliss_is_en() ? soliss_tr_all(soliss_js_texts()) : null,
    ]);
});

/* Al actualizar el tema (subiendo una versión nueva) se completa la configuración automáticamente */
add_action('init', function () {
    if (get_option('soliss_theme_ver') !== SOLISS_VER && current_user_can('manage_options')) {
        soliss_setup();
        update_option('soliss_theme_ver', SOLISS_VER);
    }
}, 20);

/* Sin barra de administración en la web: todo se gestiona desde el panel de WordPress */
add_filter('show_admin_bar', '__return_false');

/* El buscador solo busca en las noticias; el resto lo resuelve soliss_search() */
add_action('pre_get_posts', function ($q) {
    if (!is_admin() && $q->is_main_query() && $q->is_search()) {
        $q->set('post_type', 'post');
    }
    if (!is_admin() && $q->is_main_query() && ($q->is_home() || $q->is_category())) {
        $q->set('posts_per_page', 12);
    }
});


/* Permite subir archivos .csv a la biblioteca de medios (lo necesita el importador de The Events Calendar). Solo administradores. */
add_filter('upload_mimes', function ($m) {
    if (current_user_can('manage_options')) {
        $m['csv'] = 'text/csv';
    }
    return $m;
});
add_filter('wp_check_filetype_and_ext', function ($d, $file, $filename, $mimes) {
    if (current_user_can('manage_options') && strtolower(substr((string) $filename, -4)) === '.csv') {
        $d['ext'] = 'csv';
        $d['type'] = 'text/csv';
        $d['proper_filename'] = $filename;
    }
    return $d;
}, 10, 4);
