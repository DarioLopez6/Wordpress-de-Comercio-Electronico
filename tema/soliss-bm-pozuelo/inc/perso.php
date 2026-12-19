<?php
/*
 * Camisetas con nombre y número (+2 €, según el catálogo oficial 2026/27).
 * Se ofrece en los productos que en data/productos.json tienen "personalizable": true (se enlazan por el SKU).
 */
if (!defined('ABSPATH')) exit;

define('SOLISS_PERSO_PRECIO', 2);

function soliss_perso_suple() {
    return soliss_is_en() ? '+€' . SOLISS_PERSO_PRECIO : '+' . SOLISS_PERSO_PRECIO . ' €';
}

/* Ficha de data/productos.json de un producto de la tienda */
function soliss_prod_data($product) {
    if (!$product) {
        return [];
    }
    if ($product->is_type('variation')) {
        $product = wc_get_product($product->get_parent_id());
    }
    $sku = $product ? $product->get_sku() : '';
    foreach (soliss_data('productos') as $p) {
        if ($sku !== '' && $p['slug'] === $sku) {
            return $p;
        }
    }
    return [];
}

function soliss_is_perso($product) {
    $d = soliss_prod_data($product);
    return !empty($d['personalizable']);
}

/* Vista previa: color, centro, base y tamaño del nombre, y dónde empieza y cuánto mide el número (sobre 1200 × 1200) */
function soliss_perso_geo() {
    return [
        'camiseta-iberdrola-roja' => ['#fff', 601, 370, 70, 404, 224],
        'camiseta-iberdrola-rosa' => ['#0d0d0d', 600, 372, 72, 404, 224],
        'camiseta-primera-nacional-roja' => ['#fff', 606, 358, 84, 386, 222],
        'camiseta-primera-nacional-blanca' => ['#0d0d0d', 606, 358, 84, 387, 220],
    ];
}

function soliss_perso_svg($product) {
    $d = soliss_prod_data($product);
    $g = soliss_perso_geo();
    if (empty($d['personalizable']) || !isset($g[$d['slug']]) || !file_exists(get_template_directory() . '/assets/img/tienda/' . $d['slug'] . '-base.jpg')) {
        return '';
    }
    list($col, $cx, $by, $fs, $ny, $nh) = $g[$d['slug']];
    return '<svg class="pre-s" viewBox="0 0 1200 1200" role="img" aria-label="' . esc_attr(soliss_tr('Vista previa con tu nombre')) . '" data-no-translation><image href="' . soliss_img('tienda/' . $d['slug'] . '-base.jpg') . '" width="1200" height="1200"/>'
        . '<g transform="translate(' . $cx . ' ' . $by . ') scale(.78 1)"><text id="pre-n" text-anchor="middle" font-size="' . $fs . '" fill="' . $col . '">NOMBRE</text></g>'
        . '<g id="pre-d" data-cx="' . $cx . '" data-y="' . $ny . '" data-h="' . $nh . '" fill="none" stroke="' . $col . '" stroke-width="20"></g></svg><span class="pre-p">Vista previa orientativa</span>';
}

/* Nombre y número enviados desde la ficha del producto: [nombre, número] */
function soliss_perso_posted() {
    $n = isset($_POST['soliss_perso_nombre']) ? sanitize_text_field(wp_unslash($_POST['soliss_perso_nombre'])) : '';
    $n = trim(preg_replace("/[^\p{L}\p{N} .'\-]/u", '', $n));
    $d = isset($_POST['soliss_perso_num']) ? preg_replace('/\D/', '', (string) wp_unslash($_POST['soliss_perso_num'])) : '';
    return [mb_strtoupper(mb_substr($n, 0, 14)), substr($d, 0, 2)];
}

add_action('woocommerce_before_add_to_cart_button', function () {
    global $product;
    if (!soliss_is_perso($product)) {
        return;
    }
    list($n, $d) = soliss_perso_posted();
    $on = !empty($_POST['soliss_perso']);
    echo '<div class="perso"><label class="perso-t"><input type="checkbox" name="soliss_perso" value="1" aria-controls="perso-f"' . checked($on, true, false) . ' onchange="document.getElementById(\'perso-f\').hidden=!this.checked"><span>Con nombre y número <b>' . esc_html(soliss_perso_suple()) . '</b></span></label>'
        . '<div class="perso-f" id="perso-f"' . ($on ? '' : ' hidden') . '><label>Nombre<input type="text" name="soliss_perso_nombre" maxlength="14" autocomplete="off" placeholder="MARTA" value="' . esc_attr($n) . '"></label>'
        . '<label>Número<input type="text" name="soliss_perso_num" inputmode="numeric" maxlength="2" autocomplete="off" placeholder="00" value="' . esc_attr($d) . '"></label>'
        . '<p class="mu">Se estampa tal como lo escribas. Las prendas personalizadas no admiten devolución, salvo defecto.</p></div></div>';
});

add_filter('woocommerce_add_to_cart_validation', function ($ok, $pid) {
    if (empty($_POST['soliss_perso']) || !soliss_is_perso(wc_get_product($pid))) {
        return $ok;
    }
    list($n, $d) = soliss_perso_posted();
    if ($n === '' || $d === '') {
        wc_add_notice('Escribe el nombre y el número de la camiseta, o desmarca «Con nombre y número».', 'error');
        return false;
    }
    return $ok;
}, 10, 2);

add_filter('woocommerce_add_cart_item_data', function ($data, $pid) {
    if (!empty($_POST['soliss_perso']) && soliss_is_perso(wc_get_product($pid))) {
        list($n, $d) = soliss_perso_posted();
        if ($n !== '' && $d !== '') {
            $data['soliss_perso'] = ['n' => $n, 'd' => $d];
        }
    }
    return $data;
}, 10, 2);

/* Suplemento: siempre sobre el precio original, para que no se sume dos veces */
add_action('woocommerce_before_calculate_totals', function ($cart) {
    foreach ($cart->get_cart() as $item) {
        if (empty($item['soliss_perso'])) {
            continue;
        }
        $base = wc_get_product($item['data']->get_id());
        if ($base) {
            $item['data']->set_price((float) $base->get_price() + SOLISS_PERSO_PRECIO);
        }
    }
});

add_filter('woocommerce_get_item_data', function ($out, $item) {
    if (!empty($item['soliss_perso'])) {
        $out[] = ['key' => 'Nombre y número', 'value' => $item['soliss_perso']['n'] . ' · ' . $item['soliss_perso']['d'] . ' (' . soliss_perso_suple() . ')'];
    }
    return $out;
}, 10, 2);

add_action('woocommerce_checkout_create_order_line_item', function ($item, $key, $values) {
    if (!empty($values['soliss_perso'])) {
        $item->add_meta_data('Nombre y número', $values['soliss_perso']['n'] . ' · ' . $values['soliss_perso']['d'], true);
    }
}, 10, 3);
