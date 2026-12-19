<?php
/*
 * Qué deben guardar los buscadores y con qué dirección (SEO técnico):
 * - canonical en los listados que sí se indexan (noticias y sus categorías, tienda y categorías de producto), también en sus páginas 2, 3…;
 * - noindex en lo que repite otras páginas: archivos por fecha, vistas del calendario de eventos (repiten /calendario/) y eventos de ejemplo;
 * - sitemap sin carrito, pago ni cuenta (llevan noindex o redirigen), sin eventos de ejemplo ni categorías del calendario de eventos,
 *   y con un sitemap más por cada idioma, que TranslatePress gratis no hace;
 * - robots.txt: además de lo que ponen WordPress y WooCommerce, que no se rastree la búsqueda interna.
 * Si se instala un plugin de SEO, todo esto se calla y lo hace el plugin (soliss_has_seo_plugin, en seo.php).
 */
if (!defined('ABSPATH')) exit;

/* Páginas que se ven pero que los buscadores no deben guardar porque repiten otras */
function soliss_sin_indexar() {
    if (is_date()) {
        return true; // /2026/, /2026/05/…: las mismas noticias que /noticias/
    }
    if (is_post_type_archive('tribe_events') || is_tax('tribe_events_cat') || (function_exists('tribe_is_event_query') && tribe_is_event_query() && !is_singular())) {
        return true; // lista, mes, día y categorías del calendario de eventos: lo mismo que /calendario/
    }
    return is_singular('tribe_events') && (bool) get_post_meta(get_queried_object_id(), '_soliss_demo', true); // eventos de ejemplo
}

/* Dirección canónica de un listado que se indexa: la suya, sin parámetros y con /page/N/ desde la segunda página. Vacía en lo demás. */
function soliss_canonical_listado() {
    if (is_singular() || is_404() || is_search() || is_feed() || soliss_sin_indexar()) {
        return '';
    }
    $url = '';
    if (function_exists('is_shop') && is_shop()) {
        $url = get_permalink(wc_get_page_id('shop'));
    } elseif (is_home() && !is_front_page()) {
        $url = get_permalink((int) get_option('page_for_posts'));
    } elseif (is_category() || is_tag() || is_tax()) {
        $url = get_term_link(get_queried_object());
    }
    if (!is_string($url) || $url === '') {
        return '';
    }
    $n = (int) get_query_var('paged');
    return $n > 1 ? user_trailingslashit(trailingslashit($url) . 'page/' . $n, 'paged') : $url;
}

/* WordPress solo pone canonical en entradas y páginas sueltas: aquí, el de los listados */
add_action('wp_head', function () {
    if (soliss_has_seo_plugin()) {
        return;
    }
    $url = soliss_canonical_listado();
    if ($url !== '') {
        echo '<link rel="canonical" href="' . esc_url($url) . '" />' . "\n";
    }
});

add_filter('wp_robots', function ($r) {
    if (!soliss_has_seo_plugin() && soliss_sin_indexar()) {
        $r = wp_robots_no_robots($r); // noindex, follow: no se guarda, pero se siguen sus enlaces
    }
    return $r;
}, 20);

/* Sitemap de páginas: sin carrito, pago ni cuenta. Sitemap de eventos: sin los de ejemplo (los que cree el club sí salen). */
add_filter('wp_sitemaps_posts_query_args', function ($args, $tipo) {
    if ($tipo === 'page' && function_exists('wc_get_page_id')) {
        $fuera = array_values(array_filter(array_map('wc_get_page_id', ['cart', 'checkout', 'myaccount']), function ($id) {
            return $id > 0;
        }));
        $args['post__not_in'] = array_merge(isset($args['post__not_in']) ? (array) $args['post__not_in'] : [], $fuera);
    }
    if ($tipo === 'tribe_events') {
        $demo = ['key' => '_soliss_demo', 'compare' => 'NOT EXISTS'];
        $args['meta_query'] = empty($args['meta_query']) ? [$demo] : ['relation' => 'AND', $args['meta_query'], $demo];
    }
    return $args;
}, 10, 2);

/* Las categorías del calendario de eventos son vistas con noindex */
add_filter('wp_sitemaps_taxonomies', function ($t) {
    unset($t['tribe_events_cat']);
    return $t;
});

/* Idiomas publicados en TranslatePress además del principal: código => trozo de la dirección (en_GB => en) */
function soliss_idiomas_extra() {
    static $out = null;
    if ($out !== null) {
        return $out;
    }
    $out = [];
    if (!class_exists('TRP_Translate_Press')) {
        return $out;
    }
    $s = TRP_Translate_Press::get_trp_instance()->get_component('settings')->get_settings();
    foreach ((array) ($s['publish-languages'] ?? []) as $c) {
        $slug = strtolower((string) ($s['url-slugs'][$c] ?? ''));
        if ($c !== ($s['default-language'] ?? '') && preg_match('/^[a-z0-9_-]+$/', $slug)) {
            $out[$c] = $slug;
        }
    }
    return $out;
}

/* Todas las direcciones de los demás sitemaps, ya filtradas, en el idioma principal */
function soliss_sitemap_principal() {
    static $todas = null;
    if ($todas !== null) {
        return $todas;
    }
    $todas = [];
    foreach (wp_sitemaps_get_server()->registry->get_providers() as $nombre => $prov) {
        if ($nombre === 'idiomas') {
            continue;
        }
        foreach ($prov->get_sitemap_type_data() as $d) {
            for ($p = 1; $p <= (int) $d['pages']; $p++) {
                foreach ((array) $prov->get_url_list($p, (string) $d['name']) as $e) {
                    if (!empty($e['loc'])) {
                        $todas[] = $e;
                    }
                }
            }
        }
    }
    return $todas;
}

/* Un sitemap por idioma (/wp-sitemap-idiomas-en-1.xml) con las mismas páginas que los demás, en su dirección de ese idioma */
if (class_exists('WP_Sitemaps_Provider')) {
    class Soliss_Sitemap_Idiomas extends WP_Sitemaps_Provider {
        public function __construct() {
            $this->name = 'idiomas';
            $this->object_type = 'idiomas';
        }

        public function get_object_subtypes() {
            $out = [];
            foreach (soliss_idiomas_extra() as $codigo => $slug) {
                $out[$slug] = (object) ['name' => $slug, 'label' => $codigo];
            }
            return $out;
        }

        public function get_url_list($page_num, $object_subtype = '') {
            $codigo = array_search($object_subtype, soliss_idiomas_extra(), true);
            if ($codigo === false) {
                return [];
            }
            $max = wp_sitemaps_get_max_urls($this->object_type);
            $conv = TRP_Translate_Press::get_trp_instance()->get_component('url_converter');
            $out = [];
            foreach (array_slice(soliss_sitemap_principal(), ((int) $page_num - 1) * $max, $max) as $e) {
                $loc = str_replace('#TRPLINKPROCESSED', '', (string) $conv->get_url_for_language($codigo, $e['loc'], ''));
                if ($loc !== '' && $loc !== $e['loc']) {
                    $e['loc'] = $loc;
                    $out[] = $e;
                }
            }
            return $out;
        }

        public function get_max_num_pages($object_subtype = '') {
            return (int) ceil(count(soliss_sitemap_principal()) / wp_sitemaps_get_max_urls($this->object_type));
        }
    }
}

add_action('init', function () {
    if (!soliss_has_seo_plugin() && class_exists('Soliss_Sitemap_Idiomas') && function_exists('wp_register_sitemap_provider') && soliss_idiomas_extra()) {
        wp_register_sitemap_provider('idiomas', new Soliss_Sitemap_Idiomas());
    }
});

/* robots.txt (WordPress solo lo sirve con la web en la raíz del dominio): la búsqueda interna no se rastrea.
   El carrito no se bloquea aquí: ya lleva noindex y, si se bloqueara, Google no llegaría a verlo. */
add_filter('robots_txt', function ($txt, $publica) {
    if (!$publica || soliss_has_seo_plugin()) {
        return $txt;
    }
    $base = trailingslashit((string) wp_parse_url(home_url('/'), PHP_URL_PATH));
    $reglas = ['Disallow: /*?s=', 'Disallow: /*&s=', 'Disallow: ' . $base . 'search/'];
    foreach (soliss_idiomas_extra() as $slug) {
        $reglas[] = 'Disallow: ' . $base . $slug . '/search/';
    }
    $reglas = array_diff($reglas, array_map('trim', preg_split('/\R/', (string) $txt)));
    if (!$reglas) {
        return $txt;
    }
    $bloque = implode("\n", $reglas) . "\n";
    if (preg_match('/^Sitemap:/mi', $txt, $m, PREG_OFFSET_CAPTURE)) {
        return rtrim(substr($txt, 0, $m[0][1])) . "\n" . $bloque . "\n" . substr($txt, $m[0][1]);
    }
    return rtrim($txt) . "\n" . $bloque;
}, 20, 2);
