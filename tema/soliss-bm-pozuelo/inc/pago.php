<?php
/*
 * Pago adaptado a lo que compra cada persona:
 *  - Solo productos digitales: nombre y correo, sin dirección.
 *  - Ropa: se elige «Lo recojo en el club» (sin dirección) o «Envío agrupado» (con dirección, fuera de Ciudad Real).
 */
if (!defined('ABSPATH')) exit;

function soliss_needs_ship() {
    return function_exists('WC') && WC()->cart && WC()->cart->needs_shipping();
}

/* Elección de entrega: la enviada en el formulario o, al entrar, la que corresponde a la provincia */
function soliss_entrega() {
    $v = '';
    if (isset($_POST['soliss_entrega'])) {
        $v = sanitize_key(wp_unslash($_POST['soliss_entrega']));
    } elseif (isset($_POST['post_data'])) {
        $d = [];
        parse_str(wp_unslash($_POST['post_data']), $d);
        $v = isset($d['soliss_entrega']) && is_string($d['soliss_entrega']) ? sanitize_key($d['soliss_entrega']) : '';
    }
    if ($v === 'envio' || $v === 'recogida') {
        return $v;
    }
    $st = (function_exists('WC') && WC()->customer) ? WC()->customer->get_shipping_state() : '';
    return ($st && $st !== 'CR') ? 'envio' : 'recogida';
}

function soliss_dir_keys() {
    return ['address_1', 'postcode', 'city', 'state'];
}

add_filter('woocommerce_checkout_fields', function ($f) {
    if (!isset($f['billing'])) {
        return $f;
    }
    $ship = soliss_needs_ship();
    $envio = $ship && soliss_entrega() === 'envio';
    foreach (soliss_dir_keys() as $k) {
        if (!isset($f['billing']['billing_' . $k])) {
            continue;
        }
        if (!$ship) {
            unset($f['billing']['billing_' . $k]);
            continue;
        }
        $f['billing']['billing_' . $k]['required'] = $envio;
        $f['billing']['billing_' . $k]['class'][] = 'soliss-dir';
    }
    $orden = ['billing_email' => 24, 'billing_phone' => 27];
    foreach ($orden as $k => $p) {
        if (isset($f['billing'][$k])) {
            $f['billing'][$k]['priority'] = $p;
        }
    }
    if (isset($f['billing']['billing_email'])) {
        $f['billing']['billing_email']['label'] = soliss_tr('Correo electrónico');
    }
    if (isset($f['billing']['billing_phone'])) {
        $f['billing']['billing_phone']['label'] = soliss_tr('Teléfono');
        $f['billing']['billing_phone']['required'] = $ship;
    }
    if (isset($f['order']['order_comments'])) {
        $f['order']['order_comments']['label'] = soliss_tr('Notas del pedido');
        $f['order']['order_comments']['placeholder'] = soliss_tr('Cualquier detalle que debamos saber.');
    }
    return $f;
}, 20);

/* El navegador recalcula etiquetas, orden y obligatoriedad con estos datos (la dirección se oculta entera si se recoge) */
add_filter('woocommerce_default_address_fields', function ($f) {
    if (isset($f['postcode'])) {
        $f['postcode']['label'] = soliss_tr('Código postal');
    }
    if (isset($f['phone'])) {
        $f['phone']['label'] = soliss_tr('Teléfono');
        $f['phone']['required'] = soliss_needs_ship();
        $f['phone']['priority'] = 27;
    }
    return $f;
}, 20);
add_filter('woocommerce_get_country_locale', function ($l) {
    if (isset($l['ES'])) {
        $l['ES']['postcode']['label'] = soliss_tr('Código postal');
    }
    return $l;
}, 20);

add_action('woocommerce_before_checkout_billing_form', function () {
    if (!soliss_needs_ship()) {
        echo '<p class="ent-n">Tu pedido es digital: lo descargas al terminar la compra. Solo necesitamos tu nombre y tu correo.</p>';
        return;
    }
    $e = soliss_entrega();
    $op = [
        'recogida' => ['Lo recojo en el club', 'Pabellón Las Espartanas, Pozuelo de Calatrava. Te avisamos cuando esté listo.'],
        'envio' => ['Envío agrupado', 'A tu provincia, cuando se completa el grupo. No se envía dentro de Ciudad Real.'],
    ];
    echo '<fieldset class="ent"><legend>¿Cómo lo quieres recibir?</legend>';
    foreach ($op as $k => $o) {
        echo '<label class="ent-o"><input type="radio" name="soliss_entrega" value="' . esc_attr($k) . '"' . checked($e, $k, false) . '><span><b>' . esc_html($o[0]) . '</b><small>' . esc_html($o[1]) . '</small></span></label>';
    }
    echo '</fieldset><p class="ent-cr" hidden>En la provincia de Ciudad Real no se envía: elige «Lo recojo en el club».</p>';
});

/* Recogida: cuenta como Ciudad Real (zona de recogida) y no se guarda ninguna dirección */
add_filter('woocommerce_checkout_posted_data', function ($d) {
    if (!soliss_needs_ship() || soliss_entrega() !== 'recogida') {
        return $d;
    }
    foreach (['billing_', 'shipping_'] as $p) {
        $d[$p . 'country'] = 'ES';
        $d[$p . 'state'] = 'CR';
        foreach (['address_1', 'address_2', 'postcode', 'city'] as $k) {
            $d[$p . $k] = '';
        }
    }
    return $d;
});

add_action('woocommerce_after_checkout_validation', function ($d, $err) {
    if (soliss_needs_ship() && soliss_entrega() === 'envio' && isset($d['billing_state']) && $d['billing_state'] === 'CR') {
        $err->add('soliss_cr', 'En la provincia de Ciudad Real no se envía: elige «Lo recojo en el club».');
    }
}, 10, 2);

/* El botón dice, con las palabras de la ley (art. 98.2 TRLGDCU), que el pedido obliga a pagar */
add_filter('woocommerce_order_button_text', function () {
    return soliss_tr('Pedido con obligación de pago');
});

/* Aviso claro cuando falta un dato */
add_filter('woocommerce_checkout_required_field_notice', function ($t, $label) {
    $label = preg_replace('/#!trpst#.*?#!trpen#/s', '', wp_strip_all_tags($label));
    return soliss_tr('Falta rellenar:') . ' <b data-no-translation>' . esc_html(trim(preg_replace('/^(?:Facturación|Billing|Shipping)\s+/u', '', $label))) . '</b>.';
}, 10, 2);
