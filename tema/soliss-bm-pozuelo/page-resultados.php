<?php
get_header();
$st = soliss_standings();
$all = soliss_matches();
$played = [];
foreach ($all as $m) { if ($m['estado'] === 'Finalizado') $played[$m['jornada']][] = $m; }
krsort($played);
?>
<div class="pg on" id="p-resultados"><div class="pgh"><div class="w"><div class="crumb"><a href="<?php echo esc_url(soliss_route('home')); ?>" data-p="home">Inicio</a> / Calendario / Resultados</div><h1>Competición y resultados</h1><p>Clasificación y resultados oficiales de la Liga Guerreras Iberdrola 2026/27, actualizados automáticamente con los datos de la RFEBM.</p></div></div>
<section><div class="w">
<div class="sec-h"><div><div class="ey">Liga Guerreras Iberdrola</div><h2>Clasificación</h2></div><a class="lk" href="<?php echo esc_url(soliss_rf_url('clasificacion')); ?>" target="_blank" rel="noopener">Ver en la RFEBM</a></div>
<?php
if ($st) echo soliss_standings_html($st);
else echo soliss_rf_iframe('clasificacion', 'Clasificación oficial de la Liga Guerreras Iberdrola');
?>
<p class="mu" style="font-size:.78rem;margin-top:10px">PT: puntos · PJ: jugados · PG: ganados · PE: empatados · PP: perdidos · GF: goles a favor · GC: goles en contra · DIF: diferencia.</p>

<div class="sec-h" style="margin-top:46px"><div><div class="ey">Liga Guerreras Iberdrola</div><h2>Máximas goleadoras</h2></div><a class="lk" href="<?php echo esc_url(soliss_rf_url('estadisticas')); ?>" target="_blank" rel="noopener">Ver todas en la RFEBM</a></div>
<?php
$gol = soliss_scorers();
if ($gol) {
    echo soliss_scorers_html($gol, 15);
    if (count($gol) > 15) echo '<details class="cd jr" style="margin-top:12px;padding:14px 20px"><summary style="cursor:pointer;font-weight:800">Ver más goleadoras</summary><div style="margin-top:12px">' . soliss_scorers_html(array_slice($gol, 15), 60) . '</div></details>';
} else {
    echo soliss_rf_embed('estadisticas', ['goleadores'], 'Máximas goleadoras de la Liga Guerreras Iberdrola');
}
?>
<div class="sec-h" style="margin-top:46px"><div><h2>Resultados</h2></div></div>
<?php if ($played) : $n = 0; foreach ($played as $j => $ms) : $n++; ?>
<details class="cd jr"<?php echo $n === 1 ? ' open' : ''; ?> style="margin-bottom:10px;padding:14px 20px"><summary style="cursor:pointer;font-weight:800">Jornada <?php echo (int) $j; ?></summary>
<div class="tw" style="margin-top:12px"><table class="std"><tbody>
<?php foreach ($ms as $m) : $us = soliss_is_us($m['local']) || soliss_is_us($m['visitante']); ?>
<tr<?php echo $us ? ' class="us"' : ''; ?>><td class="tmn"><span class="rcw"><?php echo soliss_crest($m['local']); ?></span><?php echo esc_html(soliss_team_name($m['local'])); ?></td><td style="text-align:center"><b><?php echo esc_html(soliss_score_text($m)); ?></b></td><td class="tmn"><span class="rcw"><?php echo soliss_crest($m['visitante']); ?></span><?php echo esc_html(soliss_team_name($m['visitante'])); ?></td><td class="mu" style="font-size:.8rem"><?php echo esc_html(soliss_date_label($m['ts'])); ?></td></tr>
<?php endforeach; ?></tbody></table></div></details>
<?php endforeach; else : ?>
<?php echo soliss_rf_iframe('competicion', 'Resultados oficiales de la Liga Guerreras Iberdrola'); ?>
<?php endif; ?>

<h3 style="margin:40px 0 16px;font-size:1.2rem">Clasificaciones y calendarios oficiales</h3>
<div class="gr" style="grid-template-columns:repeat(auto-fit,minmax(260px,1fr))">
<a class="cd hv tile" href="<?php echo esc_url(soliss_rf_url('competicion')); ?>" target="_blank" rel="noopener"><div><b>Liga Guerreras Iberdrola</b><small>Resultados oficiales ↗</small></div></a>
<a class="cd hv tile" href="https://resultadosbalonmano.isquad.es/club.php?id=836&id_superficie=1" target="_blank" rel="noopener"><div><b>Limobel BM Pozuelo · Primera Nacional</b><small>Clasificación y calendario ↗</small></div></a>
<a class="cd hv tile" href="https://resultadosbalonmano.isquad.es/club.php?id=836&id_superficie=1" target="_blank" rel="noopener"><div><b>Ayto. Carrión – BM Pozuelo · Plata femenina</b><small>Clasificación y calendario ↗</small></div></a>
<a class="cd hv tile" href="https://resultadosbalonmano.isquad.es/club.php?id=836&id_superficie=1" target="_blank" rel="noopener"><div><b>Todos los equipos del club</b><small>Cantera y categorías regionales ↗</small></div></a></div>
</div></section></div>
<?php get_footer(); ?>
