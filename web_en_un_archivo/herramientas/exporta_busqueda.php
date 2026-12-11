<?php
/*
 * php herramientas/exporta_busqueda.php  →  cache/busqueda.json
 * Carga WordPress (solo lee) y saca lo que usa el buscador del tema (soliss_search() en inc/data.php y la búsqueda
 * normal de WordPress para las noticias), en español y en inglés, para que el archivo único busque igual que la web.
 * Si cambia soliss_search(), hay que cambiar también la lista de secciones de aquí.
 */
define('WP_USE_THEMES', false);
define('DISABLE_WP_CRON', true);   // que no lance tareas programadas
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['REQUEST_URI'] = '/wordpress/';
$_SERVER['SERVER_NAME'] = 'localhost';
require 'C:/xampp/htdocs/wordpress/wp-load.php';

function ruta_local($u) {
    $p = (string) parse_url($u, PHP_URL_PATH);
    $q = (string) parse_url($u, PHP_URL_QUERY);
    $p = preg_replace('#^/wordpress#', '', $p);
    return ($p === '' ? '/' : $p) . ($q !== '' ? '?' . $q : '');
}
class Consulta extends WP_Query {
    function palabras_vacias() { return $this->get_search_stopwords(); }
}
function palabras_vacias($locale) {
    switch_to_locale($locale);
    $q = new Consulta();
    $l = $q->palabras_vacias();
    restore_previous_locale();
    return array_values($l);
}

$secciones = [
    ['Inicio', 'home', 'portada principal'], ['El club', 'club', 'historia hitos logros palmares junta directiva organigrama instalaciones pabellon documentos valores compromiso social campus spartan'],
    ['Equipos', 'equipos', 'todos los equipos'], ['Soliss BM Pozuelo', 'primera', 'primer equipo plantilla jugadoras liga guerreras iberdrola altas bajas cuerpo tecnico goleadoras'],
    ['Limobel BM Pozuelo', 'masc', 'primera nacional masculino'], ['Ayto. Carrión · BM Pozuelo', 'filial', 'division de honor plata femenina filial carrion'],
    ['Equipos regionales', 'reg', 'juvenil cadete infantil territorial segunda nacional'], ['Cantera y Escuela', 'cantera', 'alevin benjamin prebenjamin escuela horarios inscripcion'],
    ['Calendario de partidos', 'calendario', 'proximos partidos fechas horarios entradas asistencia eventos agenda'], ['Competición y resultados', 'resultados', 'clasificacion goleadoras resultados jornadas'],
    ['Noticias', 'noticias', 'actualidad cronicas prensa'], ['Redes y blog', 'blog', 'instagram youtube twitter facebook whatsapp'],
    ['Socios', 'socios', 'hazte socio cluber carnet abono ventajas'], ['Tienda oficial', 'tienda', 'ropa merchandising camiseta polo chandal sudadera tallas medidas apoyo apoyar cantera cromos fondos catalogo'],
    ['Patrocinadores', 'patro', 'colaboradores empresas hazte patrocinador dosier'], ['Contacto', 'contacto', 'email telefono direccion donde estamos mapa'],
    ['Aviso legal', 'aviso', 'legal condiciones de uso propiedad intelectual'], ['Política de privacidad', 'privacidad', 'datos personales proteccion de datos rgpd derechos'],
    ['Política de cookies', 'cookies', 'cookies privacidad consentimiento'], ['Condiciones de venta y devoluciones', 'condiciones', 'compras envios devoluciones desistimiento tienda pedidos'],
    ['Devoluciones y desistimiento', 'devoluciones', 'devolver devolucion cambio reembolso desistimiento garantia formulario'],
];

$fuera = ['stop' => ['es' => palabras_vacias('es_ES'), 'en' => palabras_vacias('en_GB')], 'items' => [], 'grupos' => [], 'textos' => [], 'productos' => [], 'noticias' => []];

foreach (['es' => 'es_ES', 'en' => SOLISS_EN] as $lg => $code) {
    $GLOBALS['TRP_LANGUAGE'] = $code;
    $en = $lg === 'en';
    $items = [];
    $add = function ($g, $t, $url, $x = '') use (&$items, $en) {
        $hay = $t . ' ' . $x . ($en ? ' ' . soliss_en_o_igual($t) . ' ' . soliss_en_o_igual($x) : '');
        $items[] = [
            'g' => $g,
            't' => html_entity_decode($en ? soliss_tr($t) : $t, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            'x' => $g === 'Secciones' ? '' : html_entity_decode($en ? soliss_tr($x) : $x, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            'r' => ruta_local($url),
            'h' => soliss_norm($hay),
        ];
    };
    foreach ($secciones as $p) $add('Secciones', $p[0], soliss_route($p[1]), $p[2]);
    foreach (soliss_data('jugadoras') as $j) $add('Plantilla', $j['nombre'] . ' · dorsal ' . $j['dorsal'], soliss_route('primera'), $j['posicion']);
    foreach (soliss_data('staff') as $j) $add('Cuerpo técnico', $j['nombre'], soliss_route('primera'), $j['rol']);
    foreach (soliss_sponsors() as $s) $add('Patrocinadores', $s['nombre'], soliss_route('patro'));
    foreach (tribe_get_events(['posts_per_page' => 60, 'ends_after' => 'now', 'eventDisplay' => 'custom', 'order' => 'ASC']) as $pe) $add('Eventos', get_the_title($pe), get_permalink($pe));
    $fuera['items'][$lg] = $items;
    foreach (['Secciones', 'Plantilla', 'Cuerpo técnico', 'Patrocinadores', 'Eventos', 'Tienda', 'Noticias'] as $g) $fuera['grupos'][$lg][$g] = $en ? soliss_tr($g) : $g;
}

/* Tienda: en español, búsqueda de WordPress en los productos (8 como mucho); en inglés, por el título y su traducción */
$GLOBALS['TRP_LANGUAGE'] = SOLISS_EN;
foreach (get_posts(['post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => -1, 'orderby' => 'date', 'order' => 'DESC']) as $pp) {
    $t = get_the_title($pp);
    $te = html_entity_decode(soliss_tr($t), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $GLOBALS['TRP_LANGUAGE'] = 'es_ES';   // la dirección, siempre la española (la inglesa se saca en generar.php)
    $fuera['productos'][] = [
        'r' => ruta_local(get_permalink($pp)),
        'f' => $pp->post_date,
        'id' => $pp->ID,
        't' => html_entity_decode($t, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        'te' => $te,
        'he' => soliss_norm($t . ' ' . soliss_en_o_igual($t)),
        'ct' => soliss_norm($pp->post_title), 'ce' => soliss_norm($pp->post_excerpt), 'cc' => soliss_norm($pp->post_content),
    ];
    $GLOBALS['TRP_LANGUAGE'] = SOLISS_EN;
}
/* Noticias: búsqueda normal de WordPress (título, extracto y contenido). En inglés, TranslatePress busca antes en las
   frases traducidas de cada noticia (TRP_Search): se guardan aquí, sacadas de sus tablas (solo lectura). */
$GLOBALS['TRP_LANGUAGE'] = 'es_ES';
global $wpdb;
$trq = TRP_Translate_Press::get_trp_instance()->get_component('query');
$dic = $trq->get_table_name(SOLISS_EN);
$meta = $trq->get_table_name_for_original_meta();
$clave = $trq->get_meta_key_for_post_parent_id();
$frases = [];
foreach ($wpdb->get_results("SELECT m.meta_value AS p, d.translated AS t FROM $dic d INNER JOIN $meta m ON d.original_id = m.original_id AND m.meta_key = '" . esc_sql($clave) . "' WHERE d.translated <> '' ORDER BY d.id") as $x) {
    $frases[(int) $x->p][] = soliss_norm($x->t);
}
foreach (get_posts(['post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => -1, 'orderby' => 'date', 'order' => 'DESC', 'has_password' => false]) as $pp) {
    $fuera['noticias'][] = ['r' => ruta_local(get_permalink($pp)), 'f' => $pp->post_date, 'id' => $pp->ID, 'ct' => soliss_norm($pp->post_title), 'ce' => soliss_norm($pp->post_excerpt), 'cc' => soliss_norm($pp->post_content), 'tr' => $frases[$pp->ID] ?? []];
}
$GLOBALS['TRP_LANGUAGE'] = 'es_ES';
file_put_contents(__DIR__ . '/../cache/busqueda.json', json_encode($fuera, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
printf("secciones y demás: %d (es) / %d (en) · productos %d · noticias %d · palabras vacías %d/%d\n",
    count($fuera['items']['es']), count($fuera['items']['en']), count($fuera['productos']), count($fuera['noticias']), count($fuera['stop']['es']), count($fuera['stop']['en']));
