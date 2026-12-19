<?php
/*
 * Configuración automática al activar el tema:
 * crea las páginas (con sus URLs), pone "Inicio" como portada y "Noticias" como página de entradas,
 * activa enlaces permanentes con /nombre/, crea las categorías, las noticias de ejemplo
 * y los textos legales (borrador editable desde Páginas).
 */
if (!defined('ABSPATH')) exit;

add_action('after_switch_theme', 'soliss_setup');

function soliss_blocks($text) {
    $out = '';
    foreach (preg_split("/\n\s*\n/", $text) as $p) {
        $p = trim($p);
        if ($p === '') continue;
        if (strpos($p, '[soliss_') === 0 || strpos($p, '[cmplz-') === 0) {
            $out .= "<!-- wp:shortcode -->\n" . $p . "\n<!-- /wp:shortcode -->\n\n";
        } elseif (strpos($p, '## ') === 0) {
            $out .= "<!-- wp:heading {\"level\":2} -->\n<h2>" . esc_html(substr($p, 3)) . "</h2>\n<!-- /wp:heading -->\n\n";
        } else {
            $out .= "<!-- wp:paragraph -->\n<p>" . wp_kses_post(nl2br(esc_html($p))) . "</p>\n<!-- /wp:paragraph -->\n\n";
        }
    }
    return $out;
}

function soliss_setup() {
    global $wp_rewrite;

    $defs = [
        ['inicio', 'Inicio', ''],
        ['club', 'El club', ''],
        ['equipos', 'Equipos', ''],
        ['primera', 'Soliss BM Pozuelo', 'equipos'],
        ['masculino', 'Limobel BM Pozuelo', 'equipos'],
        ['filial', 'Ayto. Carrión · BM Pozuelo', 'equipos'],
        ['regionales', 'Equipos regionales', 'equipos'],
        ['cantera', 'Cantera y Escuela', 'equipos'],
        ['calendario', 'Calendario', ''],
        ['resultados', 'Competición y resultados', ''],
        ['noticias', 'Noticias', ''],
        ['blog', 'Redes y blog', ''],
        ['socios', 'Socios', ''],
        ['tienda', 'Tienda', ''],
        ['patrocinadores', 'Patrocinadores', ''],
        ['contacto', 'Contacto', ''],
    ];

    $ids = [];
    foreach ($defs as $d) {
        $slug = $d[0];
        $title = $d[1];
        $parent = $d[2];
        $path = $parent ? $parent . '/' . $slug : $slug;
        $existing = get_page_by_path($path);
        if ($existing) {
            $ids[$slug] = (int) $existing->ID;
            continue;
        }
        $id = wp_insert_post([
            'post_type' => 'page',
            'post_status' => 'publish',
            'post_title' => $title,
            'post_name' => $slug,
            'post_parent' => $parent ? (isset($ids[$parent]) ? $ids[$parent] : 0) : 0,
            'post_content' => '',
        ]);
        $ids[$slug] = is_wp_error($id) ? 0 : (int) $id;
    }

    // Textos legales: páginas normales, editables con el editor de bloques
    foreach (soliss_legal_texts() as $slug => $t) {
        if (!get_page_by_path($slug)) {
            wp_insert_post([
                'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $t[0], 'post_name' => $slug,
                'post_content' => soliss_blocks($t[1]),
            ]);
        }
    }

    if (!get_option('soliss_setup_v1')) {
        update_option('show_on_front', 'page');
        if (!empty($ids['inicio'])) update_option('page_on_front', $ids['inicio']);
        if (!empty($ids['noticias'])) update_option('page_for_posts', $ids['noticias']);
        update_option('blogname', 'Soliss BM Pozuelo');
        update_option('blogdescription', '#MareaEspartana · Club Balonmano Pozuelo de Calatrava');
        if (!get_option('permalink_structure')) {
            $wp_rewrite->set_permalink_structure('/%postname%/');
        }
        $default_cat = (int) get_option('default_category');
        wp_update_term($default_cat, 'category', ['name' => 'Crónicas', 'slug' => 'cronica']);
        foreach ([['club', 'Institucional'], ['cantera', 'Cantera']] as $c) {
            if (!term_exists($c[0], 'category')) {
                wp_insert_term($c[1], 'category', ['slug' => $c[0]]);
            }
        }
        // El contenido de muestra de WordPress, en inglés o en español, va a la papelera
        foreach ([['hello-world', 'post'], ['hola-mundo', 'post'], ['sample-page', 'page'], ['pagina-ejemplo', 'page']] as $m) {
            $muestra = get_page_by_path($m[0], OBJECT, $m[1]);
            if ($muestra) wp_trash_post($muestra->ID);
        }
        update_option('soliss_setup_v1', 1);
    }

    // Versión 2: noticias de ejemplo con datos reales del club (sustituyen a las de la maqueta)
    if (!get_option('soliss_setup_v2')) {
        $old = [
            'El Soliss Pozuelo roza la gesta ante el Super Amara Bera Bera (25-28)',
            'Histórico: Pozuelo asciende a la Liga Guerreras Iberdrola',
            'El Ayuntamiento invierte unos 800.000 € en un nuevo pabellón anexo',
        ];
        foreach ($old as $t) {
            $found = get_posts(['title' => $t, 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => 1]);
            if ($found) wp_delete_post($found[0]->ID, true);
        }
        $cat = function ($slug) {
            $term = get_term_by('slug', $slug, 'category');
            return $term ? [(int) $term->term_id] : [];
        };
        $news = [
            ['club', 'Cuatro incorporaciones para la temporada 2026/27', '2026-09-04 12:00:00',
                "El Soliss BM Pozuelo ha reforzado la plantilla con cuatro incorporaciones para su estreno en la Liga Guerreras Iberdrola: Sol Azcune, procedente de Elda Prestigio; Sofía Ballada, de Balonmano Zuazo Femenino; Lucía Chumillas, de Grafometal Sporting La Rioja, y Lucía Dalle Crode, del Handball Erice italiano.\n\nEn sentido contrario, han dejado el club Noelia Domínguez (BM T-Maravilla Melilla), Selena Maitini (Schär Colores Zaragoza) y Catalina Moreno (BM Bolaños).\n\nPuedes ver la plantilla completa en la página del primer equipo."],
            ['cronica', 'Jornada 6: el Soliss BM Pozuelo cae por un solo gol en Sagunt (22-21)', '2026-10-15 12:00:00',
                "El Soliss BM Pozuelo perdió por la mínima (22-21) ante el CBM Morvedre en el Pabellón René Marigil, en la jornada 6 de la Liga Guerreras Iberdrola, disputada el 14 de octubre.\n\nEl equipo vuelve a competir en casa el sábado 31 de octubre a las 18:00 h, en el Pabellón Las Espartanas, frente al Rocasa Gran Canaria.\n\nLa clasificación y todos los resultados están en la sección Competición y resultados."],
            ['club', 'Nunca rendirse: ya está el catálogo de productos oficiales 2026/27', '2026-10-20 12:00:00',
                "El club presenta su catálogo de productos oficiales de la temporada 2026/27, con el lema «Nunca rendirse»: polos negro y rojo, chándal y sudadera oficiales, camisetas de entrenamiento y las camisetas de juego de la Liga Guerreras Iberdrola y de Primera Nacional.\n\nLos socios disfrutan de precios más bajos en todos los productos. Las camisetas de juego admiten nombre y número por 2 € más.\n\nConsulta los precios y la tabla de medidas en la Tienda."],
            ['club', 'Patrocina al club: dosier de patrocinio 2026/27, «La historia se viste de rojo»', '2026-10-22 12:00:00',
                "El Club Balonmano Pozuelo de Calatrava ha publicado su dosier de patrocinio para la temporada 2026/27. Las propuestas van desde la categoría A, como empresa socio protectora, hasta el naming de equipos, e incluyen presencia en redes, lonas en el pabellón, presencia en las retransmisiones y publicidad en camisetas.\n\nPuedes consultar todas las categorías en la página de Patrocinadores y descargar el dosier completo. Para más información: balonmanopozuelocva@gmail.com · 666 67 66 86."],
        ];
        foreach ($news as $n) {
            wp_insert_post([
                'post_type' => 'post', 'post_status' => 'publish', 'post_title' => $n[1], 'post_date' => $n[2],
                'post_content' => soliss_blocks($n[3]), 'post_category' => $cat($n[0]),
            ]);
        }
        update_option('soliss_setup_v2', 1);
    }

    if (!get_option('soliss_cookies_text_v4')) {
        $ck = get_page_by_path('politica-de-cookies');
        $legal = soliss_legal_texts();
        if ($ck && strpos($ck->post_content, 'BORRADOR PENDIENTE') !== false) {
            wp_update_post(['ID' => $ck->ID, 'post_content' => soliss_blocks($legal['politica-de-cookies'][1])]);
        }
        update_option('soliss_cookies_text_v4', 1);
    }

    if (!get_option('soliss_cookies_text_v5')) {
        $ck = get_page_by_path('politica-de-cookies');
        $legal = soliss_legal_texts();
        if ($ck && strpos($ck->post_content, 'BORRADOR PENDIENTE') !== false) {
            wp_update_post(['ID' => $ck->ID, 'post_content' => soliss_blocks($legal['politica-de-cookies'][1])]);
        }
        update_option('soliss_cookies_text_v5', 1);
    }

    if (!get_option('soliss_cookies_text_v6')) {
        $ck = get_page_by_path('politica-de-cookies');
        $legal = soliss_legal_texts();
        if ($ck && strpos($ck->post_content, 'BORRADOR PENDIENTE') !== false) {
            wp_update_post(['ID' => $ck->ID, 'post_content' => soliss_blocks($legal['politica-de-cookies'][1])]);
        }
        update_option('soliss_cookies_text_v6', 1);
    }

    if (!get_option('soliss_cookies_text_v7')) {
        $ck = get_page_by_path('politica-de-cookies');
        $legal = soliss_legal_texts();
        if ($ck && strpos($ck->post_content, 'BORRADOR PENDIENTE') !== false) {
            wp_update_post(['ID' => $ck->ID, 'post_content' => soliss_blocks($legal['politica-de-cookies'][1])]);
        }
        update_option('soliss_cookies_text_v7', 1);
    }

    if (!get_option('soliss_titles_v3')) {
        $page = get_page_by_path('equipos/filial');
        if ($page) wp_update_post(['ID' => $page->ID, 'post_title' => 'Ayto. Carrión · BM Pozuelo']);
        update_option('soliss_titles_v3', 1);
    }

    if (!get_option('soliss_setup_v8')) {
        soliss_setup_v8();
        update_option('soliss_setup_v8', 1);
    }

    /* 1.12.6: página de devoluciones y condiciones de venta al día (inc/devoluciones.php) */
    if (!get_option('soliss_devoluciones_v1') && function_exists('soliss_setup_devoluciones')) {
        soliss_setup_devoluciones();
        update_option('soliss_devoluciones_v1', 1);
    }

    $wp_rewrite->flush_rules(true);
}
