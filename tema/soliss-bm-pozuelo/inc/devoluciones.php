<?php
/*
 * Devoluciones y desistimiento (1.12.6)
 * - Página «Devoluciones y desistimiento» (texto en inc/legal.php) con el modelo de formulario: [soliss_desistimiento]
 * - Botón a esa página desde las condiciones de venta: [soliss_boton_devoluciones]
 * - Una línea en la ficha de cada producto y un enlace en la casilla de condiciones de la caja
 * - Productos digitales: casilla obligatoria en la caja para que la descarga empiece ya, sabiendo
 *   que así se pierde el derecho de desistimiento (art. 103 m del TRLGDCU); se guarda en el pedido
 * - Correos del pedido al cliente: plazos, excepciones, lo aceptado y el modelo de formulario (art. 98.7)
 */
if (!defined('ABSPATH')) exit;

/* ---------- Modelo de formulario (anexo B del TRLGDCU) con los datos del club ---------- */
function soliss_desist_club() {
    return 'Club Balonmano Pozuelo de Calatrava, Ctra. Ciudad Real-Valdepeñas, 0, 13179 Pozuelo de Calatrava (Ciudad Real). ' . soliss_tr('Correo electrónico:') . ' ' . soliss_email();
}

/* Líneas del modelo. En papel lleva la firma; en un correo, el número de pedido */
function soliss_desist_lineas($papel = true) {
    $l = [
        soliss_tr('A la atención de:') . ' ' . soliss_desist_club(),
        soliss_tr('Por la presente le comunico/comunicamos (*) que desisto de mi/desistimos de nuestro (*) contrato de venta del siguiente bien/prestación del siguiente servicio (*):'),
        soliss_tr('Pedido el/recibido el (*):'),
    ];
    if (!$papel) $l[] = soliss_tr('Número de pedido:');
    $l[] = soliss_tr('Nombre del consumidor o de los consumidores:');
    $l[] = soliss_tr('Domicilio del consumidor o de los consumidores:');
    if ($papel) $l[] = soliss_tr('Firma del consumidor o de los consumidores (solo si el presente formulario se presenta en papel):');
    $l[] = soliss_tr('Fecha:');
    return $l;
}

/* El modelo como texto, para el correo que se escribe al club o para copiarlo */
function soliss_desist_texto() {
    $t = '';
    foreach (soliss_desist_lineas(false) as $x) $t .= '– ' . $x . "\n";
    return $t . "\n" . soliss_tr('(*) Táchese lo que no proceda.');
}

add_shortcode('soliss_desistimiento', function () {
    $h = '<div class="cd dsf"><p class="dsf-n">' . esc_html(soliss_tr('(solo debe cumplimentar y enviar el presente formulario si desea desistir del contrato)')) . '</p><ul>';
    foreach (soliss_desist_lineas() as $x) $h .= '<li>' . esc_html($x) . '</li>';
    $h .= '</ul><p class="dsf-n">' . esc_html(soliss_tr('(*) Táchese lo que no proceda.')) . '</p>';
    /* Sin esc_url: quitaría los saltos de línea del cuerpo del correo; cada parte va ya codificada */
    $mail = is_email(soliss_email()) ? soliss_email() : '';
    $href = 'mailto:' . $mail . '?subject=' . rawurlencode(soliss_tr('Desistimiento de mi pedido')) . '&body=' . rawurlencode(str_replace("\n", "\r\n", soliss_desist_texto()));
    $h .= '<div class="row"><a class="btn p sm" href="' . esc_attr($href) . '">' . soliss_icon('mail', 16) . ' ' . esc_html(soliss_tr('Escribir al club con este modelo')) . '</a>'
        . '<button type="button" class="btn s sm" data-texto="' . esc_attr(soliss_desist_texto()) . '">' . esc_html(soliss_tr('Copiar el texto')) . '</button></div></div>';
    return $h;
});

/* ---------- Botón a la página (condiciones de venta) ---------- */
add_shortcode('soliss_boton_devoluciones', function () {
    return '<p class="dvb"><a class="btn p" href="' . esc_url(soliss_route('devoluciones')) . '">' . soliss_icon('vuelta', 18) . ' ' . esc_html(soliss_tr('Devoluciones y desistimiento')) . '</a></p>';
});

/* ---------- Ficha del producto: una línea, después de la guía de tallas o de las ventajas de lo digital ---------- */
add_action('woocommerce_single_product_summary', function () {
    global $product;
    if (!$product) return;
    if ($product->is_downloadable()) {
        $t = 'Sin devolución una vez empezada la descarga.';
        $l = 'Más información';
    } else {
        $t = soliss_is_perso($product) ? '14 días para devolverlo, salvo si lleva tu nombre y número.' : '14 días para devolverlo desde que lo recibes.';
        $l = 'Cómo devolver';
    }
    echo '<ul class="pve pdv"><li><span>' . soliss_icon('vuelta', 18) . '</span><div>' . esc_html(soliss_tr($t)) . ' <a href="' . esc_url(soliss_route('devoluciones')) . '">' . esc_html(soliss_tr($l)) . '</a></div></li></ul>';
}, 36);

/* ---------- Caja ---------- */
function soliss_carro_digital() {
    if (!function_exists('WC') || !WC()->cart) return false;
    foreach (WC()->cart->get_cart() as $it) {
        if (!empty($it['data']) && $it['data']->is_downloadable()) return true;
    }
    return false;
}

/* Marcada en el envío del pedido o, al recalcular la caja, en el formulario que manda WooCommerce */
function soliss_descarga_marcada() {
    if (isset($_POST['soliss_descarga'])) return true;
    if (isset($_POST['post_data'])) {
        $d = [];
        parse_str(wp_unslash($_POST['post_data']), $d);
        return !empty($d['soliss_descarga']);
    }
    return false;
}

/* La casilla de condiciones enlaza también a las devoluciones (en otra pestaña, para no perder la caja) */
add_filter('woocommerce_get_terms_and_conditions_checkbox_text', function () {
    $a = '<a href="' . esc_url(soliss_route('devoluciones')) . '" target="_blank" rel="noopener">' . esc_html(soliss_tr('devoluciones y desistimiento')) . '</a>';
    return sprintf(soliss_tr('He leído y acepto los [terms] y la información sobre %s'), $a);
});

/* Productos digitales: casilla obligatoria antes del botón, con la misma forma que la de condiciones */
add_action('woocommerce_review_order_before_submit', function () {
    if (!soliss_carro_digital()) return;
    echo '<p class="form-row validate-required soliss-dg"><label class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox">'
        . '<input type="checkbox" class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox" name="soliss_descarga" id="soliss_descarga" value="1"' . checked(soliss_descarga_marcada(), true, false) . '>'
        . '<span>' . esc_html(soliss_tr('Acepto que la descarga empiece ya y sé que pierdo el derecho de desistimiento')) . '</span>&nbsp;<abbr class="required" title="' . esc_attr__('required', 'woocommerce') . '">*</abbr></label></p>';
});

add_action('woocommerce_after_checkout_validation', function ($d, $err) {
    if (soliss_carro_digital() && empty($_POST['soliss_descarga'])) {
        $err->add('soliss_descarga', soliss_tr('Para comprar productos digitales, marca la casilla «Acepto que la descarga empiece ya».'));
    }
}, 10, 2);

/* Se guarda cuándo se aceptó, para el correo y para el pedido en el panel */
add_action('woocommerce_checkout_create_order', function ($order) {
    if (soliss_carro_digital() && !empty($_POST['soliss_descarga'])) {
        $order->update_meta_data('_soliss_descarga_ya', current_time('mysql'));
    }
});

add_action('woocommerce_admin_order_data_after_billing_address', function ($order) {
    $f = $order->get_meta('_soliss_descarga_ya');
    if ($f) {
        echo '<p><strong>Descarga inmediata:</strong> aceptada el ' . esc_html(mysql2date('d/m/Y \a \l\a\s H:i', $f)) . ', sabiendo que pierde el derecho de desistimiento en los productos digitales.</p>';
    }
});

/* ---------- Correos del pedido al cliente ---------- */
function soliss_devol_correo($order, $plain = false) {
    $fis = $perso = $dig = false;
    foreach ($order->get_items() as $it) {
        $p = $it->get_product();
        if ($p && $p->is_downloadable()) {
            $dig = true;
        } elseif ($it->get_meta('Nombre y número')) {
            $perso = true;
        } else {
            $fis = true;
        }
    }
    $par = [];
    if ($fis) {
        $par[] = sprintf(soliss_tr('Tienes 14 días naturales desde que recibes el pedido para desistir de la compra sin dar explicaciones: escríbenos a %s con tu número de pedido. Te devolvemos lo que pagaste, incluido el envío, en un máximo de 14 días. Los gastos de devolver el producto corren por tu cuenta, salvo que llegue defectuoso.'), soliss_email());
    }
    if ($perso) {
        $par[] = soliss_tr('Las prendas personalizadas con nombre y número no tienen derecho de desistimiento, porque se hacen según tus indicaciones.');
    }
    $ya = $order->get_meta('_soliss_descarga_ya');
    if ($dig && $ya) {
        $par[] = sprintf(soliss_tr('Antes de comprar aceptaste que la descarga de los productos digitales empiece ya y que, con ello, pierdes el derecho de desistimiento sobre ellos (%s).'), mysql2date(soliss_is_en() ? 'd/m/Y H:i' : 'd/m/Y \a \l\a\s H:i', $ya));
    }
    if (!$par) return '';
    $par[] = soliss_tr('Garantía: 3 años en la ropa y los demás productos físicos, y 2 años en los digitales. Si algo llega defectuoso o no es lo que pediste, escríbenos.');
    $url = soliss_route('devoluciones');
    $tit = soliss_tr('Devoluciones y desistimiento');
    $mod = soliss_tr('Modelo de formulario de desistimiento');
    $nota = soliss_tr('(solo debe cumplimentar y enviar el presente formulario si desea desistir del contrato)');
    $ast = soliss_tr('(*) Táchese lo que no proceda.');
    if ($plain) {
        $t = "\n==========\n\n" . mb_strtoupper($tit) . "\n\n" . implode("\n\n", $par) . "\n\n" . soliss_tr('Todos los detalles:') . ' ' . $url . "\n";
        if ($fis) {
            $t .= "\n" . mb_strtoupper($mod) . "\n" . $nota . "\n";
            foreach (soliss_desist_lineas() as $x) $t .= '– ' . $x . "\n";
            $t .= $ast . "\n";
        }
        return $t;
    }
    $h = '<div style="margin:0 0 40px"><h2>' . esc_html($tit) . '</h2>';
    foreach ($par as $x) $h .= '<p>' . esc_html($x) . '</p>';
    $h .= '<p><a href="' . esc_url($url) . '">' . esc_html(soliss_tr('Todos los detalles en la web')) . '</a></p>';
    if ($fis) {
        $h .= '<h3>' . esc_html($mod) . '</h3><p><em>' . esc_html($nota) . '</em></p><p>';
        foreach (soliss_desist_lineas() as $x) $h .= '– ' . esc_html($x) . '<br>';
        $h .= '</p><p>' . esc_html($ast) . '</p>';
    }
    return $h . '</div>';
}

add_action('woocommerce_email_after_order_table', function ($order, $sent_to_admin, $plain, $email = null) {
    $ids = ['customer_on_hold_order', 'customer_processing_order', 'customer_completed_order', 'customer_invoice'];
    if ($sent_to_admin || !$order || !$email || !in_array($email->id, $ids, true)) return;
    echo soliss_devol_correo($order, $plain); // phpcs:ignore -- ya escapado
}, 20, 4);

/* ---------- Al actualizar el tema: crea la página y pone al día las condiciones mientras sigan siendo el borrador ---------- */
function soliss_setup_devoluciones() {
    $t = soliss_legal_texts();
    foreach (['devoluciones', 'condiciones-de-venta'] as $slug) {
        $p = get_page_by_path($slug);
        if (!$p) {
            wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_title' => $t[$slug][0], 'post_name' => $slug, 'post_content' => soliss_blocks($t[$slug][1])]);
        } elseif (strpos($p->post_content, 'BORRADOR PENDIENTE') !== false) {
            wp_update_post(['ID' => $p->ID, 'post_content' => soliss_blocks($t[$slug][1])]);
        }
    }
}
