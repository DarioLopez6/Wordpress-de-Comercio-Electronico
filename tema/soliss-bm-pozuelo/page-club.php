<?php
get_header();
$c = soliss_data('club');
/* Foto solo si existe el archivo (sin hueco) */
function soliss_foto_si($slug, $label, $ratio) {
    return soliss_photo_url($slug) ? soliss_photo($slug, $label, $ratio) : '';
}
$maps = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('Pabellón Las Espartanas Pozuelo de Calatrava');
?>
<div class="pg on" id="p-club">
<div class="pgh"><div class="w"><div class="crumb"><a href="<?php echo esc_url(soliss_route('home')); ?>" data-p="home">Inicio</a> / El club</div><h1>Veinte años fabricando talento en casa</h1><p>Una historia de cantera, esfuerzo colectivo y garra que ha llevado al Club Balonmano Pozuelo de Calatrava a la máxima categoría del balonmano femenino español.</p></div></div>

<section class="statsb"><div class="w"><div class="st"><?php foreach ($c['stats'] as $s) : ?><div><b><?php echo esc_html($s[0]); ?></b><span><?php echo esc_html($s[1]); ?></span></div><?php endforeach; ?></div></div></section>

<section><div class="w"><div class="two top"><div><h2>Nuestra cantera, el mayor tesoro</h2>
<p class="mu">El Club Balonmano Pozuelo de Calatrava nació en 2007 con un objetivo claro: promover el balonmano entre deportistas de todas las edades de nuestra región. Veinte años después, esa apuesta por la cantera sigue siendo la seña de identidad del club.</p>
<p class="mu">Hoy reúne a más de 300 deportistas repartidos en 3 equipos nacionales, 6 equipos federados y 14 escuelas deportivas, y es un club referente a nivel regional y nacional.</p>
<div class="q">Cada título, cada ascenso y cada medalla son un logro colectivo de todo el club: jugadoras, familias, técnicos, patrocinadores y vecinos.</div>
<p class="mu">El proyecto es comarcal y provincial, con deportistas de Pozuelo de Calatrava, Carrión de Calatrava, Miguelturra, Ciudad Real y otras localidades.</p>
<?php echo soliss_photo('galeria-1', 'Celebración del ascenso', '16/10'); ?></div>
<div class="cd"><h3>Hitos del club</h3><div class="tl">
<?php foreach ($c['timeline'] as $t) : ?><div class="<?php echo $t[2] == 2 ? 'hl' : ''; ?>"><b><?php echo esc_html($t[0]); ?></b><p><?php echo wp_kses_post($t[1]); ?></p></div><?php endforeach; ?></div></div></div></div></section>

<div class="fotoancha"><?php echo soliss_photo('club-equipo-grada', 'El primer equipo antes de un partido', '21/8'); ?></div>

<section class="alt"><div class="w"><h2>Nuestros logros</h2>
<div class="gr dos"><div class="cd"><h3>Base</h3><ul class="lst"><?php foreach ($c['logros_base'] as $l) echo '<li>' . esc_html($l) . '</li>'; ?></ul></div>
<div class="cd"><h3>Absoluta</h3><ul class="lst"><?php foreach ($c['logros_absoluta'] as $l) echo '<li>' . esc_html($l) . '</li>'; ?></ul></div></div>
<h3 class="h3">Méritos y distinciones</h3>
<div class="gr cuatro"><?php foreach ($c['meritos'] as $m) : ?><div class="cd"><span class="bd o"><?php echo esc_html($m[0]); ?></span><p class="mu"><?php echo esc_html($m[1]); ?></p></div><?php endforeach; ?></div>
<h3 class="h3">Temporada 2025/26</h3>
<div class="gr cuatro"><?php foreach ($c['temporada_2526'] as $m) : ?><div class="cd cen"><h4><?php echo esc_html($m[0]); ?></h4><p class="mu"><?php echo esc_html($m[1]); ?></p></div><?php endforeach; ?></div>
<h3 class="h3">La vitrina espartana</h3>
<div class="vit"><?php
$tro = [
    ['trofeo-2015', '2015', 'Campeonas de España Cadete Femenino'],
    ['trofeo-2017', '2017', 'Campeonas de España Juvenil Femenino'],
    ['trofeo-2021', '2021', 'Subcampeonas de España Juvenil Femenino'],
    ['trofeo-2022', '2022', 'Campeonas de España Juvenil Femenino'],
    ['trofeo-2023', '2023', 'Terceras de España Infantil Femenino'],
    ['trofeo-placa', '2021', 'Premio UCLM al Deporte: promoción de los valores'],
];
foreach ($tro as $t) echo '<figure><div class="vit-i"><img src="' . soliss_img('trofeos/' . $t[0] . '.webp') . '" alt="' . esc_attr('Trofeo: ' . $t[2]) . '" loading="lazy"></div><figcaption><b>' . esc_html($t[1]) . '</b><span>' . esc_html($t[2]) . '</span></figcaption></figure>'; ?></div>
<div class="bandaf"><?php echo soliss_zoom_band([['club-campeonas-2017', 'Campeonas de España Juvenil 2017'], ['galeria-2', 'Recepción en el Ayuntamiento']]); ?></div></div></section>

<section><div class="w"><h2>Organigrama deportivo</h2><p class="lead">Más de 300 deportistas repartidos en 14 equipos, desde la Liga Guerreras Iberdrola hasta el prebenjamín.</p>
<?php
$grupos = ['nacional' => 'Equipos nacionales', 'regional' => 'Equipos regionales', 'cantera' => 'Cantera y escuela'];
foreach ($grupos as $g => $titulo) : ?>
<h3 class="h3 or"><?php echo esc_html($titulo); ?></h3>
<div class="gr org"><?php foreach ($c['organigrama'] as $o) { if ($o[2] !== $g) continue; ?><div class="cd"><b class="num"><?php echo (int) $o[1]; ?></b><span><?php echo esc_html($o[0]); ?></span></div><?php } ?></div>
<?php endforeach; ?>
</div></section>

<section class="alt"><div class="w"><h2>Los valores espartanos</h2>
<div class="gr cuatro"><?php
$vals = [['Nunca rendirse', 'El lema del club en la temporada 2026/27.'], ['Cantera propia', 'El talento se fabrica en casa.'], ['Deporte y estudios', 'Gran parte del primer equipo estudia en la UCLM.'], ['Compromiso social', 'Con el medio rural, los niños hospitalizados y las asociaciones benéficas.']];
foreach ($vals as $v) echo '<div class="cd hv cen"><h4 class="rojo">' . esc_html($v[0]) . '</h4><p class="mu">' . esc_html($v[1]) . '</p></div>'; ?></div></div></section>

<section><div class="w"><h2>Estudios, compromiso social y eventos</h2>
<div class="gr dos">
<div class="cd"><h3>Compromiso social</h3><p class="mu">Cada Navidad, integrantes del club visitan el Hospital General de Ciudad Real para entregar regalos a los niños hospitalizados. El club colabora además con asociaciones benéficas.</p><div class="gr fotos3 mos"><?php echo soliss_foto_si('galeria-6', 'Campaña contra el cáncer de mama', '4/3') . soliss_foto_si('club-hospital', 'Visita navideña al Hospital General de Ciudad Real', '4/3') . (soliss_photo_url('club-violencia-genero') ? soliss_photo('club-violencia-genero', 'Campaña contra la violencia de género', '4/3', 'object-position:78% 50%') : ''); ?></div></div>
<div class="cd"><h3>Labor académica</h3><?php foreach ($c['academica'] as $p) echo '<p class="mu">' . esc_html($p) . '</p>'; ?><div class="fotos3 una"><?php echo soliss_foto_si('club-universidad', 'Subcampeonas del mundo universitarias, Kosovo 2022', '16/9'); ?></div></div>
<div class="cd"><h3>Campus y talleres de verano</h3><p class="mu">De manera altruista, el club promociona el balonmano con campus y talleres de verano en Valenzuela de Calatrava, Carrión de Calatrava, Miguelturra, Torralba de Calatrava y Ballesteros de Calatrava.</p><div class="gr fotos3 dos2"><?php echo soliss_foto_si('cantera-campus', 'Campus de verano del club', '4/3') . soliss_foto_si('cantera-teatro', 'La cantera, en el auditorio', '4/3'); ?></div></div>
<div class="cd"><h3>Spartan Handball Cup</h3><p class="mu">Uno de los mayores torneos de pretemporada a nivel nacional: más de 1.000 deportistas y familiares y las mejores canteras del país. La primera edición se celebró en 2018 y la VI edición tuvo lugar del 26 al 30 de agosto de 2026.</p><div class="gr fotos3 dos2"><?php echo soliss_foto_si('club-spartan-grupo', 'Spartan Handball Cup', '4/3') . soliss_foto_si('club-spartan-partido', 'Partido de la Spartan Handball Cup', '4/3'); ?></div></div>
</div></div></section>

<section class="alt"><div class="w"><h2>Dos sedes, un mismo corazón comarcal</h2><p class="lead">Los encuentros del club se disputan en Pozuelo de Calatrava y en Carrión de Calatrava.</p>
<div class="gr dos">
<div class="cd sede"><span class="bd">Sede del primer equipo</span><h3>Pabellón Las Espartanas</h3><p class="mu">Ctra. Ciudad Real-Valdepeñas, s/n, 13179 Pozuelo de Calatrava (Ciudad Real). Aforo: 450 espectadores.</p><a class="btn s sm" href="<?php echo esc_url($maps); ?>" target="_blank" rel="noopener"><?php echo soliss_icon('pin', 15); ?> Cómo llegar</a><?php echo soliss_foto_si('club-pabellon-espartanas', 'Pabellón Las Espartanas', '16/9'); ?></div>
<div class="cd sede"><span class="bd o">Subsede</span><h3>Pabellón de Carrión de Calatrava</h3><p class="mu">Polideportivo Elisa Cendrero Arias. C. Real, 50, 13150 Carrión de Calatrava (Ciudad Real).</p><a class="btn s sm" href="https://maps.app.goo.gl/MARinXKa8aajhELn6" target="_blank" rel="noopener"><?php echo soliss_icon('pin', 15); ?> Cómo llegar</a><?php echo soliss_foto_si('club-pabellon-carrion', 'Pabellón de Carrión', '16/9'); ?></div></div></div></section>

<section><div class="w"><h2>Junta directiva</h2><div class="tw"><table><tbody>
<?php foreach ($c['junta'] as $r) echo '<tr><td class="cargo">' . esc_html($r[0]) . '</td><td>' . esc_html($r[1]) . '</td></tr>'; ?></tbody></table></div></div></section>

<section class="alt"><div class="w"><h2>Documentos del club</h2><div class="gr cinco">
<?php
$docs = [
    ['Inscripciones y Escuela', 'Formulario y horarios 2026/27', soliss_doc('inscripcion-escuelas-2026-27.pdf')],
    ['Dosier de patrocinio', 'Lo que el club presenta a sus patrocinadores', soliss_doc('dosier-patrocinadores-2026-27.pdf')],
    ['Catálogo oficial', 'Merchandising 2026/27 «Nunca rendirse»', soliss_doc('catalogo-productos-oficiales-2026-27.pdf')],
    ['Tabla de medidas', 'Guía de tallas de la ropa oficial', soliss_doc('tabla-de-medidas.pdf')],
    ['Guía de la Liga', 'Guía oficial de la RFEBM 2026-2027', 'https://www.rfebm.com/wpfd_file/guia-de-la-liga-guerreras-iberdrola-2026-2027/'],
];
foreach ($docs as $d) echo '<a class="cd hv tile" href="' . esc_url($d[2]) . '" target="_blank" rel="noopener"><div><b>' . esc_html($d[0]) . '</b><small>' . esc_html($d[1]) . ' ↗</small></div></a>'; ?>
</div></div></section>
</div>
<?php get_footer(); ?>
