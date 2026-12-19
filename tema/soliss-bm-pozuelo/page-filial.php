<?php
get_header();
$rivales = ['BM Sanse', 'Fundación Agustinos Alicante', 'Club Balonmano Alcobendas', 'BM Roquetas Almería Activa', 'ARZ Urus Colegio San Francisco de Asís Mijas', 'Melilla Ciudad del Deporte BM T-Maravilla', 'Caserío Ciudad Real', 'C.D. Urci Almería', 'Club BM Estudiantes', 'Balonmano Casa Álvarez Ciudad Imperial', 'BM Montequinto Ciudad de Dos Hermanas', 'Deza CBM', 'Asociación Abaranera'];
?>
<div class="pg on" id="p-eq" data-team="filial">
<?php soliss_team_head('filial', 'Segundo equipo femenino nacional del club, en División de Honor Plata. Permite a las jugadoras jóvenes competir a gran nivel antes de dar el salto al primer equipo.'); ?>
<section class="tabsec"><?php soliss_team_tabs('filial'); ?></section>
<section><div class="w"><div class="two" style="align-items:center"><div><div class="ey">División de Honor Plata femenina</div><h2>Ayto. Carrión · BM Pozuelo</h2>
<p class="mu" style="margin-bottom:14px">El segundo equipo femenino nacional del club compite como Ayto. Carrión – BM Pozuelo (Carrión-Pozuelo) en la División de Honor Plata Femenina, grupo D, con 17 jugadoras en la temporada 2026/27. El club ascendió a División de Honor Plata en 2016, la primera vez que jugaba en una liga de categoría nacional.</p>
<div class="gr" style="grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px;margin-top:18px"><div class="cd" style="padding:16px"><small class="mu">Competición</small><br><b>División de Honor Plata</b></div><div class="cd" style="padding:16px"><small class="mu">Componentes</small><br><b>17 jugadoras</b></div><div class="cd" style="padding:16px"><small class="mu">Subsede</small><br><b>Pabellón de Carrión</b></div></div>
<div class="row" style="margin-top:24px"><a class="btn s sm" href="https://maps.app.goo.gl/MARinXKa8aajhELn6" target="_blank" rel="noopener"> Cómo llegar</a><a class="btn s sm" href="<?php echo esc_url(soliss_route('calendario')); ?>" data-p="calendario">Ver calendario</a></div></div>
<div><?php echo soliss_photo('equipo-filial', 'El Ayto. Carrión · BM Pozuelo saluda a la grada', '16/10'); ?></div></div></div></section>
<?php if (soliss_rf_enabled('dhp')) : $c_next = soliss_next_matches(3, 'dhp'); $c_st = soliss_standings('dhp'); ?>
<section class="alt"><div class="w"><div class="sec-h"><div><div class="ey">División de Honor Plata femenina</div><h2>Próximos partidos</h2></div><a class="lk" href="<?php echo esc_url(soliss_rf_url('clasificacion', false, 'dhp')); ?>" target="_blank" rel="noopener">Calendario oficial en la RFEBM</a></div>
<div class="fxs"><?php if ($c_next) { foreach ($c_next as $m) echo soliss_fixture($m, false, 'dhp'); } else { echo '<div class="cd"><p class="mu">Consulta el calendario oficial en la RFEBM.</p></div>'; } ?></div></div></section>
<?php if ($c_st) : ?><section><div class="w"><div class="ey">División de Honor Plata femenina</div><h2>Clasificación</h2><?php echo soliss_standings_html($c_st); ?></div></section><?php endif; ?>
<?php endif; ?>
<?php
$pl = soliss_data('plantilla-filial');
$jug = isset($pl['jugadores']) ? $pl['jugadores'] : [];
$stf = isset($pl['staff']) ? $pl['staff'] : [];
if ($jug || $stf) : ?>
<section class="alt"><div class="w"><h2>Jugadoras y cuerpo técnico</h2>
<?php if ($jug) : ?><div class="gr plg"><?php foreach ($jug as $p) echo soliss_player_card($p); ?></div><?php endif; ?>
<?php if ($stf) : ?><h3 class="h3">Cuerpo técnico</h3><div class="gr plg"><?php foreach ($stf as $s) echo soliss_staff_card($s); ?></div><?php endif; ?></div></section>
<?php endif; ?>
<section class="alt"><div class="w"><h2>La temporada, cartel a cartel</h2><p class="lead">Los carteles oficiales de cada partido, con sus protagonistas. Púlsalos para verlos en grande.</p>
<?php echo soliss_carteles([['dhp-9', 'Jornada 9 · Abaranera, en Carrión'], ['dhp-8', 'Jornada 8 · En Montequinto'], ['dhp-7', 'Jornada 7 · Alcobendas'], ['dhp-6', 'Jornada 6 · En Córdoba'], ['dhp-renueva', 'Sofía Bocharán renueva']]); ?></div></section>
<section><div class="w"><h2>Calendario y clasificación oficiales</h2><p class="lead">Todos los partidos y resultados del club, en la web de la RFEBM.</p>
<?php if (empty($c_st)) : ?><div class="row" style="margin-bottom:20px"><?php foreach ($rivales as $r) echo '<span class="pill">' . esc_html($r) . '</span>'; ?></div><?php endif; ?>
<a class="btn p" href="https://resultadosbalonmano.isquad.es/club.php?id=836&id_superficie=1" target="_blank" rel="noopener">Calendario y clasificación oficial ↗</a></div></section>
</div>
<?php get_footer(); ?>
