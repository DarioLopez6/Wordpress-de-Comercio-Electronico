<?php
/*
 * Contenido de la versión 1.11 (se crea una sola vez, al entrar en el panel con el tema actualizado):
 * fotos de la tienda, productos de apoyo, noticias, eventos de ejemplo y comentarios cerrados.
 * Los textos están en data/noticias.json, data/eventos.json y data/apoyo.json.
 * Nada se repite: cada cosa se busca antes (por SKU, título o archivo) y, si ya existe, se deja como está.
 */
if (!defined('ABSPATH')) exit;

/* Sube una imagen del tema a la biblioteca (una sola vez) y devuelve su número */
function soliss_media($rel, $alt = '') {
    $abs = get_template_directory() . '/assets/img/' . $rel;
    if (!file_exists($abs)) {
        return 0;
    }
    $ya = get_posts(['post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_soliss_src', 'meta_value' => $rel]);
    if ($ya) {
        return (int) $ya[0];
    }
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $tmp = wp_tempnam(basename($abs));
    if (!$tmp || !copy($abs, $tmp)) {
        return 0;
    }
    $id = media_handle_sideload(['name' => basename($abs), 'tmp_name' => $tmp], 0);
    if (is_wp_error($id)) {
        @unlink($tmp);
        return 0;
    }
    update_post_meta($id, '_soliss_src', $rel);
    if ($alt !== '') {
        update_post_meta($id, '_wp_attachment_image_alt', $alt);
    }
    return (int) $id;
}

function soliss_admin_id() {
    $u = get_users(['role' => 'administrator', 'number' => 1, 'fields' => 'ID', 'orderby' => 'ID']);
    return $u ? (int) $u[0] : 0;
}

/* Fotos de cada producto: delante y detrás a la vez, por separado y, en las camisetas de la liga, puestas */
function soliss_setup_v11_fotos() {
    if (!function_exists('wc_get_product_id_by_sku')) {
        return;
    }
    $extra = [
        'camiseta-iberdrola-roja' => ['iberdrola-roja-delante', 'iberdrola-roja-detras', 'iberdrola-roja-equipo'],
        'camiseta-iberdrola-rosa' => ['iberdrola-rosa-delante', 'iberdrola-rosa-detras', 'iberdrola-rosa-equipo'],
    ];
    foreach (soliss_data('productos') as $d) {
        $id = wc_get_product_id_by_sku($d['slug']);
        $p = $id ? wc_get_product($id) : null;
        if (!$p) {
            continue;
        }
        $main = soliss_media('tienda/' . $d['slug'] . '-1.jpg', $d['nombre']);
        $gal = [];
        $puestas = isset($extra[$d['slug']]) ? $extra[$d['slug']] : [];
        if ($puestas) $gal[] = soliss_media('tienda/' . $puestas[0] . '.jpg', $d['nombre']);
        foreach (['-2', '-3'] as $s) $gal[] = soliss_media('tienda/' . $d['slug'] . $s . '.jpg', $d['nombre']);
        foreach (array_slice($puestas, 1) as $s) $gal[] = soliss_media('tienda/' . $s . '.jpg', $d['nombre']);
        if ($main) $p->set_image_id($main);
        $p->set_gallery_image_ids(array_values(array_filter($gal)));
        if (!empty($d['texto'])) $p->set_short_description($d['texto']);
        $p->save();
    }
    $dig = ['digital-pack-fondos' => '', 'digital-fondo-ascenso' => '', 'digital-cromos' => 'Colección de 18 cromos digitales de la plantilla del Soliss BM Pozuelo 2026/27, para coleccionar y compartir. Imágenes PNG de alta calidad.'];
    $corto = [
        'digital-pack-fondos' => 'Tres fondos verticales para el móvil con el escudo y los colores del club.',
        'digital-fondo-ascenso' => 'La foto de la celebración del ascenso, en tu pantalla.',
        'digital-cromos' => 'Los 18 cromos de la plantilla, para coleccionar y compartir.',
    ];
    foreach ($dig as $sku => $texto) {
        $id = wc_get_product_id_by_sku($sku);
        $p = $id ? wc_get_product($id) : null;
        if (!$p) {
            continue;
        }
        $m = soliss_media('tienda/' . $sku . '-1.jpg', $p->get_name());
        if ($m) $p->set_image_id($m);
        if ($texto !== '') $p->set_description($texto);
        $p->set_short_description($corto[$sku]);
        $p->save();
    }
}

/* «Apoya a la cantera»: tres niveles con un recuerdo digital */
function soliss_setup_v11_apoyo() {
    if (!class_exists('WC_Product_Simple')) {
        return;
    }
    $t = term_exists('apoyo', 'product_cat');
    if (!$t) {
        $t = wp_insert_term('Apoya a la cantera', 'product_cat', ['slug' => 'apoyo']);
    }
    if (is_wp_error($t)) {
        return;
    }
    $cid = (int) (is_array($t) ? $t['term_id'] : $t);
    $up = wp_upload_dir();
    $dir = trailingslashit($up['basedir']) . 'woocommerce_uploads/';
    wp_mkdir_p($dir);
    foreach (soliss_data('apoyo') as $i => $a) {
        if (wc_get_product_id_by_sku($a['sku'])) {
            continue;
        }
        $src = get_template_directory() . '/assets/digital/' . $a['archivo'];
        if (!file_exists($src) || !copy($src, $dir . $a['archivo'])) {
            continue;
        }
        $p = new WC_Product_Simple();
        $p->set_name($a['nombre']);
        $p->set_status('publish');
        $p->set_sku($a['sku']);
        $p->set_regular_price($a['precio']);
        $p->set_virtual(true);
        $p->set_downloadable(true);
        $p->set_sold_individually(true);
        $p->set_reviews_allowed(false);
        $p->set_short_description($a['corto']);
        $p->set_description($a['texto']);
        $p->set_category_ids([$cid]);
        $p->set_menu_order($i + 1);
        $dl = new WC_Product_Download();
        $dl->set_id(wp_generate_uuid4());
        $dl->set_name('Descargar');
        $dl->set_file(trailingslashit($up['baseurl']) . 'woocommerce_uploads/' . $a['archivo']);
        $p->set_downloads([$dl]);
        $m = soliss_media('tienda/' . $a['sku'] . '-1.jpg', $a['nombre']);
        if ($m) $p->set_image_id($m);
        $p->save();
    }
    $cr = get_template_directory() . '/assets/digital/cromos-plantilla-2026-27.zip';
    if (file_exists($cr)) {
        copy($cr, $dir . 'cromos-plantilla-2026-27.zip');
    }
}

/* Noticias: «foto» es el archivo de assets/img (sin foto, la tarjeta enseña el marcador del título) */
function soliss_setup_v11_noticias() {
    $autor = soliss_admin_id();
    foreach (soliss_data('noticias') as $n) {
        if (get_posts(['title' => $n['titulo'], 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids'])) {
            continue;
        }
        $c = get_term_by('slug', $n['seccion'], 'category');
        $id = wp_insert_post([
            'post_type' => 'post', 'post_status' => 'publish', 'post_title' => $n['titulo'], 'post_date' => $n['fecha'], 'post_author' => $autor,
            'post_excerpt' => $n['resumen'], 'post_content' => soliss_blocks(implode("\n\n", $n['texto'])), 'post_category' => $c ? [(int) $c->term_id] : [],
            'comment_status' => 'closed', 'ping_status' => 'closed',
        ]);
        if ($id && !is_wp_error($id) && !empty($n['foto'])) {
            $m = soliss_media($n['foto'], !empty($n['alt']) ? $n['alt'] : $n['titulo']);
            if ($m) set_post_thumbnail($id, $m);
        }
    }
    // Fotos nuevas para las noticias que ya estaban
    $cambia = [
        'Cuatro incorporaciones para la temporada 2026/27' => 'fotos/posado-rosa.jpg',
        'Jornada 6: el Soliss BM Pozuelo cae por un solo gol en Sagunt (22-21)' => '',
        'Jornada 7: el Soliss BM Pozuelo cae ante el Rocasa Gran Canaria (26-28)' => '',
        'Primera Nacional: el Limobel BM Pozuelo cae en Vícar (32-26)' => '',
        'Nunca rendirse: ya está el catálogo de productos oficiales 2026/27' => 'fotos/noticia-catalogo.jpg',
        'Patrocina al club: dosier de patrocinio 2026/27, «La historia se viste de rojo»' => 'fotos/club-pabellon-espartanas.jpg',
        'Escuela de Balonmano 2026/27: horarios e inscripción' => 'fotos/cantera-campus.jpg',
    ];
    foreach ($cambia as $t => $f) {
        $p = get_posts(['title' => $t, 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids']);
        if (!$p) {
            continue;
        }
        if ($f === '') {
            delete_post_thumbnail($p[0]);
        } elseif ($m = soliss_media($f, $t)) {
            set_post_thumbnail($p[0], $m);
        }
    }
}

/* Eventos de ejemplo, de los cuatro tipos. Llevan la marca _soliss_demo: se quitan de una vez en Ajustes → Soliss BM Pozuelo. */
function soliss_setup_v11_eventos() {
    if (!function_exists('tribe_create_event') || !taxonomy_exists('tribe_events_cat')) {
        return;
    }
    $d = soliss_data('eventos');
    $autor = soliss_admin_id();
    $sedes = [];
    foreach ((array) $d['sedes'] as $k => $s) {
        $ya = get_posts(['post_type' => 'tribe_venue', 'title' => $s['nombre'], 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids']);
        $sedes[$k] = $ya ? (int) $ya[0] : (int) tribe_create_venue(['Venue' => $s['nombre'], 'Address' => $s['direccion'], 'City' => $s['municipio'], 'Province' => 'Ciudad Real', 'Zip' => $s['cp'], 'Country' => 'España', 'post_author' => $autor]);
    }
    $cats = ['actos-del-club' => 'Actos del club', 'campus-y-torneos' => 'Campus y torneos', 'cantera-y-escuela' => 'Cantera y escuela', 'solidarios' => 'Solidarios'];
    foreach ($cats as $slug => $nombre) {
        if (!term_exists($slug, 'tribe_events_cat')) wp_insert_term($nombre, 'tribe_events_cat', ['slug' => $slug]);
    }
    foreach ((array) $d['eventos'] as $e) {
        if (get_posts(['post_type' => 'tribe_events', 'title' => $e['titulo'], 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids'])) {
            continue;
        }
        $todo = empty($e['de']);
        $hora = function ($h) { $p = explode(':', $h); return [(int) $p[0], (int) $p[1]]; };
        $ini = $todo ? [0, 0] : $hora($e['de']);
        $fin = $todo ? [23, 59] : $hora($e['a']);
        $args = [
            'post_title' => $e['titulo'], 'post_content' => soliss_blocks(implode("\n\n", $e['texto'])), 'post_status' => 'publish', 'post_author' => $autor,
            'EventAllDay' => $todo, 'EventTimezone' => 'Europe/Madrid',
            'EventStartDate' => $e['dia'], 'EventEndDate' => !empty($e['hasta']) ? $e['hasta'] : $e['dia'],
            'EventStartHour' => sprintf('%02d', $ini[0]), 'EventStartMinute' => sprintf('%02d', $ini[1]), 'EventEndHour' => sprintf('%02d', $fin[0]), 'EventEndMinute' => sprintf('%02d', $fin[1]),
            'EventShowMap' => false, 'EventShowMapLink' => true, 'EventCurrencySymbol' => '€', 'EventCurrencyCode' => 'EUR', 'EventCurrencyPosition' => 'suffix',
            'comment_status' => 'closed', 'ping_status' => 'closed',
        ];
        if (!empty($sedes[$e['sede']])) {
            $args['Venue'] = ['VenueID' => $sedes[$e['sede']]];
        }
        $id = tribe_create_event($args);
        if (!$id || is_wp_error($id)) {
            continue;
        }
        wp_set_object_terms($id, $e['tipo'], 'tribe_events_cat');
        update_post_meta($id, '_soliss_demo', 1);
        $m = !empty($e['foto']) ? soliss_media('fotos/' . $e['foto'] . '.jpg') : 0;
        if ($m) set_post_thumbnail($id, $m);
    }
}

/* El público no escribe en la web: ni comentarios ni avisos de enlaces */
function soliss_setup_v11_cerrado() {
    global $wpdb;
    update_option('default_comment_status', 'closed');
    update_option('default_ping_status', 'closed');
    update_option('users_can_register', 0);
    $wpdb->query("UPDATE {$wpdb->posts} SET comment_status = 'closed', ping_status = 'closed' WHERE comment_status <> 'closed' OR ping_status <> 'closed'");
}

/* Un paso por cada pantalla del panel que abre quien administra la web. Si un paso se corta, se repite (máximo tres veces). */
function soliss_setup_v11_pasos() {
    return ['soliss_setup_v11_cerrado', 'soliss_setup_v11_fotos', 'soliss_setup_v11_apoyo', 'soliss_setup_v11_noticias', 'soliss_setup_v11_eventos'];
}

add_action('admin_init', function () {
    if (!current_user_can('manage_options') || wp_doing_ajax() || (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE)) {
        return;
    }
    $pasos = soliss_setup_v11_pasos();
    $e = (array) get_option('soliss_v11', []) + ['paso' => 0, 'veces' => 0];
    if ($e['paso'] >= count($pasos)) {
        return;
    }
    if (++$e['veces'] > 3) {
        update_option('soliss_v11', ['paso' => $e['paso'] + 1, 'veces' => 0], false);
        return;
    }
    update_option('soliss_v11', $e, false);
    if (function_exists('set_time_limit')) {
        @set_time_limit(300);
    }
    try {
        call_user_func($pasos[$e['paso']]);
        update_option('soliss_v11', ['paso' => $e['paso'] + 1, 'veces' => 0], false);
    } catch (Throwable $x) {
        // Se vuelve a intentar en la siguiente pantalla del panel.
    }
}, 30);

/* Números de los eventos de ejemplo */
function soliss_demo_ids() {
    return get_posts(['post_type' => 'tribe_events', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => '_soliss_demo', 'meta_value' => '1']);
}

/* Botón de Ajustes: manda a la papelera los eventos de ejemplo */
add_action('admin_post_soliss_demo_off', function () {
    if (!current_user_can('manage_options')) {
        wp_die('Sin permisos');
    }
    check_admin_referer('soliss_demo_off');
    foreach (soliss_demo_ids() as $id) wp_trash_post($id);
    wp_safe_redirect(admin_url('options-general.php?page=soliss-ajustes'));
    exit;
});
