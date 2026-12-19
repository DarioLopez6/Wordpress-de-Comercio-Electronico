<?php
/*
 * Textos para buscadores y para compartir (WhatsApp, redes): título y descripción propios de cada página, imagen al compartir,
 * icono de la pestaña y datos del club. Si se instala un plugin de SEO, se calla para no duplicar.
 *  - Título: la palabra clave delante y el nombre de la web detrás, 60 caracteres como máximo; si con el nombre pasa de 60, va sin él.
 *  - Descripción: de 140 a 160 caracteres, distinta en cada página y con una llamada a la acción.
 *  - Noticias, productos y eventos: la descripción sale sola de su extracto o de su texto, sin cortar palabras.
 *  - Cualquier página, noticia, producto o evento puede llevar los suyos en los campos personalizados «titulo_seo» y «descripcion_seo».
 * El inglés de estos textos está en data/en.json («otras»).
 */
if (!defined('ABSPATH')) exit;

/* Título de cada sección, sin el nombre de la web (se añade solo) */
function soliss_seo_titulos() {
    return [
        'home' => 'Balonmano en Pozuelo de Calatrava',
        'club' => 'Historia, palmarés y valores del club',
        'equipos' => 'Equipos de balonmano y cantera del club',
        'primera' => 'Plantilla · Liga Guerreras Iberdrola',
        'masc' => 'Limobel BM Pozuelo · Primera Nacional masculina',
        'filial' => 'Ayto. Carrión · BM Pozuelo · División de Honor Plata',
        'reg' => 'Equipos juveniles, cadetes e infantiles',
        'cantera' => 'Escuela de balonmano en Pozuelo de Calatrava',
        'calendario' => 'Calendario de partidos y eventos',
        'resultados' => 'Clasificación y resultados · Liga Guerreras Iberdrola',
        'noticias' => 'Noticias y crónicas de balonmano',
        'blog' => 'Redes sociales y vídeos del club',
        'socios' => 'Hazte socio: ventajas y cómo apuntarte',
        'tienda' => 'Tienda oficial de ropa y equipaciones',
        'patro' => 'Patrocinadores y cómo patrocinar al club',
        'contacto' => 'Contacto: teléfono, correo y pabellones',
        'cat:cronica' => 'Crónicas de los partidos',
        'cat:club' => 'Noticias institucionales del club',
        'cat:cantera' => 'Noticias de la cantera',
        'pcat:ropa-oficial' => 'Ropa oficial del club',
        'pcat:digital' => 'Productos digitales del club',
    ];
}

/* Descripción de cada sección, de las páginas legales, de la compra y de las categorías («cat:» noticias, «pcat:» tienda) */
function soliss_meta_texts() {
    return [
        'home' => 'Web oficial del Soliss BM Pozuelo, en la Liga Guerreras Iberdrola: partidos, resultados, noticias, equipos y tienda del club. ¡Únete a la #MareaEspartana!',
        'club' => 'Historia, palmarés, valores, instalaciones y junta directiva del Club Balonmano Pozuelo de Calatrava, fundado en 2007. Descubre cómo empezó todo.',
        'equipos' => 'Equipos del Club Balonmano Pozuelo de Calatrava: tres nacionales, dos femeninos y uno masculino, equipos regionales y cantera. Conoce a cada equipo.',
        'primera' => 'Plantilla, cuerpo técnico, próximos partidos y clasificación del Soliss BM Pozuelo en la Liga Guerreras Iberdrola 2026/27. Conoce a las Espartanas.',
        'masc' => 'Limobel BM Pozuelo, primer equipo masculino del club: próximos partidos, clasificación y temporada en la Primera Nacional 2026/27. Ven a animarlos.',
        'filial' => 'Ayto. Carrión – BM Pozuelo, segundo equipo femenino del club: próximos partidos y clasificación en la División de Honor Plata 2026/27. Ven a animarlas.',
        'reg' => 'Equipos territorial, juvenil, cadete e infantil del Club Balonmano Pozuelo de Calatrava, el puente entre la cantera y los nacionales. Sigue sus partidos.',
        'cantera' => 'Escuela de balonmano en Pozuelo de Calatrava: categorías alevín, benjamín y prebenjamín, horarios e inscripciones. ¡Apunta a tus hijos a la cantera!',
        'calendario' => 'Calendario de partidos del Soliss BM Pozuelo, el Limobel y el Ayto. Carrión, con datos oficiales de la RFEBM, y eventos del club. Guárdalos en tu móvil.',
        'resultados' => 'Clasificación, resultados por jornada y máximas goleadoras de la Liga Guerreras Iberdrola 2026/27, con los datos oficiales de la RFEBM. Sigue la liga.',
        'noticias' => 'Noticias del Club Balonmano Pozuelo de Calatrava: crónicas de los partidos, fichajes, cantera, campus y vida del club. Entérate de todo lo que pasa.',
        'blog' => 'La #MareaEspartana en Instagram, YouTube, X, Facebook y WhatsApp: vídeos, retransmisiones y el día a día del club. Síguenos para no perderte nada.',
        'socios' => 'Hazte socio del Soliss BM Pozuelo: prioridad en las entradas, precios de socio y descuentos en la tienda. Apoya a un club de cantera en la élite.',
        'tienda' => 'Tienda oficial del Soliss BM Pozuelo: camisetas de juego, polos, chándal, sudadera y productos digitales de la temporada 2026/27. Lleva los colores del club.',
        'patro' => 'Patrocinadores y colaboradores del Club Balonmano Pozuelo de Calatrava. Si tienes una empresa, descubre las ventajas de patrocinar al club y escríbenos.',
        'contacto' => 'Contacta con el Club Balonmano Pozuelo de Calatrava por correo, teléfono o redes, y encuentra sus pabellones. Escríbenos para la escuela o un patrocinio.',
        'aviso-legal' => 'Aviso legal de la web del Club Balonmano Pozuelo de Calatrava: datos identificativos, condiciones de uso, propiedad intelectual y legislación aplicable.',
        'politica-de-privacidad' => 'Política de privacidad del Club Balonmano Pozuelo de Calatrava: quién trata tus datos, para qué los usa, cómo protege a los menores y cuáles son tus derechos.',
        'politica-de-cookies' => 'Política de cookies de la web del Club Balonmano Pozuelo de Calatrava: qué son, qué cookies usa este sitio y cómo cambiar tu elección cuando quieras.',
        'condiciones-de-venta' => 'Condiciones de venta de la tienda del Club Balonmano Pozuelo de Calatrava: quién vende, precios, pago, entrega, desistimiento, devoluciones y garantía.',
        'devoluciones' => 'Devoluciones en la tienda del Club Balonmano Pozuelo de Calatrava: 14 días para desistir, cómo devolver, reembolso, excepciones, garantía y formulario.',
        'carrito' => 'Tu carrito en la tienda oficial del Soliss BM Pozuelo: revisa las prendas, las tallas y las cantidades antes de finalizar la compra.',
        'finalizar-compra' => 'Finaliza tu compra en la tienda oficial del Soliss BM Pozuelo: tus datos, la entrega y el resumen del pedido.',
        'mi-cuenta' => 'Tu cuenta en la tienda oficial del Soliss BM Pozuelo: pedidos, direcciones y datos de acceso.',
        'cat:cronica' => 'Crónicas de los partidos del Soliss BM Pozuelo, el Limobel y el Ayto. Carrión: resultados, rivales y lo que pasó en cada jornada. Lee la última crónica.',
        'cat:club' => 'Noticias institucionales del Club Balonmano Pozuelo de Calatrava: fichajes, campaña de socios, patrocinio, tienda y grandes momentos. Entérate de todo.',
        'cat:cantera' => 'Noticias de la cantera del Club Balonmano Pozuelo de Calatrava: escuela, torneos y resultados de los equipos de base. Sigue a las promesas del club.',
        'pcat:ropa-oficial' => 'Ropa oficial del Club Balonmano Pozuelo de Calatrava: camisetas de juego y de entrenamiento, polos, chándal y sudadera de la temporada 2026/27. Elige tu talla.',
        'pcat:digital' => 'Productos digitales del Soliss BM Pozuelo: fondos de pantalla para el móvil y los 18 cromos digitales de la plantilla 2026/27. Lleva al equipo contigo.',
        'pcat:apoyo' => 'Apoya a la cantera del Club Balonmano Pozuelo de Calatrava con una aportación Voz, Corazón o Leyenda, cada una con su recompensa digital. Súmate a la marea.',
    ];
}

/* Qué página es, para buscar su título y su descripción: la clave de la sección, «cat:» o «pcat:» más la categoría, o '' */
function soliss_seo_clave() {
    if (is_front_page()) return 'home';
    if (is_home()) return 'noticias';
    if (function_exists('is_woocommerce')) {
        if (is_shop()) return 'tienda';
        if (is_cart()) return 'carrito';
        if (is_checkout()) return 'finalizar-compra';
        if (is_account_page()) return 'mi-cuenta';
    }
    if (is_category() || is_tax('product_cat')) {
        $t = get_queried_object();
        return $t instanceof WP_Term ? (is_category() ? 'cat:' : 'pcat:') . $t->slug : '';
    }
    return is_page() ? soliss_current_key() : '';
}

/* Frases de un texto. «Ayto.», «C.D.» y otras abreviaturas no cortan la frase. */
function soliss_frases($t) {
    $t = preg_replace('~(?<=^|[\s(«"“\x{E000}])(Ayto|Ntra|Ntro|Sra|Srta|Sr|Dña|Dra|Dr|Avda|Ctra|Coop|Excmo|Excma|Dpto|Pza|Tel|núm|pág|No|Mr|Mrs|Ms|St|vs|\p{Lu})\.(?=\s)~u', '$1' . "\u{E000}", trim((string) $t));
    preg_match_all('~\S.*?(?:[.!?…]+[»”"\')]*(?=\s|$)|$)~us', $t, $m);
    $out = [];
    foreach ($m[0] as $f) {
        $f = trim(str_replace("\u{E000}", '.', $f));
        if ($f !== '') $out[] = $f;
    }
    return $out;
}

/* Palabras de cuatro letras o más de una frase (sin las que salen en casi todas), para no repetir en la descripción lo que ya dice */
function soliss_palabras($f) {
    static $comunes = ['para', 'como', 'pero', 'este', 'esta', 'desde', 'hasta', 'entre', 'sobre', 'también', 'todo', 'toda', 'todos', 'todas',
        'with', 'from', 'that', 'this', 'their', 'they', 'have', 'your', 'will', 'also', 'into', 'club', 'pozuelo', 'soliss', 'calatrava', 'balonmano'];
    preg_match_all('~[\p{L}\p{N}]{4,}~u', mb_strtolower($f), $m);
    return array_values(array_diff(array_unique($m[0]), $comunes));
}

/* Principio de una frase larga que quepa en $sitio caracteres: hasta un «;» o «:» (y punto) o hasta una coma (y «…»), nunca dentro
   de unas comillas o un paréntesis. Un «;» dentro de una lista que abre «:» cuenta como coma, para no dar la lista por acabada.
   Si no hay dónde cortar y no queda otra ($obligado), hasta la última palabra entera. */
function soliss_desc_trozo($f, $sitio, $obligado) {
    $fuerte = $coma = '';
    if (preg_match_all('~[,;:](?=\s)~u', $f, $m, PREG_OFFSET_CAPTURE)) {
        foreach ($m[0] as $x) {
            $pre = rtrim(substr($f, 0, $x[1]));
            if (mb_strlen($pre) + 1 > $sitio) break;
            if (mb_strlen($pre) < 40 || substr_count($pre, '«') > substr_count($pre, '»') || substr_count($pre, '“') > substr_count($pre, '”') || substr_count($pre, '(') > substr_count($pre, ')')) continue;
            if ($x[0] === ',' || ($x[0] === ';' && strpos($pre, ':') !== false)) $coma = $pre . '…';
            else $fuerte = $pre . '.';
        }
    }
    if (mb_strlen($fuerte) >= 100) return $fuerte;
    if ($coma !== '' || $fuerte !== '') return mb_strlen($coma) > mb_strlen($fuerte) ? $coma : $fuerte;
    if (!$obligado) return '';
    $c = mb_substr($f, 0, $sitio - 1);
    if (!preg_match('~^\s~u', mb_substr($f, $sitio - 1, 1))) $c = preg_replace('~\s+\S*$~u', '', $c);
    return rtrim($c, ' ,;:–-') . '…';
}

/* Descripción a partir de un texto: frases enteras hasta 160 caracteres (sin las que repiten más de la mitad de lo ya dicho)
   y, si queda corta y cabe, la llamada a la acción */
function soliss_desc_ajusta($texto, $cta = '', $max = 160) {
    $out = '';
    $dichas = [];
    foreach (soliss_frases($texto) as $f) {
        $w = soliss_palabras($f);
        if ($w && count(array_intersect($w, $dichas)) / count($w) >= 0.5) continue;
        $dichas = array_merge($dichas, $w);
        $prueba = $out === '' ? $f : $out . ' ' . $f;
        if (mb_strlen($prueba) <= $max) {
            $out = $prueba;
            continue;
        }
        if (mb_strlen($out) < 90) {
            $trozo = soliss_desc_trozo($f, $max - ($out === '' ? 0 : mb_strlen($out) + 1), $out === '');
            if ($trozo !== '') $out = $out === '' ? $trozo : $out . ' ' . $trozo;
        }
        break;
    }
    if ($out !== '' && $cta !== '' && mb_strlen($out) < 140 && mb_substr($out, -1) !== '…' && mb_strlen($out) + 1 + mb_strlen($cta) <= $max) {
        $out .= ' ' . $cta;
    }
    return $out;
}

/* Texto de una noticia, producto o evento, sin etiquetas y en el idioma de la página. Las fotos y sus pies no cuentan. */
function soliss_texto_plano($html) {
    $html = preg_replace('~<figure\b.*?</figure>~is', ' ', strip_shortcodes((string) $html));
    $out = [];
    foreach (preg_split('~</p>|</h\d>|</li>|</blockquote>|\R{2,}~u', $html) as $x) {
        $x = trim(preg_replace('/\s+/u', ' ', wp_strip_all_tags($x)));
        if ($x === '') continue;
        $x = html_entity_decode(soliss_is_en() ? soliss_tr($x) : $x, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        if (preg_match('~[\p{L}\p{N}»”")]$~u', $x)) $x .= '.';
        $out[] = $x;
    }
    return implode(' ', $out);
}

/* Noticias: su extracto o el principio de la noticia, lo que dé una descripción más completa (a igualdad, el extracto, que es el
   resumen escrito a mano). Productos y eventos: extracto y texto seguidos. */
function soliss_desc_automatica($p) {
    if (!$p instanceof WP_Post) return '';
    $exc = soliss_texto_plano($p->post_excerpt);
    $con = soliss_texto_plano($p->post_content);
    $cta = ['post' => 'Lee la noticia completa.', 'product' => 'Disponible en la tienda oficial del club.', 'tribe_events' => 'Consulta la fecha, la hora y el lugar.'];
    $cta = isset($cta[$p->post_type]) ? soliss_tr($cta[$p->post_type]) : '';
    if ($p->post_type === 'post') {
        $a = soliss_desc_ajusta($exc, $cta);
        $b = soliss_desc_ajusta($con, $cta);
        return mb_strlen($b) > mb_strlen($a) + 10 ? $b : $a;
    }
    return soliss_desc_ajusta(trim($exc . ' ' . $con), $cta);
}

/* En la página 2, 3… de un listado, la descripción cambia su llamada a la acción por el número de página */
function soliss_desc_paginada($d, $n) {
    $f = soliss_frases($d);
    if (count($f) > 1) array_pop($f);
    return implode(' ', $f) . ' ' . sprintf(soliss_tr('Página %d.'), $n);
}

function soliss_meta_description() {
    $t = soliss_meta_texts();
    $k = soliss_seo_clave();
    $d = '';
    if (is_singular()) {
        $propia = trim(preg_replace('/\s+/u', ' ', wp_strip_all_tags((string) get_post_meta(get_queried_object_id(), 'descripcion_seo', true))));
        $d = $propia !== '' ? soliss_tr($propia) : '';
    }
    if ($d === '' && isset($t[$k])) {
        $d = soliss_tr($t[$k]);
    }
    if ($d === '' && is_singular()) {
        $d = soliss_desc_automatica(get_queried_object());
    }
    if ($d === '') {
        $k = soliss_current_key();
        $d = soliss_tr(isset($t[$k]) ? $t[$k] : $t['home']);
    }
    $n = (int) get_query_var('paged');
    return $n > 1 ? soliss_desc_paginada($d, $n) : $d;
}

function soliss_has_seo_plugin() {
    return defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('SEOPRESS_VERSION') || defined('AIOSEO_VERSION');
}

add_action('wp_head', function () {
    if (!has_site_icon()) {
        echo '<link rel="icon" href="' . soliss_img('club/icono-32.png') . '" sizes="32x32" type="image/png">' . "\n";
        echo '<link rel="icon" href="' . soliss_img('club/icono-192.png') . '" sizes="192x192" type="image/png">' . "\n";
        echo '<link rel="apple-touch-icon" href="' . soliss_img('club/icono-180.png') . '">' . "\n";
    }
    if (soliss_has_seo_plugin()) {
        return;
    }
    $desc = soliss_meta_description();
    $img = is_singular() ? (string) get_the_post_thumbnail_url(get_queried_object_id(), 'full') : '';
    $img = $img !== '' ? $img : get_template_directory_uri() . '/assets/img/club/compartir.jpg';
    $url = is_singular() ? (string) wp_get_canonical_url() : soliss_canonical_listado();
    $url = $url !== '' ? $url : home_url(add_query_arg([], $GLOBALS['wp']->request ? '/' . $GLOBALS['wp']->request . '/' : '/'));
    $tags = [
        'og:locale' => soliss_is_en() ? 'en_GB' : 'es_ES', 'og:site_name' => get_bloginfo('name'), 'og:type' => is_singular('post') ? 'article' : (is_singular('product') ? 'product' : 'website'),
        'og:title' => wp_get_document_title(), 'og:description' => $desc, 'og:url' => $url, 'og:image' => $img,
    ];
    echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
    foreach ($tags as $k => $v) {
        echo '<meta property="' . esc_attr($k) . '" content="' . esc_attr($v) . '">' . "\n";
    }
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    if (is_front_page()) {
        $ld = [
            '@context' => 'https://schema.org', '@type' => 'SportsTeam', 'name' => 'Soliss BM Pozuelo', 'sport' => 'Handball',
            'url' => home_url('/'), 'logo' => get_template_directory_uri() . '/assets/img/club/icono-512.png', 'foundingDate' => '2007',
            'memberOf' => ['@type' => 'SportsOrganization', 'name' => 'Liga Guerreras Iberdrola'],
            'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Ctra. Ciudad Real-Valdepeñas, s/n', 'postalCode' => '13179', 'addressLocality' => 'Pozuelo de Calatrava', 'addressRegion' => 'Ciudad Real', 'addressCountry' => 'ES'],
            'sameAs' => array_values(array_filter(soliss_social())),
        ];
        echo '<script type="application/ld+json">' . wp_json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) . '</script>' . "\n";
    }
}, 4);

/* Título de la pestaña y de Google: el de la sección o el campo «titulo_seo», y el nombre de la web detrás (también en la portada,
   que por defecto lleva delante el nombre y detrás el lema). Lo traduce inc/ingles.php (prioridad 9999). */
add_filter('document_title_parts', function ($p) {
    if (soliss_has_seo_plugin()) {
        return $p;
    }
    $propio = is_singular() ? trim(preg_replace('/\s+/u', ' ', wp_strip_all_tags((string) get_post_meta(get_queried_object_id(), 'titulo_seo', true)))) : '';
    $t = soliss_seo_titulos();
    $k = soliss_seo_clave();
    if ($propio !== '') {
        $p['title'] = $propio;
    } elseif (isset($t[$k])) {
        $p['title'] = $t[$k];
    } else {
        return $p;
    }
    unset($p['tagline']);
    $p['site'] = get_bloginfo('name', 'display');
    return $p;
}, 20);

/* Ya traducido: si con el nombre de la web pasa de 60 caracteres, va sin él */
add_filter('document_title_parts', function ($p) {
    if (soliss_has_seo_plugin()) {
        return $p;
    }
    foreach (['tagline', 'site'] as $k) {
        $largo = mb_strlen(html_entity_decode(wp_strip_all_tags(implode(' – ', array_filter($p))), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if (!empty($p[$k]) && $largo > 60) {
            unset($p[$k]);
        }
    }
    return $p;
}, 10000);
