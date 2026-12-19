<?php
/*
 * Tienda (WooCommerce):
 *  - Envío agrupado: el club solo envía a una provincia cuando se reúnen X prendas (Ajustes → «Tienda: envío agrupado»).
 *    En Ciudad Real no se envía: se recoge en el club.
 *  - Pago más sencillo: sin empresa, sin segunda línea de dirección, sin cuentas de usuario.
 *  - Elección de cookies guardada por el servidor (cookie HttpOnly).
 */
if (!defined('ABSPATH')) exit;

function soliss_ship_min() {
    return max(1, (int) soliss_opt('envio_minimo', 50));
}

/* Prendas físicas ya pedidas y pendientes de enviar, por provincia (pedidos «en proceso» o «en espera») */
function soliss_prov_counts() {
    $c = get_transient('soliss_prov_counts');
    if (is_array($c)) {
        return $c;
    }
    $out = [];
    if (function_exists('wc_get_orders')) {
        $orders = wc_get_orders(['status' => ['processing', 'on-hold'], 'limit' => -1]);
        foreach ($orders as $o) {
            $pick = false;
            foreach ($o->get_shipping_methods() as $sm) {
                if (strpos((string) $sm->get_method_id(), 'pickup') !== false) {
                    $pick = true;
                }
            }
            if ($pick) {
                continue;
            }
            $st = $o->get_shipping_state();
            if (!$st) {
                $st = $o->get_billing_state();
            }
            if (!$st) {
                continue;
            }
            $n = 0;
            foreach ($o->get_items() as $it) {
                $p = $it->get_product();
                if ($p && ($p->is_virtual() || $p->is_downloadable())) {
                    continue;
                }
                $n += (int) $it->get_quantity();
            }
            $out[$st] = (isset($out[$st]) ? $out[$st] : 0) + $n;
        }
    }
    set_transient('soliss_prov_counts', $out, 5 * MINUTE_IN_SECONDS);
    return $out;
}

add_action('woocommerce_new_order', function () {
    delete_transient('soliss_prov_counts');
});
add_action('woocommerce_order_status_changed', function () {
    delete_transient('soliss_prov_counts');
});

function soliss_state_name($code) {
    if (function_exists('WC') && WC()->countries) {
        $s = WC()->countries->get_states('ES');
        if (is_array($s) && isset($s[$code])) {
            return $s[$code];
        }
    }
    return $code;
}

function soliss_cart_physical_qty() {
    $n = 0;
    if (function_exists('WC') && WC()->cart) {
        foreach (WC()->cart->get_cart() as $it) {
            $p = $it['data'];
            if ($p && ($p->is_virtual() || $p->is_downloadable())) {
                continue;
            }
            $n += (int) $it['quantity'];
        }
    }
    return $n;
}

function soliss_ship_help() {
    $min = soliss_ship_min();
    return '<button type="button" class="qm" aria-label="¿Cómo funciona el envío agrupado?" onclick="var d=this.parentNode.querySelector(\'.qm-d\');d.hidden=!d.hidden">?</button>'
        . '<div class="qm-d" hidden><b>¿Cómo funciona el envío agrupado?</b><br>Para reducir costes, el club envía los pedidos de cada provincia en un único envío cuando se reúnen ' . (int) $min . ' prendas. '
        . 'Tu pedido queda confirmado desde que lo haces y se envía en cuanto se completa el grupo de tu provincia. '
        . 'Si prefieres no esperar, puedes recogerlo en el Pabellón Las Espartanas de Pozuelo de Calatrava (Ciudad Real).</div>';
}

/* Texto con el contador de prendas de una provincia. $mine = prendas del carrito actual */
function soliss_ship_box_html($state, $mine = 0) {
    $min = soliss_ship_min();
    if ($state === 'CR') {
        return '<div class="shipbox"><b>Recogida en el club</b><p>En la provincia de Ciudad Real no se envía: recoge tu pedido en el Pabellón Las Espartanas (Ctra. Ciudad Real-Valdepeñas, 0, Pozuelo de Calatrava).</p></div>';
    }
    if (!$state) {
        return '<div class="shipbox"><b>Envío agrupado por provincia</b><p>Elige tu provincia para ver cuántas prendas faltan para completar el envío.</p>' . soliss_ship_help() . '</div>';
    }
    $counts = soliss_prov_counts();
    $have = isset($counts[$state]) ? (int) $counts[$state] : 0;
    $total = $have + (int) $mine;
    $rem = max(0, $min - $total);
    $pct = min(100, (int) round($total * 100 / $min));
    $name = soliss_state_name($state);
    $txt = $rem > 0
        ? 'Quedan <b>' . $rem . '</b> prendas para completar el envío a ' . esc_html($name) . '.'
        : 'El envío a ' . esc_html($name) . ' está completo: tu pedido saldrá en el próximo envío.';
    return '<div class="shipbox"><b>Envío agrupado a ' . esc_html($name) . '</b><div class="pbar"><i style="width:' . $pct . '%"></i></div>'
        . '<p>' . $total . ' de ' . $min . ' prendas. ' . $txt . '</p>' . soliss_ship_help() . '</div>';
}

add_action('woocommerce_review_order_after_shipping', function () {
    $st = (function_exists('WC') && WC()->customer) ? WC()->customer->get_shipping_state() : '';
    echo '<tr class="soliss-envio"><td colspan="2">' . soliss_ship_box_html($st, soliss_cart_physical_qty()) . '</td></tr>';
});
add_action('woocommerce_cart_totals_after_shipping', function () {
    $st = (function_exists('WC') && WC()->customer) ? WC()->customer->get_shipping_state() : '';
    echo '<tr class="soliss-envio"><td colspan="2">' . soliss_ship_box_html($st, soliss_cart_physical_qty()) . '</td></tr>';
});

/* Pequeño selector de provincia en la ficha del producto */
add_action('woocommerce_single_product_summary', function () {
    global $product;
    if (!$product || $product->is_virtual() || $product->is_downloadable()) {
        return;
    }
    $states = (function_exists('WC') && WC()->countries) ? WC()->countries->get_states('ES') : [];
    if (!is_array($states) || !$states) {
        return;
    }
    $cur = (function_exists('WC') && WC()->customer) ? WC()->customer->get_shipping_state() : '';
    $o = '<option value="">Elige tu provincia…</option>';
    foreach ($states as $code => $name) {
        $o .= '<option value="' . esc_attr($code) . '"' . selected($cur, $code, false) . '>' . esc_html($name) . '</option>';
    }
    echo '<div class="shipw"><label for="provsel">¿Cuántas prendas faltan para el envío a tu provincia?</label><select id="provsel" onchange="provCheck(this)">' . $o . '</select><div id="provres" aria-live="polite">' . ($cur ? soliss_ship_box_html($cur, 0) : '') . '</div></div>';
}, 34);

function soliss_ajax_prov() {
    $st = isset($_GET['state']) ? sanitize_text_field(wp_unslash($_GET['state'])) : '';
    wp_send_json_success(['html' => soliss_ship_box_html($st, 0)]);
}
add_action('wp_ajax_soliss_prov', 'soliss_ajax_prov');
add_action('wp_ajax_nopriv_soliss_prov', 'soliss_ajax_prov');

/* ---------- Pago más sencillo ---------- */
add_filter('woocommerce_checkout_fields', function ($f) {
    foreach (['billing_company', 'billing_address_2'] as $k) {
        unset($f['billing'][$k]);
    }
    foreach (['shipping_company', 'shipping_address_2'] as $k) {
        unset($f['shipping'][$k]);
    }
    return $f;
});
add_filter('woocommerce_ship_to_different_address_checked', '__return_false');

/* ---------- Elección de cookies ----------
   Con Complianz activo, el aviso y la elección son suyos (cookies «cmplz_…») y el tema solo escucha: lo de terceros
   (resultados de la RFEBM, vídeos de YouTube) y la medición del origen de las compras esperan a «Terceros y medición»
   (categoría «marketing» de Complianz). Sin Complianz, vuelve el aviso propio del tema (cookie «soliss_ck»). */
function soliss_cmplz() {
    return defined('CMPLZ_VERSION') && function_exists('cmplz_get_option') && cmplz_get_option('enable_cookie_banner') === 'yes';
}

function soliss_cmplz_terceros() {
    $k = (class_exists('COMPLIANZ') && isset(COMPLIANZ::$banner_loader) ? COMPLIANZ::$banner_loader->get_cookie_prefix() : 'cmplz_') . 'marketing';
    return isset($_COOKIE[$k]) && $_COOKIE[$k] === 'allow';
}

/* Sin Complianz: la elección la guarda el servidor (HttpOnly, SameSite) */
function soliss_ck_value() {
    return (isset($_COOKIE['soliss_ck']) && $_COOKIE['soliss_ck'] === 'all') ? 'all' : ((isset($_COOKIE['soliss_ck']) && $_COOKIE['soliss_ck'] === 'necessary') ? 'necessary' : '');
}

function soliss_ajax_ck() {
    $v = (isset($_POST['v']) && $_POST['v'] === 'all') ? 'all' : 'necessary';
    setcookie('soliss_ck', $v, [
        'expires' => time() + 180 * DAY_IN_SECONDS,
        'path' => '/',
        'secure' => is_ssl(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    wp_send_json_success(['v' => $v]);
}
add_action('wp_ajax_soliss_ck', 'soliss_ajax_ck');
add_action('wp_ajax_nopriv_soliss_ck', 'soliss_ajax_ck');


/* Títulos del pago más claros */
add_filter('gettext', function ($t, $o, $d) {
    if ($d !== 'woocommerce' || !did_action('wp') || !function_exists('is_checkout') || !is_checkout()) return $t;
    static $m = [
        'Billing details' => 'Tus datos y entrega', 'Detalles de facturación' => 'Tus datos y entrega',
        'Additional information' => 'Notas del pedido', 'Información adicional' => 'Notas del pedido',
        'Your order' => 'Resumen del pedido', 'Tu pedido' => 'Resumen del pedido',
    ];
    $x = isset($m[$o]) ? $m[$o] : (isset($m[$t]) ? $m[$t] : $t);
    return ($x !== $t && soliss_is_en()) ? soliss_en_o_igual($x) : $x;
}, 10, 3);

/* ---------- Medición del origen de las compras (cookies sbjs_): solo con «Terceros y medición» (o «Aceptar todas» sin Complianz) ---------- */
add_filter('wc_order_attribution_allow_tracking', function () {
    return soliss_cmplz() ? soliss_cmplz_terceros() : soliss_ck_value() === 'all';
});

/* ---------- Catálogo y ficha de producto ---------- */

/* Fotos de la tienda sin recortar: las prendas se ven enteras, por delante y por detrás */
add_filter('woocommerce_get_image_size_thumbnail', function ($z) {
    return ['width' => 480, 'height' => '', 'crop' => 0];
});

/* Sin «Limpiar», sin valoraciones, sin código interno y sin la pestaña repetida de tallas */
add_filter('woocommerce_reset_variations_link', '__return_empty_string');
add_filter('woocommerce_product_tabs', function ($t) {
    unset($t['reviews'], $t['additional_information']);
    return $t;
}, 98);
add_filter('woocommerce_product_description_heading', '__return_empty_string');
add_action('init', function () {
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40);
});
add_filter('woocommerce_output_related_products_args', function ($a) {
    return array_merge($a, ['posts_per_page' => 4, 'columns' => 4, 'orderby' => 'none', 'order' => 'asc']);
});
add_filter('woocommerce_product_add_to_cart_text', function ($t, $p) {
    return ($p && $p->is_type('variable')) ? 'Elegir talla' : $t;
}, 10, 2);

/* Tabla de medidas: las filas de data/tallas.json con ese identificador */
function soliss_size_table($id) {
    foreach (soliss_data('tallas') as $t) {
        if ($t['id'] !== $id) {
            continue;
        }
        $h = '<div class="tw"><table class="std"><thead><tr>';
        foreach ($t['cols'] as $c) $h .= '<th>' . esc_html($c) . '</th>';
        $h .= '</tr></thead><tbody>';
        foreach ($t['filas'] as $f) {
            $h .= '<tr>';
            foreach ($f as $i => $v) $h .= '<td>' . ($i === 0 ? '<b>' . esc_html($v) . '</b>' : esc_html(soliss_num($v))) . '</td>';
            $h .= '</tr>';
        }
        return '<p class="guia-t">' . esc_html($t['titulo']) . '</p>' . $h . '</tbody></table></div>';
    }
    return '';
}

/* La guía de tallas de esa prenda, en su propia ficha (debajo del botón de compra) */
add_action('woocommerce_single_product_summary', function () {
    global $product;
    $d = soliss_prod_data($product);
    if (empty($d['guia'])) {
        return;
    }
    $ids = $d['slug'] === 'chandal-oficial' ? ['chandal-chaqueta', 'chandal-pantalon'] : [$d['guia']];
    $h = implode('', array_map('soliss_size_table', $ids));
    if ($h !== '') {
        echo '<details class="cd guia"><summary>Guía de tallas</summary><p class="mu">Mide una prenda tuya extendida y compárala. Pueden variar ± 2 cm.</p>' . $h . '</details>';
    }
}, 35);

/* Contador del carrito en la cabecera, al día sin recargar la página */
add_filter('woocommerce_add_to_cart_fragments', function ($fr) {
    $fr['#cc'] = '<span id="cc" class="cnt">' . (int) WC()->cart->get_cart_contents_count() . '</span>';
    return $fr;
});
