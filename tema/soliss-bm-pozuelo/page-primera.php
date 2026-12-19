<?php
get_header();
$jug = soliss_data('jugadoras');
$staff = soliss_data('staff');
$mov = soliss_data('movimientos');
$st = soliss_standings();
?>
<div class="pg on" id="p-eq" data-team="primera">
<?php soliss_team_head('primera', 'Primer equipo femenino del club y máxima categoría del balonmano español desde 2026. Las Espartanas defienden la #MareaEspartana en la Liga Guerreras Iberdrola.'); ?>
<section class="tabsec"><?php soliss_team_tabs('primera'); ?></section>

<section><div class="w"><div class="two" style="align-items:center"><div>
<div class="ey">Primer equipo</div><h2>Las Espartanas</h2>
<p class="mu" style="margin-bottom:14px">El Soliss BM Pozuelo compite en la Liga Guerreras Iberdrola 2026/27, la máxima categoría del balonmano femenino español. Es el primer equipo femenino de la región en lograrlo.</p>
<div class="gr dos datos">
<div class="cd" style="padding:16px"><small class="mu">Competición</small><br><b>Liga Guerreras Iberdrola</b></div>
<div class="cd" style="padding:16px"><small class="mu">Entrenador</small><br><b>Eusebio Angulo</b></div>
<div class="cd" style="padding:16px"><small class="mu">Pabellón</small><br><b>Las Espartanas (450 personas)</b></div>
<div class="cd" style="padding:16px"><small class="mu">Redes</small><br><b>@bmpozuelocva</b></div></div></div>
<div><?php echo soliss_photo('primera-posado', 'Paula Moya, Andrea Suárez y Martina Hoh, del Soliss BM Pozuelo 2026/27', '4/3'); ?></div></div></div></section>

<section class="alt"><div class="w"><div class="sec-h"><div><div class="ey">Temporada 2026/27</div><h2>Próximos partidos</h2></div><a href="<?php echo esc_url(soliss_route('calendario')); ?>" class="lk" data-p="calendario">Calendario completo</a></div>
<?php
$next = soliss_next_matches(3);
if ($next) { foreach ($next as $m) echo soliss_match_row($m); }
else echo '<div class="cd"><p class="mu">Consulta el calendario oficial para ver los próximos partidos.</p></div>';
?></div></section>

<section><div class="w"><div class="sec-h"><div><h2>Jugadoras 2026/27</h2></div><span class="bd">Entrenador: Eusebio Angulo</span></div>
<div class="row fl" id="fl" style="margin-bottom:22px">
<button class="btn p sm" data-f="todas" onclick="filtrar(this)">Todas</button><button class="btn s sm" data-f="porteras" onclick="filtrar(this)">Porteras</button><button class="btn s sm" data-f="laterales" onclick="filtrar(this)">Laterales</button><button class="btn s sm" data-f="centrales" onclick="filtrar(this)">Centrales</button><button class="btn s sm" data-f="extremos" onclick="filtrar(this)">Extremos</button><button class="btn s sm" data-f="pivotes" onclick="filtrar(this)">Pivotes</button></div>
<div class="gr plg" id="pl"><?php foreach ($jug as $p) echo soliss_player_card($p); ?></div>
<p class="mu" style="font-size:.78rem;margin-top:14px">Pulsa en una jugadora para ver sus datos. Fotografías: @dariavisual.</p></div></section>

<section class="alt"><div class="w"><h2>Cuerpo técnico</h2><div class="gr plg staff"><?php foreach ($staff as $s) echo soliss_staff_card($s); ?></div></div></section>

<section><div class="w"><h2>Altas y bajas</h2>
<div class="gr dos"><div class="cd"><h3> Altas</h3><ul class="lst"><?php foreach ($mov['altas'] as $a) echo '<li><b>' . esc_html($a['nombre']) . '</b> <span class="mu">· ' . esc_html($a['club']) . '</span></li>'; ?></ul></div>
<div class="cd"><h3> Bajas</h3><ul class="lst"><?php foreach ($mov['bajas'] as $a) echo '<li><b>' . esc_html($a['nombre']) . '</b>' . ($a['club'] !== '' ? ' <span class="mu">· ' . esc_html($a['club']) . '</span>' : '') . '</li>'; ?></ul></div></div></div></section>

<section class="alt"><div class="w"><h2>La temporada, cartel a cartel</h2><p class="lead">Los carteles oficiales de cada partido, con sus protagonistas. Púlsalos para verlos en grande.</p>
<?php echo soliss_carteles([['lgi-10', 'Jornada 10 · En Lanzarote'], ['lgi-9', 'Jornada 9 · La primera victoria'], ['lgi-8', 'Jornada 8 · Convocatoria en Elche'], ['lgi-ascenso', 'Ascenso a la Liga Guerreras Iberdrola']]); ?></div></section>

<?php $mis = soliss_our_scorers(10); if ($mis) : ?>
<section><div class="w"><div class="sec-h"><div><div class="ey">Estadísticas oficiales</div><h2>Goleadoras del Soliss</h2></div><a href="<?php echo esc_url(soliss_route('resultados')); ?>" class="lk" data-p="resultados">Ver todas las goleadoras</a></div><?php echo soliss_scorers_html($mis, 10); ?></div></section>
<?php endif; ?>
<section class="alt"><div class="w"><div class="sec-h"><div><div class="ey">Liga Guerreras Iberdrola</div><h2>Clasificación</h2></div><a href="<?php echo esc_url(soliss_route('resultados')); ?>" class="lk" data-p="resultados">Resultados y jornadas</a></div>
<?php
if ($st) echo soliss_standings_html($st);
else echo '<div class="cd"><p class="mu">La clasificación oficial está disponible en la <a class="lk" href="' . esc_url(soliss_route('resultados')) . '">página de resultados</a>.</p></div>';
?></div></section>
</div>
<?php get_footer(); ?>
