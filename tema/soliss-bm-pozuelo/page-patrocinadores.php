<?php
get_header();
$all = soliss_sponsors();
$inst = array_values(array_filter($all, function ($s) { return $s['grupo'] === 'inst'; }));
$emp = array_values(array_filter($all, function ($s) { return $s['grupo'] === 'emp' && $s['nombre'] !== 'Seguros Soliss'; }));
if (!function_exists('soliss_sp_tile')) {
    function soliss_sp_tile($s) {
        $tag = !empty($s['url']) ? 'a' : 'div';
        $attr = !empty($s['url']) ? ' href="' . esc_url($s['url']) . '" target="_blank" rel="noopener"' : '';
        $logo = !empty($s['logo'])
            ? '<img src="' . soliss_img('patrocinadores/' . $s['logo']) . '" alt="' . esc_attr($s['nombre']) . '" loading="lazy">'
            : '<span class="ini">' . esc_html(mb_strtoupper(mb_substr($s['nombre'], 0, 2, 'UTF-8'), 'UTF-8')) . '</span>';
        return '<' . $tag . ' class="cd hv spt"' . $attr . '><div class="slg' . (!empty($s['fondo_oscuro']) ? ' d' : '') . '">' . $logo . '</div><b>' . esc_html($s['nombre']) . '</b>' . (!empty($s['url']) ? '<small class="mu">Visitar web ↗</small>' : '') . '</' . $tag . '>';
    }
}
?>
<div class="pg on" id="p-patro"><div class="pgh"><div class="w"><div class="crumb"><a href="<?php echo esc_url(soliss_route('home')); ?>" data-p="home">Inicio</a> / Patrocinadores</div><h1>Patrocinadores y colaboradores</h1><p>Instituciones y empresas que hacen posible el sueño de competir en la élite desde un club de cantera. Gracias por apostar por el balonmano.</p>
<div class="row" style="margin-top:22px"><a class="btn p" href="mailto:<?php echo esc_attr(soliss_email()); ?>?subject=Quiero%20patrocinar%20al%20club">Hazte patrocinador</a><a class="btn o" href="#ventajas">Ver las ventajas</a><a class="btn o" href="<?php echo soliss_doc('dosier-patrocinadores-2026-27.pdf'); ?>" target="_blank" rel="noopener">Descargar dosier de patrocinio</a></div>
<p style="margin-top:16px;font-size:.9rem;color:#ecdcde">¿Quieres que tu empresa forme parte de la #MareaEspartana? Escríbenos a <a href="mailto:<?php echo esc_attr(soliss_email()); ?>" style="color:#fff;text-decoration:underline"><?php echo esc_html(soliss_email()); ?></a> o llama al <a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', soliss_phone())); ?>" style="color:#fff;text-decoration:underline"><?php echo esc_html(soliss_phone()); ?></a>.</p></div></div>

<section><div class="w"><div class="sp"><span class="bd o">Patrocinador principal</span><h3 style="font-size:1.8rem;margin:12px 0">Seguros Soliss</h3><p class="mu" style="max-width:600px;margin:auto">Da nombre oficial al primer equipo femenino: Soliss BM Pozuelo.</p><div class="slg" style="max-width:280px;margin:18px auto 0"><img src="<?php echo soliss_img('patrocinadores/seguros-soliss.svg'); ?>" alt="Seguros Soliss"></div></div>
<h3 style="margin:30px 0 16px;font-size:1.1rem">Apoyo institucional</h3><div class="gr spg inst"><?php foreach ($inst as $s) echo soliss_sp_tile($s); ?></div>
<h3 style="margin:40px 0 16px;font-size:1.1rem">Empresas colaboradoras (<?php echo count($emp); ?>)</h3><div class="gr spg"><?php foreach ($emp as $s) echo soliss_sp_tile($s); ?></div></div></section>

<section class="alt" id="ventajas"><div class="w"><h2>Con las Espartanas, cada fin de semana</h2><p class="lead">En la pista, en la camiseta y en cada retransmisión: así acompañan al club sus patrocinadores.</p>
<?php echo soliss_zoom_band([['club-pabellon-espartanas', 'En el pabellón'], ['posado-duo', 'En la camiseta'], ['patro-retransmision', 'En las retransmisiones'], ['noticia-zona-mixta', 'En la zona mixta y la prensa']]); ?></div></section>

<section><div class="w"><div class="ey">Dosier 2026/27</div><h2>Ventajas de patrocinar al club</h2><p class="lead">Desde un gesto de empresa amiga hasta dar nombre a un equipo. Elige cómo quieres estar y lo preparamos contigo.</p>
<div class="gr vpt"><?php
$vpt = [
    ['heart', 'Empresa amiga', 'A · B', ['Empresa socio protectora del club', 'Carnets de socio para tu equipo', 'Presencia en las redes sociales del club (B)']],
    ['tv', 'Visible en cada partido', 'C · D', ['Lona publicitaria en el pabellón', 'Presencia en las retransmisiones (D)', 'Tu logo en esta web (desde la D)']],
    ['bolt', 'La acción del partido', 'E · F', ['Das nombre a la acción del partido', 'En División de Honor Plata o Primera Nacional (E)', 'En la Liga Guerreras Iberdrola (F)']],
    ['shirt', 'En la camiseta', 'G · H', ['Tu marca en la camiseta toda la temporada', 'En División de Honor Plata o Primera Nacional (G)', 'En la Liga Guerreras Iberdrola (H)']],
    ['flag', 'El equipo lleva tu nombre', 'I · J · K', ['Juvenil femenino o juvenil masculino (I)', 'División de Honor Plata femenina (J)', 'Primera Nacional masculina (K)']],
];
foreach ($vpt as $v) {
    echo '<div class="cd hv"><div class="vpt-h"><span class="si big">' . soliss_icon($v[0], 22) . '</span><span class="bd o" data-no-translation>' . esc_html($v[2]) . '</span></div><h3>' . esc_html($v[1]) . '</h3><ul class="lst">';
    foreach ($v[3] as $li) echo '<li>' . esc_html($li) . '</li>';
    echo '</ul></div>';
}
?><div class="ban vpt-c"><h3>¿Hablamos?</h3><p>Te contamos cada categoría sin compromiso y buscamos la que mejor encaja con tu empresa.</p><a class="btn g1" href="mailto:<?php echo esc_attr(soliss_email()); ?>?subject=Quiero%20patrocinar%20al%20club">Hazte patrocinador</a></div></div>

<details class="cd vpt-d"><summary>Qué incluye cada categoría</summary><div class="tw"><table class="std vpt-t"><thead><tr><th>Ventaja</th><?php foreach (range('A', 'K') as $k) echo '<th data-no-translation>' . $k . '</th>'; ?></tr></thead><tbody><?php
$filas = [
    ['Empresa socio protectora y carnets de socio', 'A', 'K'], ['Presencia en redes sociales', 'B', 'K'], ['Lona publicitaria en el pabellón', 'C', 'K'],
    ['Presencia en las retransmisiones', 'D', 'K'], ['Logo en la web oficial', 'D', 'K'],
    ['Acción del partido · División de Honor Plata o Primera Nacional', 'E', 'E'], ['Acción del partido · Liga Guerreras Iberdrola', 'F', 'F'],
    ['Camiseta · División de Honor Plata o Primera Nacional', 'G', 'G'], ['Camiseta · Liga Guerreras Iberdrola', 'H', 'H'],
    ['Nombre del equipo juvenil femenino o masculino', 'I', 'I'], ['Nombre del equipo de División de Honor Plata', 'J', 'J'], ['Nombre del equipo de Primera Nacional', 'K', 'K'],
];
foreach ($filas as $f) {
    echo '<tr><td>' . esc_html($f[0]) . '</td>';
    foreach (range('A', 'K') as $k) echo ($k >= $f[1] && $k <= $f[2]) ? '<td class="si-v"><span aria-hidden="true">✓</span><span class="sr">Sí</span></td>' : '<td></td>';
    echo '</tr>';
}
?></tbody></table></div></details>

<div class="gr tres pasos"><?php
$ps = [['1', 'Escríbenos o llámanos', 'Cuéntanos quién eres y qué te gustaría.'], ['2', 'Elegimos la categoría', 'Te enviamos el dosier y resolvemos tus dudas.'], ['3', 'Tu marca, con las Espartanas', 'Preparamos tu logo para la pista, la camiseta o las retransmisiones.']];
foreach ($ps as $s) echo '<div class="cd"><div class="num">' . $s[0] . '</div><h4>' . esc_html($s[1]) . '</h4><p class="mu">' . esc_html($s[2]) . '</p></div>'; ?></div></div></section>

<section class="alt"><div class="w"><h2>Un club con raíces y con alcance</h2>
<div class="gr" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr));margin-top:20px"><?php
$im = [['+300', 'deportistas en 14 equipos'], ['2007', 'año de fundación'], ['3', 'equipos nacionales'], ['2026', 'ascenso a la Liga Guerreras Iberdrola']];
foreach ($im as $x) echo '<div class="cd" style="text-align:center"><div class="f" style="font-size:1.8rem;color:var(--rd)">' . esc_html($x[0]) . '</div><small class="mu">' . esc_html($x[1]) . '</small></div>'; ?></div>
<p class="mu" style="margin-top:16px;font-size:.9rem">Los partidos y logros del club tienen eco en medios escritos y digitales como Lanza o La Tribuna de Ciudad Real. Las propuestas de patrocinio, desde socio protector hasta el nombre de un equipo, están en el dosier.</p></div></section></div>
<?php get_footer(); ?>
