<?php
/*
 * Ajustes → Soliss BM Pozuelo
 * Aquí se cambian, sin tocar código: enlaces de Cluber, contacto, redes sociales y datos de la competición.
 */
if (!defined('ABSPATH')) exit;

function soliss_settings_fields() {
    return [
        'Cluber (socios y entradas)' => [
            'cluber_socio'      => ['Enlace para hacerse socio', 'url', SOLISS_CLUBER_SOCIOS],
            'cluber_entradas'   => ['Enlace para comprar entradas', 'url', SOLISS_CLUBER_ENTRADAS],
            'cluber_asistencia' => ['Enlace para confirmar asistencia', 'url', SOLISS_CLUBER],
        ],
        'Tienda: envío agrupado' => [
            'envio_minimo' => ['Prendas mínimas por provincia para hacer un envío', 'number', '50'],
        ],
        'Contacto' => [
            'email'    => ['Correo electrónico del club', 'email', 'balonmanopozuelocva@gmail.com'],
            'telefono' => ['Teléfono / WhatsApp', 'text', '666 67 66 86'],
        ],
        'Redes sociales' => [
            'instagram' => ['Instagram (dirección completa)', 'url', 'https://www.instagram.com/bmpozuelocva'],
            'x'         => ['X (dirección completa)', 'url', 'https://x.com/BMPozueloCva'],
            'facebook'  => ['Facebook (dirección completa)', 'url', 'https://www.facebook.com/p/Balonmano-Pozuelo-de-Calatrava-61554418262316/'],
            'youtube'   => ['YouTube (dirección completa)', 'url', 'https://www.youtube.com/@bmpozuelocva'],
            'whatsapp'  => ['Canal de WhatsApp (dirección completa)', 'url', SOLISS_WHATSAPP],
            'video'     => ['Vídeo destacado de YouTube en «Redes y blog» (dirección del vídeo)', 'url', 'https://youtu.be/_J_pu7aerg4'],
        ],
        'Filial: competición en la RFEBM' => [
            'rfebm_dhp_url' => ['Dirección de la clasificación (copiada de resultadosbalonmano.isquad.es)', 'url', ''],
        ],
        'Limobel: competición en la RFEBM' => [
            'rfebm_pnm_url' => ['Dirección de la clasificación (copiada de resultadosbalonmano.isquad.es)', 'url', ''],
        ],
        'Competición (RFEBM)' => [
            'rfebm_id'   => ['Número de la competición (id)', 'number', '1038107'],
            'rfebm_cat'  => ['Número de categoría (id_categoria)', 'number', '3018'],
            'rfebm_comp' => ['Número de competición (id_competicion)', 'number', '211439'],
        ],
    ];
}

add_action('admin_menu', function () {
    add_options_page('Soliss BM Pozuelo', 'Soliss BM Pozuelo', 'manage_options', 'soliss-ajustes', 'soliss_settings_page');
});

add_action('admin_init', function () {
    register_setting('soliss_group', 'soliss_options', ['sanitize_callback' => 'soliss_sanitize_options']);
});

function soliss_sanitize_options($in) {
    $out = [];
    foreach (soliss_settings_fields() as $fields) {
        foreach ($fields as $key => $f) {
            $v = isset($in[$key]) ? trim((string) $in[$key]) : '';
            if ($f[1] === 'url') {
                $v = esc_url_raw($v);
            } elseif ($f[1] === 'email') {
                $v = sanitize_email($v);
            } elseif ($f[1] === 'number') {
                $v = preg_replace('/\D/', '', $v);
            } else {
                $v = sanitize_text_field($v);
            }
            $out[$key] = $v;
        }
    }
    $out['sp'] = [];
    foreach (soliss_data('patrocinadores') as $sp) {
        $k = sanitize_title($sp['nombre']);
        $v = (isset($in['sp']) && is_array($in['sp']) && isset($in['sp'][$k])) ? esc_url_raw(trim((string) $in['sp'][$k])) : '';
        if ($v !== '') {
            $out['sp'][$k] = $v;
        }
    }
    soliss_rf_flush();
    return $out;
}

function soliss_settings_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    $o = get_option('soliss_options', []);
    $o = is_array($o) ? $o : [];
    echo '<div class="wrap"><h1>Soliss BM Pozuelo · Ajustes de la web</h1>';
    if (isset($_GET['flushed'])) {
        echo '<div class="notice notice-success"><p>Datos de la RFEBM actualizados.</p></div>';
    }
    echo '<form method="post" action="options.php">';
    settings_fields('soliss_group');
    foreach (soliss_settings_fields() as $title => $fields) {
        echo '<h2>' . esc_html($title) . '</h2><table class="form-table" role="presentation">';
        foreach ($fields as $key => $f) {
            $val = isset($o[$key]) ? $o[$key] : '';
            echo '<tr><th scope="row"><label for="so_' . esc_attr($key) . '">' . esc_html($f[0]) . '</label></th><td>';
            echo '<input class="regular-text" type="' . ($f[1] === 'number' ? 'text' : esc_attr($f[1])) . '" id="so_' . esc_attr($key) . '" name="soliss_options[' . esc_attr($key) . ']" value="' . esc_attr($val) . '" placeholder="' . esc_attr($f[2]) . '">';
            echo '</td></tr>';
        }
        echo '</table>';
    }
    echo '<h2>Webs de los patrocinadores</h2><p>Escribe la dirección completa (con https://) a la que debe llevar cada logo. Si dejas el campo vacío, el logo no es un enlace.</p>';
    echo '<table class="widefat striped" style="max-width:900px"><thead><tr><th>Patrocinador</th><th>Dirección web</th></tr></thead><tbody>';
    $sp_saved = (isset($o['sp']) && is_array($o['sp'])) ? $o['sp'] : [];
    foreach (soliss_data('patrocinadores') as $sp) {
        if (!empty($sp['oculto'])) continue;
        $k = sanitize_title($sp['nombre']);
        echo '<tr><td>' . esc_html($sp['nombre']) . '</td><td><input class="regular-text" style="width:100%" type="url" name="soliss_options[sp][' . esc_attr($k) . ']" value="' . esc_attr(isset($sp_saved[$k]) ? $sp_saved[$k] : '') . '" placeholder="' . esc_attr($sp['url']) . '"></td></tr>';
    }
    echo '</tbody></table>';
    submit_button('Guardar cambios');
    echo '</form>';
    echo '<hr><h2>Resultados y clasificación</h2><p>Los datos de la RFEBM se actualizan solos cada 15 minutos. Si quieres refrescarlos ahora:</p>';
    echo '<p><a class="button" href="' . esc_url(wp_nonce_url(admin_url('admin-post.php?action=soliss_flush'), 'soliss_flush')) . '">Actualizar datos de la RFEBM ahora</a></p>';
    $demo = get_option('soliss_demo_cal') === '1';
    echo '<hr><h2>Calendario: eventos de prueba</h2><p>Muestra en el calendario unos partidos y eventos inventados de noviembre y diciembre para ver cómo queda. No se guardan en la base de datos. Desactívalo antes de publicar la web.</p>';
    echo '<p>Estado: <b>' . ($demo ? 'ACTIVADOS' : 'desactivados') . '</b> <a class="button" href="' . esc_url(wp_nonce_url(admin_url('admin-post.php?action=soliss_demo_cal'), 'soliss_demo_cal')) . '">' . ($demo ? 'Desactivar eventos de prueba' : 'Activar eventos de prueba') . '</a></p>';
    $ej = count(soliss_demo_ids());
    if ($ej) {
        echo '<h3>Eventos de ejemplo</h3><p>Hay <b>' . (int) $ej . '</b> eventos inventados (campus, torneos, actos…) para enseñar la web. Quítalos antes de publicarla: van a la papelera de Eventos y se pueden recuperar.</p>';
        echo '<p><a class="button" href="' . esc_url(wp_nonce_url(admin_url('admin-post.php?action=soliss_demo_off'), 'soliss_demo_off')) . '">Quitar los eventos de ejemplo</a></p>';
    }
    echo '<hr><h2>Diagnóstico de la RFEBM</h2><p>Si el calendario, los resultados o la clasificación no cargan, pulsa aquí y dime lo que sale.</p>';
    echo '<p><a class="button" href="' . esc_url(wp_nonce_url(admin_url('options-general.php?page=soliss-ajustes&diag=1'), 'soliss_diag')) . '">Probar conexión con la RFEBM</a></p>';
    if (isset($_GET['diag']) && isset($_GET['_wpnonce']) && wp_verify_nonce($_GET['_wpnonce'], 'soliss_diag')) {
        echo '<div style="background:#fff;border:1px solid #ccd0d4;padding:12px 16px;max-width:900px">';
        foreach (['lgi' => 'Liga Guerreras Iberdrola', 'dhp' => 'Filial (Plata femenina)', 'pnm' => 'Limobel (Primera Nacional)'] as $k => $nombre) {
            $d = soliss_rf_diagnose($k);
            echo '<h3 style="margin:10px 0 6px">' . esc_html($nombre) . '</h3><ul style="margin:0 0 8px 18px;list-style:disc">';
            foreach ($d['lines'] as $l) echo '<li>' . esc_html($l) . '</li>';
            echo '</ul>';
        }
        echo '</div>';
    }
    echo '<hr><h2>Tienda (WooCommerce)</h2><p>Después de importar los productos, pulsa este botón para poner a cada uno su foto del catálogo.</p>';
    if (isset($_GET['fotos'])) {
        echo '<div class="notice notice-success"><p>Fotos asignadas: ' . (int) $_GET['fotos'] . '.</p></div>';
    }
    echo '<p><a class="button" href="' . esc_url(wp_nonce_url(admin_url('admin-post.php?action=soliss_product_images'), 'soliss_product_images')) . '">Asignar fotos a los productos</a></p>';
    echo '</div>';
}

add_action('admin_post_soliss_product_images', function () {
    if (!current_user_can('manage_options')) {
        wp_die('Sin permisos');
    }
    check_admin_referer('soliss_product_images');
    $n = 0;
    if (function_exists('wc_get_product_id_by_sku')) {
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';
        foreach (soliss_data('productos') as $p) {
            $id = wc_get_product_id_by_sku($p['slug']);
            if (!$id || has_post_thumbnail($id)) {
                continue;
            }
            $src = get_template_directory() . '/assets/img/tienda/' . $p['img'];
            if (!file_exists($src)) {
                continue;
            }
            $tmp = wp_tempnam($p['img']);
            if (!$tmp || !copy($src, $tmp)) {
                continue;
            }
            $att = media_handle_sideload(['name' => $p['img'], 'tmp_name' => $tmp], $id);
            if (is_wp_error($att)) {
                @unlink($tmp);
            } else {
                set_post_thumbnail($id, $att);
                $n++;
            }
        }
    }
    wp_safe_redirect(admin_url('options-general.php?page=soliss-ajustes&fotos=' . $n));
    exit;
});

add_action('admin_post_soliss_flush', function () {
    if (!current_user_can('manage_options')) {
        wp_die('Sin permisos');
    }
    check_admin_referer('soliss_flush');
    soliss_rf_flush();
    wp_safe_redirect(admin_url('options-general.php?page=soliss-ajustes&flushed=1'));
    exit;
});


add_action('admin_post_soliss_demo_cal', function () {
    if (!current_user_can('manage_options')) {
        wp_die('Sin permisos');
    }
    check_admin_referer('soliss_demo_cal');
    update_option('soliss_demo_cal', get_option('soliss_demo_cal') === '1' ? '0' : '1');
    wp_safe_redirect(admin_url('options-general.php?page=soliss-ajustes'));
    exit;
});
