<?php
get_header();
/* nombre, componentes, foto, pie sobre la foto (si es de otra temporada) y lema de la tarjeta cuando aún no hay foto */
$eq = [
    ['Juvenil femenino', 18, 'reg-juvenil-fem', '', ''],
    ['Juvenil masculino', 19, 'reg-juvenil-masc', '', ''],
    ['Cadete femenino', 18, 'reg-cadete-fem', 'Campeonas de España 2015', ''],
    ['Infantil femenino', 20, 'reg-infantil-fem', 'Terceras de España 2023', ''],
    ['Infantil masculino', 21, 'reg-infantil-masc', '', ''],
    ['Territorial masculino', 20, 'reg-territorial-masc', '', 'Nunca rendirse'],
    ['Cadete masculino', 18, 'reg-cadete-masc', '', 'Orgullo espartano'],
];
?>
<div class="pg on" id="p-eq" data-team="reg">
<?php soliss_team_head('reg', 'Los equipos federados que compiten en categorías autonómicas y sirven de puente entre la cantera y los equipos nacionales.'); ?>
<section class="tabsec"><?php soliss_team_tabs('reg'); ?></section>
<section><div class="w"><h2>Territorial, juvenil, cadete e infantil</h2><p class="lead">Siete equipos federados que compiten en categorías autonómicas y mantienen viva la cantera del club.</p>
<div class="gr cats"><?php foreach ($eq as $e) echo '<div class="cd"><div class="cf">' . soliss_photo($e[2], 'Foto: ' . $e[0], '4/3', '', $e[4]) . ($e[3] ? '<span class="cf-p">' . esc_html($e[3]) . '</span>' : '') . '</div><h3 style="font-size:1.02rem;margin:14px 0 4px">' . esc_html($e[0]) . '</h3><small class="mu">' . (int) $e[1] . ' componentes</small></div>'; ?></div></div></section>
<section class="alt"><div class="w"><h2>Equipos registrados en la RFEBM</h2><p class="lead">Algunos equipos compiten con el nombre de las empresas que los apoyan.</p>
<div class="gr" style="grid-template-columns:repeat(auto-fit,minmax(240px,1fr))"><div class="cd"><span class="bd o">Juvenil femenino</span><h4 style="margin-top:10px">Mehr Komfort · BM Pozuelo</h4></div><div class="cd"><span class="bd o">Juvenil masculino</span><h4 style="margin-top:10px">Fisiomar · BM Pozuelo</h4></div><div class="cd"><span class="bd o">Segunda Nacional</span><h4 style="margin-top:10px">Coop. Ntra. Sra. de los Santos · BM Pozuelo</h4></div></div></div></section>
<section><div class="w"><h2>Títulos y logros</h2>
<div class="gr tres">
<?php
$logros = [['2015', 'Campeonas de España Cadete Femenino', 'Sagunto'], ['2017', 'Campeonas de España Juvenil Femenino', 'Zarautz'], ['2021', 'Subcampeonas de España Juvenil Femenino', 'Torrevieja'], ['2022', 'Campeonas de España Juvenil Femenino', 'Valencia'], ['2023', 'Terceras de España Infantil Femenino', 'Lanzarote'], ['2025/26', 'Juvenil femenino: Final Four y tercer puesto regional · Infantil masculino: tercer puesto regional', 'Temporada pasada']];
foreach ($logros as $l) echo '<div class="cd"><span class="bd o">' . esc_html($l[0]) . '</span><h4 style="margin:10px 0 4px;font-size:.98rem">' . esc_html($l[1]) . '</h4><small class="mu">' . esc_html($l[2]) . '</small></div>'; ?></div></div></section>
<section class="alt"><div class="w"><div class="cd" style="text-align:center"><h3>Competiciones autonómicas</h3><p class="mu" style="max-width:620px;margin:0 auto 18px">Los calendarios y clasificaciones de las categorías regionales los publica la Federación Territorial de Castilla-La Mancha. El portal oficial de resultados de la RFEBM recoge las competiciones por federación.</p><a class="btn p" href="https://resultadosbalonmano.isquad.es/club.php?id=836&id_superficie=1" target="_blank" rel="noopener">Resultados oficiales ↗</a></div></div></section>
</div>
<?php get_footer(); ?>
