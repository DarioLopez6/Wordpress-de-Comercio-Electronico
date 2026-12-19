<?php
/*
 * La web en inglés (con TranslatePress).
 *  - data/en.json: todas las frases, «español»: «inglés». Cuando cambia ese archivo se cargan en TranslatePress como
 *    «traducción automática», para poder revisarlas en su editor. Lo que se corrija allí manda y nunca se pisa.
 *  - Lo que cambia solo (jornadas, resultados, prendas que faltan…) se compone aquí y no se guarda en la base de datos.
 *  - soliss_tr(): para lo que TranslatePress no toca (título y descripción de la página, textos de JavaScript y .ics).
 */
if (!defined('ABSPATH')) exit;

define('SOLISS_EN', 'en_GB');

function soliss_is_en() {
    global $TRP_LANGUAGE;
    return is_string($TRP_LANGUAGE) && strpos($TRP_LANGUAGE, 'en') === 0;
}

/* Textos que pinta app.js */
function soliss_js_texts() {
    return ['Estamos preparando este enlace. Escríbenos a %s y te ayudamos.', 'más', 'No hay eventos este mes.', 'Evento', 'Todo el día', 'Guardar en mi calendario', 'Entradas',
        'Jornada', 'Hora por confirmar', 'En casa', 'Fuera', 'Talla', 'Elige primero tu talla.', 'Calculando…', 'Contenido externo', 'Cerrar', 'Anterior', 'Siguiente', 'Enlace copiado.', 'Texto copiado.'];
}

/* Inglés de una frase: la del archivo o, si es de las que cambian solas, compuesta. null si no se sabe. */
function soliss_en($s) {
    static $map = null, $ya = [];
    if ($map === null) {
        $d = soliss_data('en');
        $map = (isset($d['frases']) ? (array) $d['frases'] : []) + (isset($d['otras']) ? (array) $d['otras'] : []);
        $ya = array_flip(array_map('strval', $map));
    }
    $s = trim((string) $s);
    if (isset($map[$s])) {
        return $map[$s];
    }
    $d = html_entity_decode($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    if ($d !== $s && isset($map[$d])) {
        return $map[$d];
    }
    if (isset($ya[$s])) {
        return $s; // ya está en inglés
    }
    return soliss_en_compuesta($s);
}

function soliss_en_o_igual($s) {
    $t = soliss_en($s);
    return $t === null ? $s : $t;
}

/* Frases que cambian solas. Se trabaja sobre el texto tal como sale en la página (con sus entidades HTML). */
function soliss_en_compuesta($s) {
    static $meses = '(?:January|February|March|April|May|June|July|August|September|October|November|December)';
    static $paises = ['España' => 'Spain', 'Italia' => 'Italy', 'Francia' => 'France', 'Brasil' => 'Brazil', 'Alemania' => 'Germany', 'Hungría' => 'Hungary', 'Polonia' => 'Poland',
        'Rumanía' => 'Romania', 'Croacia' => 'Croatia', 'Eslovenia' => 'Slovenia', 'Dinamarca' => 'Denmark', 'Noruega' => 'Norway', 'Suecia' => 'Sweden', 'Países Bajos' => 'Netherlands',
        'Túnez' => 'Tunisia', 'Marruecos' => 'Morocco', 'Ucrania' => 'Ukraine', 'Rusia' => 'Russia', 'República Checa' => 'Czech Republic'];

    // Ya están en inglés o son números: se dejan igual (así no se guardan como frases pendientes)
    if (preg_match('~^(?:\d{1,2} – \d{1,2}|(?:Sun|Mon|Tue|Wed|Thu|Fri|Sat)(?: \d{1,2} ' . $meses . ')?|(?:\d{1,2} )?(?:JAN|FEB|MAR|APR|MAY|JUN|JUL|AUG|SEP|OCT|NOV|DEC)|\d{1,2} ' . $meses . ' \d{4})$~u', $s)) {
        return $s;
    }
    // Miga de pan: «/ Calendario / Resultados»
    if (strpos($s, '/ ') === 0) {
        return '/ ' . implode(' / ', array_map('soliss_en_o_igual', explode(' / ', substr($s, 2))));
    }
    // Partidos
    if (preg_match('~^Jornada (\d+)$~u', $s, $m)) return 'Round ' . $m[1];
    if (preg_match('~^Jornada (\d+): (.+ \d+ – \d+ .+)$~u', $s, $m)) return 'Round ' . $m[1] . ': ' . $m[2];
    if (preg_match('~^(.*) · Jornada (\d+) · (Local|Visitante)$~u', $s, $m)) return $m[1] . ' · Round ' . $m[2] . ' · ' . ($m[3] === 'Local' ? 'Home' : 'Away');
    if (preg_match('~^(\d{1,2}:\d{2}) H$~u', $s, $m)) return $m[1];
    // Plantillas
    if (preg_match('~^(\d+) (?:componentes|jugadores|jugadoras)$~u', $s, $m)) return $m[1] . ' players';
    if (preg_match('~^(\d),(\d{2}) m$~u', $s, $m)) return $m[1] . '.' . $m[2] . ' m';
    if (preg_match('~^(.+) · dorsal (\d+)$~u', $s, $m)) return $m[1] . ' · No. ' . $m[2];
    if (preg_match('~^(.+), dorsal (\d+)$~u', $s, $m)) return $m[1] . ', number ' . $m[2];
    if (preg_match('~^Procede de (.+)$~u', $s, $m)) return 'Joined from ' . str_replace('(Italia)', '(Italy)', $m[1]);
    if (preg_match('~^Entrenadora?: (.+)$~u', $s, $m)) return 'Head coach: ' . $m[1];
    if (preg_match('~^(.+ · )(' . implode('|', array_map('preg_quote', array_keys($paises))) . ')$~u', $s, $m)) return $m[1] . $paises[$m[2]];
    // Fotos, buscador, redes, patrocinadores y pie
    if (preg_match('~^Foto del equipo: (.+)$~u', $s, $m)) return 'Team photo: ' . soliss_en_o_igual($m[1]);
    if (preg_match('~^Foto: (.+)$~u', $s, $m)) return 'Photo: ' . soliss_en_o_igual($m[1]);
    if (preg_match('~^Trofeo: (.+)$~u', $s, $m)) return 'Trophy: ' . soliss_en_o_igual($m[1]);
    if (preg_match('~^Resultados para «(.*)»$~us', $s, $m)) return 'Results for “' . $m[1] . '”';
    if (preg_match('~^Ver en (Instagram|YouTube|X|Facebook|WhatsApp)$~u', $s, $m)) return 'View on ' . $m[1];
    if (preg_match('~^Empresas colaboradoras \((\d+)\)$~u', $s, $m)) return 'Partner companies (' . $m[1] . ')';
    if (preg_match('~^(.+): contenido de la web oficial de la RFEBM, que puede usar cookies de terceros\.$~u', $s, $m)) return soliss_en_o_igual($m[1]) . ': content from the official RFEBM website, which may use third-party cookies.';
    if (preg_match('~^© (\d{4}) Club Balonmano Pozuelo de Calatrava · Fotografías: (.+)$~u', $s, $m)) return '© ' . $m[1] . ' Club Balonmano Pozuelo de Calatrava · Photographs: ' . $m[2];
    // Envío agrupado
    if (preg_match('~^(\d+) de (\d+) prendas\. Quedan$~u', $s, $m)) return $m[1] . ' of ' . $m[2] . ' items. Still needed:';
    if (preg_match('~^(\d+) de (\d+) prendas\. El envío a$~u', $s, $m)) return $m[1] . ' of ' . $m[2] . ' items. The shipment to';
    if (preg_match('~^Para reducir costes, el club envía los pedidos de cada provincia en un único envío cuando se reúnen (\d+) prendas\.~u', $s, $m)) {
        return 'To reduce costs, the club sends each province’s orders in a single shipment once ' . $m[1] . ' items are reached. Your order is confirmed from the moment you place it and is sent as soon as your province’s group is complete. If you would rather not wait, you can collect it at the Pabellón Las Espartanas in Pozuelo de Calatrava (Ciudad Real).';
    }
    return null;
}

/* Varias frases a la vez: primero lo corregido en TranslatePress, después data/en.json. Devuelve [español => inglés]. */
function soliss_tr_all($list) {
    static $hecho = [];
    $list = array_map('strval', (array) $list);
    if (!soliss_is_en()) {
        return array_combine($list, $list);
    }
    $faltan = [];
    foreach ($list as $s) {
        if ($s !== '' && !isset($hecho[$s])) $faltan[$s] = $s;
    }
    if ($faltan) {
        $dic = [];
        try {
            $q = class_exists('TRP_Translate_Press') ? TRP_Translate_Press::get_trp_instance()->get_component('query') : null;
            $dic = $q ? $q->get_existing_translations(array_values($faltan), SOLISS_EN) : [];
        } catch (Throwable $e) {
            $dic = [];
        }
        foreach ($faltan as $s) {
            $s = (string) $s;
            $hecho[$s] = (is_array($dic) && isset($dic[$s]) && (string) $dic[$s]->translated !== '') ? html_entity_decode($dic[$s]->translated, ENT_QUOTES | ENT_HTML5, 'UTF-8') : soliss_en_o_igual($s);
        }
    }
    $out = [];
    foreach ($list as $s) $out[$s] = isset($hecho[$s]) ? $hecho[$s] : $s;
    return $out;
}

function soliss_tr($s) {
    $s = (string) $s;
    if ($s === '' || !soliss_is_en()) {
        return $s;
    }
    $r = soliss_tr_all([$s]);
    return $r[$s];
}

/* Texto largo con varios párrafos: se traduce párrafo a párrafo */
function soliss_tr_texto($html) {
    $out = [];
    foreach (preg_split('~</p>|</h\d>|</li>|\R{2,}~u', (string) $html) as $p) {
        $p = trim(preg_replace('/\s+/u', ' ', wp_strip_all_tags($p)));
        if ($p !== '') $out[] = soliss_tr($p);
    }
    return implode(' ', $out);
}

/* TranslatePress pregunta por las frases de la página: las que no tenga en su base de datos salen de aquí */
add_filter('trp_get_existing_translations', function ($dic, $sql, $frases, $lang) {
    if ($lang !== SOLISS_EN || !is_array($dic) || !is_array($frases) || isset($_REQUEST['trp-edit-translation'])) {
        return $dic;
    }
    foreach ($frases as $s) {
        if (!is_string($s) || (isset($dic[$s]) && (string) $dic[$s]->translated !== '')) {
            continue;
        }
        $en = soliss_en($s);
        if ($en !== null && $en !== '') {
            $dic[$s] = (object) ['original' => $s, 'translated' => $en, 'status' => 1];
        }
    }
    return $dic;
}, 10, 4);

/* También el texto alternativo de las fotos */
add_filter('trp_node_accessors', function ($a) {
    $a['image_alt'] = ['selector' => 'img[alt]', 'accessor' => 'alt', 'attribute' => true];
    return $a;
});

/* Lo que pinta app.js ya sale en su idioma: no hay que volver a buscarlo.
   El aviso de Complianz también llega traducido del servidor; si se vuelve a buscar, TranslatePress lo deja en blanco hasta que contesta */
add_filter('trp_skip_selectors_from_dynamic_translation', function ($s) {
    return array_merge((array) $s, ['#cal-t', '#cal-leg', '#cal-g', '#cal-d', '#cal-ag', '#ts', '#provres', '#cc', '.pills', '.sizemsg', '.zm', '.pre-s', '.lkb-n', '#cmplz-cookiebanner-container', '#cmplz-manage-consent', '.cmplz-manage-consent-container']);
});

/* Textos del aviso de Complianz en inglés también donde TranslatePress no llega: los ajustes de consentimiento
   que la política de cookies pide aparte a su API (en /en/wp-json/…) salen de aquí */
function soliss_cmplz_en($v) {
    if (is_string($v)) {
        return soliss_en_o_igual($v);
    }
    if (is_array($v) && isset($v['text']) && is_string($v['text'])) {
        $v['text'] = soliss_en_o_igual($v['text']);
    }
    return $v;
}
add_filter('cmplz_cookiebanner_settings_html', function ($out) {
    if (!soliss_is_en() || !is_array($out)) {
        return $out;
    }
    foreach (['header', 'accept_optin', 'accept_optout', 'manage_consent', 'manage_options', 'save_settings', 'dismiss', 'message_optout', 'message_optin', 'category_functional', 'category_preferences', 'category_statistics', 'functional_text', 'statistics_text', 'statistics_text_anonymous', 'preferences_text', 'marketing_text', 'category_marketing'] as $k) {
        if (isset($out[$k])) {
            $out[$k] = soliss_cmplz_en($out[$k]);
        }
    }
    return $out;
});

/* La política generada cita los botones del aviso («Guardar mi elección»…) con su texto en español: en inglés, con el suyo */
add_filter('cmplz_document_html', function ($html) {
    if (!soliss_is_en() || !is_string($html) || !function_exists('cmplz_get_cookiebanner') || !function_exists('cmplz_get_default_banner_id')) {
        return $html;
    }
    $b = cmplz_get_cookiebanner(cmplz_get_default_banner_id());
    foreach (['accept_x', 'save_preferences_x', 'dismiss_x', 'view_preferences_x'] as $k) {
        $es = isset($b->$k) ? $b->$k : '';
        if (is_array($es)) {
            $es = isset($es['text']) ? $es['text'] : '';
        }
        $es = is_string($es) ? $es : '';
        $en = $es !== '' ? soliss_en_o_igual($es) : '';
        if ($es !== '' && $en !== $es) {
            $html = str_replace($es, $en, $html);
        }
    }
    return $html;
});

/* Los enlaces del aviso de Complianz (Política de cookies, de privacidad, Aviso legal) los rellena su script: se le mandan ya en inglés */
add_filter('cmplz_cookiebanner_settings_front_end', function ($out) {
    if (!soliss_is_en() || !is_array($out) || empty($out['page_links']) || !is_array($out['page_links'])) {
        return $out;
    }
    foreach ($out['page_links'] as $region => $docs) {
        foreach ((array) $docs as $tipo => $doc) {
            if (is_array($doc) && isset($doc['title']) && $doc['title'] !== '') {
                $out['page_links'][$region][$tipo]['title'] = soliss_en_o_igual($doc['title']);
            }
        }
    }
    return $out;
});

/* Datos de quien compra (nombre, correo, dirección, nombre de la camiseta): nunca se guardan como frases por traducir */
add_filter('trp_no_translate_selectors', function ($s) {
    return array_merge((array) $s, ['.woocommerce-customer-details address', '.woocommerce-order-overview__email strong', '.woocommerce-MyAccount-content address', '.variation dd', '.wc-item-meta li']);
});

/* Las fotos del tema llevan «?v=fecha» (ver soliss_photo_url). TranslatePress busca el archivo con esa consulta pegada,
   no lo encuentra y trata el enlace como una página: en inglés le pone «/en/» delante (…/en/wp-content/…/foto.jpg/?v=…)
   y la foto ampliada da 404. Aquí se busca el archivo sin la consulta. Los .php se quedan como estaban. */
add_filter('trp_url_is_file', function ($es, $url, $home = '') {
    if ($es || !is_string($url) || strpos($url, '?') === false) {
        return $es;
    }
    $ruta = preg_replace('#^https?:#i', '', strtok($url, '?'));
    $base = preg_replace('#^https?:#i', '', untrailingslashit((string) $home));
    if ($base === '' || strpos($ruta, $base . '/') !== 0 || preg_match('/\.php$/i', $ruta)) {
        return $es;
    }
    return @is_file(trailingslashit(ABSPATH) . rawurldecode(ltrim(substr($ruta, strlen($base)), '/')));
}, 10, 3);

/* Título de la pestaña. Puede llevar varias partes separadas por «›»; lo traducido se escapa y lo demás no se toca */
add_filter('document_title_parts', function ($p) {
    if (!soliss_is_en()) {
        return $p;
    }
    foreach (['title', 'tagline'] as $k) {
        if (empty($p[$k])) continue;
        $trozos = preg_split('~(\s*(?:›|&#8250;|&rsaquo;)\s*)~u', $p[$k], -1, PREG_SPLIT_DELIM_CAPTURE);
        foreach ($trozos as $i => $x) {
            if ($i % 2 || trim($x) === '') continue;
            $t = soliss_tr(trim($x));
            if ($t !== trim($x)) $trozos[$i] = esc_html($t);
        }
        $p[$k] = implode('', $trozos);
    }
    return $p;
}, 9999);
/* Fechas y precios con el formato inglés */
add_filter('option_date_format', function ($f) {
    return soliss_is_en() && !is_admin() ? 'j F Y' : $f;
});
add_filter('woocommerce_price_format', function ($f) {
    return soliss_is_en() ? '%1$s%2$s' : $f;
});
add_filter('wc_get_price_decimal_separator', function ($x) {
    return soliss_is_en() ? '.' : $x;
});
add_filter('wc_get_price_thousand_separator', function ($x) {
    return soliss_is_en() ? ',' : $x;
});

/* Etiquetas para lectores de pantalla que llevan dentro el nombre del producto («Camiseta Iberdrola (roja) - M») */
function soliss_tr_producto($n) {
    $p = explode(' - ', wp_strip_all_tags((string) $n), 2);
    return soliss_tr($p[0]) . (isset($p[1]) ? ' - ' . $p[1] : '');
}
add_filter('woocommerce_product_add_to_cart_description', function ($t, $p) {
    return ($p && soliss_is_en()) ? str_replace($p->get_name(), soliss_tr($p->get_name()), $t) : $t;
}, 10, 2);
add_filter('woocommerce_quantity_input_args', function ($a) {
    if (soliss_is_en() && !empty($a['product_name'])) $a['product_name'] = soliss_tr_producto($a['product_name']);
    return $a;
});
add_filter('woocommerce_cart_item_remove_link', function ($h, $key) {
    $i = soliss_is_en() && WC()->cart ? WC()->cart->get_cart_item($key) : null;
    if (!$i || empty($i['data'])) {
        return $h;
    }
    $n = wp_strip_all_tags($i['data']->get_name());
    return str_replace(esc_attr($n), esc_attr(soliss_tr_producto($n)), $h);
}, 10, 2);
/* La casilla de privacidad del formulario repite su texto para lectores de pantalla */
add_filter('trp_translated_html', function ($h, $l = '', $code = '') {
    if ($code !== SOLISS_EN || !is_string($h) || strpos($h, 'He leído y acepto la política de privacidad') === false) {
        return $h;
    }
    return str_replace('He leído y acepto la política de privacidad', soliss_tr('He leído y acepto la') . ' ' . soliss_tr('política de privacidad'), $h);
}, 10, 3);

/* Medidas: 28,5 → 28.5 */
function soliss_num($v) {
    return soliss_is_en() ? preg_replace('/^(\d+),(\d+)$/', '$1.$2', (string) $v) : (string) $v;
}

/* Carga data/en.json en TranslatePress. Solo toca lo que está sin traducir o sigue siendo «traducción automática». */
function soliss_en_importar() {
    $d = soliss_data('en');
    $map = isset($d['frases']) ? (array) $d['frases'] : [];
    if (!$map || !class_exists('TRP_Translate_Press')) {
        return 0;
    }
    $trp = TRP_Translate_Press::get_trp_instance();
    $set = $trp->get_component('settings')->get_settings();
    if (!in_array(SOLISS_EN, (array) $set['translation-languages'], true)) {
        return 0;
    }
    $q = $trp->get_component('query');
    $filas = function ($orig) use ($q) {
        $o = [];
        foreach ((array) $q->get_string_rows([], $orig, SOLISS_EN, OBJECT) as $f) {
            if (!isset($o[$f->original]) || (int) $f->status > (int) $o[$f->original]->status) $o[$f->original] = $f;
        }
        return $o;
    };
    $n = 0;
    foreach (array_chunk($map, 100, true) as $lote) {
        $orig = array_map('strval', array_keys($lote));
        $hay = $filas($orig);
        $nuevas = array_values(array_diff($orig, array_map('strval', array_keys($hay))));
        if ($nuevas) {
            $q->insert_strings($nuevas, SOLISS_EN);
            $hay = $filas($orig);
        }
        $cambios = [];
        foreach ($lote as $es => $en) {
            $es = (string) $es;
            // 2 = revisada por una persona en el editor: se respeta
            if (!isset($hay[$es]) || (int) $hay[$es]->status === 2 || ((int) $hay[$es]->status === 1 && $hay[$es]->translated === $en)) {
                continue;
            }
            $cambios[] = ['id' => $hay[$es]->id, 'original' => $es, 'translated' => $en, 'status' => 1, 'original_id' => $hay[$es]->original_id];
        }
        if ($cambios) {
            $q->update_strings($cambios, SOLISS_EN, ['id', 'original', 'translated', 'status', 'original_id']);
            $n += count($cambios);
        }
    }
    return $n;
}

add_action('admin_init', function () {
    if (!current_user_can('manage_options') || wp_doing_ajax()) {
        return;
    }
    $f = get_template_directory() . '/data/en.json';
    $firma = is_readable($f) ? md5_file($f) : '';
    if ($firma !== '' && class_exists('TRP_Translate_Press') && get_option('soliss_en_firma') !== $firma) {
        soliss_en_importar();
        update_option('soliss_en_firma', $firma, false);
    }
});
