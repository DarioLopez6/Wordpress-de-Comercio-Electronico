<?php
/*
 * Configuración de la versión 1.8 (se ejecuta una sola vez al actualizar el tema):
 * textos legales completos, noticias reales con foto, cuentas de usuario desactivadas,
 * zonas de envío, páginas de carrito y pago, términos y condiciones, y productos digitales.
 */
if (!defined('ABSPATH')) exit;

function soliss_set_thumb($post_id, $abs) {
    if (!$post_id || has_post_thumbnail($post_id) || !file_exists($abs)) {
        return;
    }
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $tmp = wp_tempnam(basename($abs));
    if (!$tmp || !copy($abs, $tmp)) {
        return;
    }
    $id = media_handle_sideload(['name' => basename($abs), 'tmp_name' => $tmp], $post_id);
    if (is_wp_error($id)) {
        @unlink($tmp);
        return;
    }
    set_post_thumbnail($post_id, $id);
}

function soliss_setup_legal_v8() {
    foreach (soliss_legal_texts() as $slug => $t) {
        $p = get_page_by_path($slug);
        if (!$p) {
            wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_title' => $t[0], 'post_name' => $slug, 'post_content' => soliss_blocks($t[1])]);
        } elseif (strpos($p->post_content, 'BORRADOR PENDIENTE') !== false) {
            wp_update_post(['ID' => $p->ID, 'post_content' => soliss_blocks($t[1])]);
        }
    }
}

function soliss_setup_news_v8() {
    $hello = get_page_by_path('hello-world', OBJECT, 'post');
    if ($hello) wp_delete_post($hello->ID, true);
    $cat = function ($slug) {
        $term = get_term_by('slug', $slug, 'category');
        return $term ? [(int) $term->term_id] : [];
    };
    $dir = get_template_directory() . '/assets/img/';
    $news = [
        ['Cuatro incorporaciones para la temporada 2026/27', 'club', '2026-09-04 12:00:00', null, 'fotos/equipo-primera.jpg'],
        ['Jornada 6: el Soliss BM Pozuelo cae por un solo gol en Sagunt (22-21)', 'cronica', '2026-10-15 12:00:00', null, 'fotos/club-equipo-grada.jpg'],
        ['Nunca rendirse: ya está el catálogo de productos oficiales 2026/27', 'club', '2026-10-20 12:00:00', null, 'tienda/camiseta-iberdrola-roja.jpg'],
        ['Patrocina al club: dosier de patrocinio 2026/27, «La historia se viste de rojo»', 'club', '2026-10-22 12:00:00', null, 'fotos/noticia-3.jpg'],
        ['Jornada 7: el Soliss BM Pozuelo cae ante el Rocasa Gran Canaria (26-28)', 'cronica', '2026-11-01 12:00:00',
            "El Soliss BM Pozuelo perdió 26-28 ante el Rocasa Gran Canaria el sábado 31 de octubre, a las 18:00 h, en el Pabellón Las Espartanas, en la jornada 7 de la Liga Guerreras Iberdrola.\n\nTodos los resultados, la clasificación y las goleadoras están en la sección Resultados.", 'fotos/socios-grada.jpg'],
        ['Primera Nacional: el Limobel BM Pozuelo cae en Vícar (32-26)', 'cronica', '2026-11-01 11:00:00',
            "El Limobel BM Pozuelo perdió 32-26 ante el C.D. Agrinova BM Vícar el sábado 31 de octubre, a las 18:00 h, en el Pabellón Antonio Rivera, en la jornada 7 del grupo F de la Primera Nacional masculina.\n\nPuedes seguir su calendario y su clasificación en la página del equipo.", 'fotos/noticia-2.jpg'],
        ['Una temporada 2025/26 de podios para la cantera', 'cantera', '2026-06-12 12:00:00',
            "La base del club cerró la temporada 2025/26 con buenos resultados: el juvenil femenino fue tercero regional en la Final Four, el infantil masculino también logró el tercer puesto regional y el alevín femenino fue segundo provincial y disputó la fase regional.\n\nLa cantera es el mayor tesoro del club: más de 300 deportistas repartidos en 14 equipos.", 'fotos/reg-juvenil-fem.jpg'],
        ['Escuela de Balonmano 2026/27: horarios e inscripción', 'cantera', '2026-08-12 12:00:00',
            "Las Escuelas Deportivas Municipales de Pozuelo de Calatrava arrancan el curso 2026/27 con balonmano para prebenjamines, benjamines, alevines y categorías de cantera. El precio es de 35 € la primera escuela y 30 € la segunda y siguientes.\n\nLas inscripciones fueron del 14 al 28 de agosto, con pago por TPV en el gimnasio municipal o por transferencia. Los horarios y el formulario están en la página de Cantera y Escuela.", 'fotos/cantera-alevin-fem.jpg'],
    ];
    foreach ($news as $n) {
        $found = get_posts(['title' => $n[0], 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => 1]);
        if ($found) {
            $pid = $found[0]->ID;
        } else {
            $pid = wp_insert_post(['post_type' => 'post', 'post_status' => 'publish', 'post_title' => $n[0], 'post_date' => $n[2], 'post_content' => soliss_blocks((string) $n[3]), 'post_category' => $cat($n[1])]);
            if (is_wp_error($pid)) continue;
        }
        soliss_set_thumb($pid, $dir . $n[4]);
    }
}

function soliss_setup_shipping() {
    if (!class_exists('WC_Shipping_Zone') || get_option('soliss_zones_v1')) {
        return;
    }
    if (class_exists('WC_Shipping_Zones') && count(WC_Shipping_Zones::get_zones()) > 0) {
        update_option('soliss_zones_v1', 1);
        return;
    }
    try {
        $z1 = new WC_Shipping_Zone();
        $z1->set_zone_name('Ciudad Real (recogida en el club)');
        $z1->set_zone_order(0);
        $z1->add_location('ES:CR', 'state');
        $z1->save();
        $i1 = $z1->add_shipping_method('local_pickup');
        $z2 = new WC_Shipping_Zone();
        $z2->set_zone_name('Resto de España (envío agrupado)');
        $z2->set_zone_order(1);
        $z2->add_location('ES', 'country');
        $z2->save();
        $i2 = $z2->add_shipping_method('flat_rate');
        foreach ([[$i1, 'Recogida en el Pabellón Las Espartanas'], [$i2, 'Envío agrupado a tu provincia']] as $x) {
            $m = WC_Shipping_Zones::get_shipping_method($x[0]);
            if ($m) {
                $o = (array) get_option($m->get_instance_option_key(), []);
                $o['title'] = $x[1];
                $o['cost'] = '0';
                update_option($m->get_instance_option_key(), $o);
            }
        }
        update_option('soliss_zones_v1', 1);
    } catch (Throwable $e) {
        // Si algo falla, las zonas se pueden crear a mano en WooCommerce → Ajustes → Envío.
    }
}

function soliss_setup_digital() {
    if (!class_exists('WC_Product_Simple') || get_option('soliss_digital_v1')) {
        return;
    }
    try {
        $term = term_exists('Digital', 'product_cat');
        if (!$term) {
            $term = wp_insert_term('Digital', 'product_cat', ['slug' => 'digital']);
        }
        $cid = is_array($term) ? (int) $term['term_id'] : (int) $term;
        $up = wp_upload_dir();
        $dir = trailingslashit($up['basedir']) . 'woocommerce_uploads/';
        wp_mkdir_p($dir);
        $items = [
            ['digital-pack-fondos', 'Pack de 3 fondos de pantalla · Marea Espartana', '2.99', 'pack-3-fondos-marea-espartana.zip', 'digital-pack-fondos.jpg', 'Tres fondos de pantalla para el móvil con el escudo, el lema «Orgullo espartano, nunca rendirse» y los colores del club. Formato vertical 1080 × 2340 px.'],
            ['digital-fondo-ascenso', 'Fondo de pantalla · Ascenso a la Liga Guerreras Iberdrola', '1.49', 'fondo-ascenso-2026.jpg', 'digital-fondo-ascenso.jpg', 'Fondo de pantalla del ascenso de 2026, con la foto de la celebración. Formato vertical 1080 × 2340 px.'],
            ['digital-cromos', 'Cromos digitales · Plantilla 2026/27', '4.99', 'cromos-plantilla-2026-27.zip', 'digital-cromos.jpg', 'Colección de 17 cromos digitales de la plantilla del Soliss BM Pozuelo 2026/27, para coleccionar y compartir. Imágenes PNG de alta calidad.'],
        ];
        foreach ($items as $it) {
            if (wc_get_product_id_by_sku($it[0])) {
                continue;
            }
            $src = get_template_directory() . '/assets/digital/' . $it[3];
            if (!file_exists($src) || !copy($src, $dir . $it[3])) {
                continue;
            }
            $p = new WC_Product_Simple();
            $p->set_name($it[1]);
            $p->set_status('publish');
            $p->set_catalog_visibility('visible');
            $p->set_sku($it[0]);
            $p->set_regular_price($it[2]);
            $p->set_virtual(true);
            $p->set_downloadable(true);
            $p->set_sold_individually(true);
            $p->set_short_description('Producto digital del club. Descarga inmediata al terminar la compra.');
            $p->set_description($it[5]);
            $p->set_category_ids([$cid]);
            $dl = new WC_Product_Download();
            $dl->set_id(wp_generate_uuid4());
            $dl->set_name('Descargar');
            $dl->set_file(trailingslashit($up['baseurl']) . 'woocommerce_uploads/' . $it[3]);
            $p->set_downloads([$dl]);
            $id = $p->save();
            if ($id) {
                soliss_set_thumb($id, get_template_directory() . '/assets/img/tienda/' . $it[4]);
            }
        }
        update_option('soliss_digital_v1', 1);
    } catch (Throwable $e) {
        // Los productos digitales se pueden crear a mano en Productos → Añadir nuevo.
    }
}

function soliss_setup_woo_v8() {
    if (!class_exists('WooCommerce')) {
        return;
    }
    update_option('woocommerce_enable_guest_checkout', 'yes');
    update_option('woocommerce_enable_checkout_login_reminder', 'no');
    update_option('woocommerce_enable_signup_and_login_from_checkout', 'no');
    update_option('woocommerce_enable_myaccount_registration', 'no');
    foreach (['cart' => '[woocommerce_cart]', 'checkout' => '[woocommerce_checkout]'] as $k => $sc) {
        $id = function_exists('wc_get_page_id') ? (int) wc_get_page_id($k) : 0;
        if ($id > 0) {
            $p = get_post($id);
            if ($p && (strpos($p->post_content, 'wp:woocommerce') !== false || trim($p->post_content) === '')) {
                wp_update_post(['ID' => $id, 'post_content' => $sc]);
            }
        }
    }
    $t = get_page_by_path('condiciones-de-venta');
    if ($t) update_option('woocommerce_terms_page_id', $t->ID);
    $pv = get_page_by_path('politica-de-privacidad');
    if ($pv) update_option('wp_page_for_privacy_policy', $pv->ID);
    soliss_setup_shipping();
    soliss_setup_digital();
}

function soliss_setup_v8() {
    foreach (['soliss_setup_legal_v8', 'soliss_setup_news_v8', 'soliss_setup_woo_v8'] as $fn) {
        try {
            call_user_func($fn);
        } catch (Throwable $e) {
            // Un paso que falle no impide los demás.
        }
    }
}
