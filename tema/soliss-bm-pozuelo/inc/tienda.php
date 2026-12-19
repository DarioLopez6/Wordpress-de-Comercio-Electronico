<?php
/*
 * Presentación de la tienda: portada por secciones, tarjeta de producto con tallas y precio de socio,
 * galería de la ficha y aviso amable mientras no haya forma de pago.
 * Los datos (precio de socio, tallas, grupo) salen de data/productos.json y se enlazan por el SKU.
 */
if (!defined('ABSPATH')) exit;

function soliss_shop_sections() {
    return [
        'equipacion' => ['Equipaciones', 'Las camisetas con las que compiten las Espartanas y el Limobel. Con tu nombre y tu número, si quieres.'],
        'ropa' => ['Entrenamiento y paseo', 'Chándal, sudadera, polos y camisetas de entrenamiento de la temporada 2026/27.'],
        'digital' => ['Digital', 'Fondos de pantalla y cromos de la plantilla: se descargan al momento.'],
        'apoyo' => ['Apoya a la cantera', 'Elige tu nivel, llévate un recuerdo digital y ayuda a que la cantera siga creciendo.'],
        'otros' => ['Más productos', ''],
    ];
}

/* Sección de un producto: la de productos.json y, si no está ahí, la de su categoría */
function soliss_shop_group($product) {
    $d = soliss_prod_data($product);
    if (!empty($d['grupo'])) {
        return $d['grupo'];
    }
    foreach (['apoyo', 'digital'] as $c) {
        if (has_term($c, 'product_cat', $product->get_id())) {
            return $c;
        }
    }
    return 'otros';
}

/* Productos visibles, agrupados y en el orden de productos.json */
function soliss_shop_groups() {
    $out = array_fill_keys(array_keys(soliss_shop_sections()), []);
    $ord = array_flip(array_column(soliss_data('productos'), 'slug'));
    foreach (wc_get_products(['status' => 'publish', 'limit' => -1, 'orderby' => 'date', 'order' => 'ASC', 'visibility' => 'catalog']) as $p) {
        $out[soliss_shop_group($p)][] = $p;
    }
    foreach ($out as &$l) {
        usort($l, function ($a, $b) use ($ord) {
            $x = isset($ord[$a->get_sku()]) ? $ord[$a->get_sku()] : 999;
            $y = isset($ord[$b->get_sku()]) ? $ord[$b->get_sku()] : 999;
            return $x === $y ? ((float) $a->get_price() <=> (float) $b->get_price()) : $x <=> $y;
        });
    }
    unset($l);
    return array_filter($out);
}

/* Precio del apoyo más bajo (data/apoyo.json) */
function soliss_apoyo_desde() {
    $p = array_map('floatval', array_column(soliss_data('apoyo'), 'precio'));
    return $p ? min($p) : 5;
}

/* Segunda foto de la tarjeta (la primera de la galería) */
function soliss_shop_img2($product) {
    $g = $product->get_gallery_image_ids();
    return $g ? (int) $g[0] : 0;
}

function soliss_shop_price_socio($product) {
    $d = soliss_prod_data($product);
    return !empty($d['socio']) ? (float) $d['socio'] : 0;
}

/* Tarjeta de producto (la usa woocommerce/content-product.php) */
function soliss_shop_card($product) {
    $d = soliss_prod_data($product);
    $url = get_permalink($product->get_id());
    $name = $product->get_name();
    $g = soliss_shop_group($product);
    $tag = !empty($d['personalizable']) ? 'Con tu nombre' : ($product->is_downloadable() && $g === 'digital' ? 'Descarga' : '');
    $h = '<div class="pcd' . ($g === 'apoyo' ? ' ap' : '') . '"><a class="pcd-i" href="' . esc_url($url) . '">';
    $h .= $product->get_image('woocommerce_single', ['class' => 'f1', 'loading' => 'lazy', 'alt' => $name]);
    $i2 = soliss_shop_img2($product);
    if ($i2) {
        $h .= wp_get_attachment_image($i2, 'woocommerce_single', false, ['class' => 'f2', 'loading' => 'lazy', 'alt' => '']);
    }
    $h .= ($tag ? '<span class="pcd-tag">' . esc_html($tag) . '</span>' : '') . '</a><div class="pcd-b"><h3 class="woocommerce-loop-product__title"><a href="' . esc_url($url) . '">' . esc_html($name) . '</a></h3>';
    $h .= '<div class="pcd-p"><b data-no-translation>' . esc_html(soliss_euros((float) $product->get_price())) . '</b>';
    $s = soliss_shop_price_socio($product);
    $h .= $s ? '<span class="pcd-s">Para socios <b data-no-translation>' . esc_html(soliss_euros($s)) . '</b></span>' : '';
    $h .= '</div>';
    if (!empty($d['tallas'])) {
        $h .= '<div class="pcd-t" data-no-translation aria-label="' . esc_attr(soliss_tr('Tallas disponibles')) . '">';
        foreach ($d['tallas'] as $t) $h .= '<i>' . esc_html($t) . '</i>';
        $h .= '</div>';
    } elseif ($product->get_short_description()) {
        $h .= '<p class="mu pcd-d">' . esc_html(wp_strip_all_tags($product->get_short_description())) . '</p>';
    }
    $bt = $product->is_type('variable') ? 'Elegir talla' : ($g === 'apoyo' ? 'Apoyar' : 'Ver producto');
    return $h . '<a class="btn ' . ($g === 'apoyo' ? 'p' : 's') . ' sm" href="' . esc_url($url) . '" aria-label="' . esc_attr(soliss_tr($bt) . ': ' . (soliss_is_en() ? soliss_tr_texto($name) : $name)) . '">' . esc_html($bt) . '</a></div></div>';
}

/* Portada de la tienda */
function soliss_shop_front() {
    $gr = soliss_shop_groups();
    $sec = soliss_shop_sections();
    $h = '<div class="row catf">';
    foreach ($gr as $k => $l) $h .= '<a class="btn s sm" href="#' . esc_attr($k) . '">' . esc_html($sec[$k][0]) . '</a>';
    $h .= '<a class="btn s sm" href="#tallas">Guía de tallas</a></div>';
    $n = 0;
    foreach ($gr as $k => $l) {
        $h .= '<div class="shs" id="' . esc_attr($k) . '"><div class="shs-h"><h2>' . esc_html($sec[$k][0]) . '</h2>' . ($sec[$k][1] ? '<p class="lead">' . esc_html($sec[$k][1]) . '</p>' : '') . '</div><ul class="products pgr' . (count($l) % 4 && count($l) % 3 === 0 ? ' n3' : '') . '">';
        foreach ($l as $p) $h .= '<li class="product">' . soliss_shop_card($p) . '</li>';
        $h .= '</ul></div>';
        if ($n++ === 0) {
            $h .= soliss_shop_promo();
        }
    }
    return $h;
}

/* Franja «precio de socio»: en el catálogo oficial todas las prendas cuestan 5 € menos a los socios */
function soliss_shop_promo() {
    $dif = [];
    foreach (soliss_data('productos') as $p) $dif[] = $p['no_socio'] - $p['socio'];
    $min = $dif ? min($dif) : 0;
    if ($min <= 0) {
        return '';
    }
    return '<div class="shp"><div class="shp-i" style="background-image:url(\'' . soliss_img('tienda/iberdrola-rosa-equipo.jpg') . '\')"></div><div class="shp-t"><span class="bd o">Precio de socio</span><h3>Hazte socio y ahorra <span class="nowr" data-no-translation>' . esc_html(soliss_euros($min)) . '</span> en cada prenda</h3><p>Todas las prendas del catálogo oficial tienen un precio más bajo para los socios del club.</p><a class="btn g1" href="' . esc_url(soliss_route('socios')) . '">Quiero ser socio</a></div></div>';
}

/* ---------- Ficha de producto ---------- */

/* Precio de socio, justo debajo del precio */
add_action('woocommerce_single_product_summary', function () {
    global $product;
    $s = soliss_shop_price_socio($product);
    if ($s) {
        echo '<p class="pso"><span class="si">' . soliss_icon('card', 17) . '</span><span>Socios del club: <b data-no-translation>' . esc_html(soliss_euros($s)) . '</b></span> <a class="lk" href="' . esc_url(soliss_route('socios')) . '">Hazte socio</a></p>';
    }
}, 11);

/* Ventajas de la compra: en la ropa, debajo de la foto (equilibran las dos columnas); en lo digital, debajo del botón */
function soliss_shop_ventajas($product) {
    $g = soliss_shop_group($product);
    if ($product->is_downloadable()) {
        $v = $g === 'apoyo'
            ? [['heart', 'Ayudas a los equipos de base y a la escuela del club'], ['down', 'Tu recuerdo digital se descarga al momento'], ['shield', 'Sin envíos: solo necesitas un correo']]
            : [['down', 'Descarga inmediata al terminar la compra'], ['shield', 'Sin envíos: solo necesitas un correo'], ['heart', 'Con tu compra apoyas a la cantera']];
    } else {
        $v = [['shirt', 'Producto oficial de la temporada 2026/27'], ['pin', 'Recogida en el Pabellón Las Espartanas'], ['truck', 'Envío agrupado al resto de provincias']];
    }
    $h = '';
    foreach ($v as $x) $h .= '<li><span>' . soliss_icon($x[0], 18) . '</span>' . esc_html($x[1]) . '</li>';
    return '<ul class="pve">' . $h . '</ul>';
}
add_action('woocommerce_single_product_summary', function () {
    global $product;
    if ($product->is_downloadable()) {
        echo soliss_shop_ventajas($product);
    }
}, 33);
add_action('woocommerce_after_single_product_summary', function () {
    global $product;
    if (!$product->is_downloadable()) {
        echo '<div class="pext">' . soliss_shop_ventajas($product) . '</div>';
    }
}, 4);

/* «Me gusta» y compartir */
add_action('woocommerce_single_product_summary', function () {
    global $product;
    echo soliss_share_html($product->get_id(), '');
}, 37);

/* Volver a la tienda desde la ficha */
add_action('woocommerce_after_single_product_summary', function () {
    echo '<div class="row vta"><a class="btn s sm" href="' . esc_url(soliss_route('tienda')) . '">← Volver a la tienda</a></div>';
}, 12);

/* ---------- Mientras no haya forma de pago ---------- */
function soliss_sin_pago() {
    return function_exists('WC') && WC()->payment_gateways() && !WC()->payment_gateways()->get_available_payment_gateways();
}

add_filter('woocommerce_no_available_payment_methods_message', function () {
    return soliss_tr('La compra online se abrirá muy pronto. Mientras tanto puedes ver todo el catálogo y preparar tu pedido: todavía no se cobra nada.');
});

add_filter('woocommerce_order_button_html', function ($h) {
    return soliss_sin_pago() ? '<button type="button" class="button alt" id="place_order" disabled>' . esc_html(soliss_tr('Pago disponible muy pronto')) . '</button>' : $h;
});

/* Relacionados: primero los de su misma sección y, en la ropa, el resto de la ropa */
add_filter('woocommerce_related_products', function ($ids, $pid) {
    $p = wc_get_product($pid);
    if (!$p) {
        return $ids;
    }
    $g = soliss_shop_group($p);
    $es_ropa = in_array($g, ['equipacion', 'ropa'], true);
    $mismo = [];
    $resto = [];
    foreach (soliss_shop_groups() as $k => $l) {
        foreach ($l as $x) {
            if ($x->get_id() === (int) $pid) {
                continue;
            }
            if ($k === $g) {
                $mismo[] = $x->get_id();
            } elseif (in_array($k, ['equipacion', 'ropa'], true) === $es_ropa) {
                $resto[] = $x->get_id();
            }
        }
    }
    return array_merge($mismo, $resto);
}, 10, 2);
add_filter('woocommerce_product_related_posts_shuffle', '__return_false');
