<?php
get_header();
$rivales = ['BM Bolaños', 'Trops Málaga', 'C.D. Agrinova BM Vícar', 'Cajasol Sevilla BM Proin', 'Club Balonmano Cantera Sur', 'HC BM Málaga', 'Pan Moguer', 'Dypre BM Ciudad de Algeciras', 'Fundación Kutxabank CBM', 'BM Montequinto Ciudad de Dos Hermanas', 'ARS Naranjas de Palma del Río', 'Melilla Ciudad del Deporte Balonmano Virgen de la Victoria', 'Caserío de Ciudad Real'];
?>
<div class="pg on" id="p-eq" data-team="masc">
<?php soliss_team_head('masc', 'Primer equipo masculino del club, en Primera Nacional tras su ascenso en 2022. Compite con garra y con derbis provinciales de gran rivalidad.'); ?>
<section class="tabsec"><?php soliss_team_tabs('masc'); ?></section>
<section><div class="w"><div class="two" style="align-items:center"><div><div class="ey">Primera Nacional masculina</div><h2>Limobel BM Pozuelo</h2>
<p class="mu" style="margin-bottom:14px">El equipo masculino ascendió a Primera Nacional en la temporada histórica de 2022, tras ser subcampeón en la fase de ascenso. Cuenta con el apoyo principal de Sistemas Limobel y reúne a 18 jugadores en la temporada 2026/27.</p>
<div class="gr" style="grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px;margin-top:18px"><div class="cd" style="padding:16px"><small class="mu">Competición</small><br><b>Primera Nacional masculina</b></div><div class="cd" style="padding:16px"><small class="mu">Componentes</small><br><b>18 jugadores</b></div></div>
<div class="row" style="margin-top:24px"><a class="btn s" href="<?php echo esc_url(soliss_route('calendario')); ?>" data-p="calendario">Ver calendario</a><a class="btn p" href="<?php echo esc_url(soliss_opt('cluber_entradas', SOLISS_CLUBER_ENTRADAS)); ?>" target="_blank" rel="noopener">Entradas</a></div></div>
<div><?php echo soliss_photo('equipo-masc', 'Limobel BM Pozuelo, tras ganar el derbi en el Quijote Arena', '16/10', 'object-position:center 44%'); ?></div></div></div></section>
<?php if (soliss_rf_enabled('pnm')) : $c_next = soliss_next_matches(3, 'pnm'); $c_st = soliss_standings('pnm'); ?>
<section class="alt"><div class="w"><div class="sec-h"><div><div class="ey">Primera Nacional masculina</div><h2>Próximos partidos</h2></div><a class="lk" href="<?php echo esc_url(soliss_rf_url('clasificacion', false, 'pnm')); ?>" target="_blank" rel="noopener">Calendario oficial en la RFEBM</a></div>
<div class="fxs"><?php if ($c_next) { foreach ($c_next as $m) echo soliss_fixture($m, false, 'pnm'); } else { echo '<div class="cd"><p class="mu">Consulta el calendario oficial en la RFEBM.</p></div>'; } ?></div></div></section>
<?php if ($c_st) : ?><section><div class="w"><div class="ey">Primera Nacional masculina</div><h2>Clasificación</h2><?php echo soliss_standings_html($c_st); ?></div></section><?php endif; ?>
<?php endif; ?>
<?php
$pl = soliss_data('plantilla-masculino');
$jug = isset($pl['jugadores']) ? $pl['jugadores'] : [];
$stf = isset($pl['staff']) ? $pl['staff'] : [];
if ($jug || $stf) : ?>
<section class="alt"><div class="w"><h2>Jugadores y cuerpo técnico</h2>
<?php if ($jug) : ?><div class="gr plg"><?php foreach ($jug as $p) echo soliss_player_card($p); ?></div><?php endif; ?>
<?php if ($stf) : ?><h3 class="h3">Cuerpo técnico</h3><div class="gr plg"><?php foreach ($stf as $s) echo soliss_staff_card($s); ?></div><?php endif; ?></div></section>
<?php endif; ?>
<section class="alt"><div class="w"><h2>La temporada, cartel a cartel</h2><p class="lead">Los carteles oficiales de cada partido, con sus protagonistas. Púlsalos para verlos en grande.</p>
<?php echo soliss_carteles([['pnm-11', 'Jornada 11 · En Palma del Río'], ['pnm-10-final', 'Jornada 10 · 28-27 al Pan Moguer'], ['pnm-10', 'Jornada 10 · Pan Moguer'], ['pnm-9-final', 'Jornada 9 · Victoria en el derbi (26-28)'], ['pnm-9', 'Jornada 9 · Derbi con el Caserío']]); ?></div></section>
<section><div class="w"><h2>Calendario y clasificación oficiales</h2><p class="lead">Todos los partidos y resultados del club, en la web de la RFEBM.</p>
<?php if (empty($c_st)) : ?><div class="row" style="margin-bottom:20px"><?php foreach ($rivales as $r) echo '<span class="pill">' . esc_html($r) . '</span>'; ?></div><?php endif; ?>
<a class="btn p" href="https://resultadosbalonmano.isquad.es/club.php?id=836&id_superficie=1" target="_blank" rel="noopener">Calendario y clasificación oficial ↗</a></div></section>
</div>
<?php get_footer(); ?>
