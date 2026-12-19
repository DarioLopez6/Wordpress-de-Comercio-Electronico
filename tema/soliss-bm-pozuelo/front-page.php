<?php
get_header();
$nm = soliss_next_match();
$soc = soliss_social();
/* Fondo con foto de una tarjeta; sin foto, la clase «sin» pinta el fondo del club con el escudo */
function soliss_bgimg($slug) {
    $u = soliss_photo_url($slug);
    return $u ? ' style="background-image:linear-gradient(180deg,rgba(21,9,11,.05) 30%,rgba(21,9,11,.82)),url(\'' . esc_url_raw($u) . '\')"' : '';
}
?>
<div class="pg on" id="p-home">
<section class="hero<?php echo $nm ? '' : ' solo'; ?>"><div class="w"><div class="hero-tag"><span class="bd">Liga Guerreras Iberdrola 2026/27</span><h1>Orgullo espartano, <em>nunca rendirse</em></h1></div></div></section>

<?php if ($nm) : ?><div class="w sbw"><?php echo soliss_next_card($nm); ?></div><?php endif; ?>

<div class="tk"><span class="l">Últimos resultados</span><div style="overflow:hidden"><div class="tt" id="tt">
<?php
$res = soliss_our_results(6);
for ($r = 0; $r < 2; $r++) {
    foreach ($res as $m) {
        echo '<span' . ($r ? ' aria-hidden="true"' : '') . '>Jornada ' . (int) $m['jornada'] . ': ' . esc_html(soliss_team_name($m['local'])) . ' ' . (int) $m['gl'] . ' – ' . (int) $m['gv'] . ' ' . esc_html(soliss_team_name($m['visitante'])) . '</span>';
    }
    echo '<span' . ($r ? ' aria-hidden="true"' : '') . '>Ascenso a la Liga Guerreras Iberdrola · 2026</span>';
}
?></div></div></div>

<section><div class="w"><div class="gr pcs tres">
<a class="pcard" href="<?php echo esc_url(soliss_route('primera')); ?>" data-p="primera"<?php echo soliss_bgimg('posado-equipo'); ?>><span>Plantilla 2026/27</span><b>Primer equipo</b><i>Conoce a las Espartanas</i></a>
<a class="pcard" href="<?php echo esc_url(soliss_route('calendario')); ?>" data-p="calendario"<?php echo soliss_bgimg('partido-espartanas'); ?>><span>Partidos y eventos</span><b>Calendario</b><i>Todos los equipos del club</i></a>
<a class="pcard" href="<?php echo esc_url(soliss_route('tienda')); ?>" data-p="tienda" style="background-image:linear-gradient(180deg,rgba(21,9,11,0) 48%,rgba(21,9,11,.9) 90%),url('<?php echo soliss_img('tienda/iberdrola-roja-detras.jpg'); ?>');background-position:center,center 18%"><span>Productos oficiales</span><b>Tienda</b><i>Nunca rendirse</i></a>
</div></div></section>

<section class="alt"><div class="w"><div class="sec-h"><div><div class="ey">Temporada 2026/27</div><h2>Próximos partidos</h2></div><a href="<?php echo esc_url(soliss_route('calendario')); ?>" class="lk" data-p="calendario">Ver calendario completo</a></div>
<div class="fxs"><?php
$next = soliss_next_matches(4);
if ($next) {
    foreach ($next as $m) echo soliss_fixture($m, false);
} else {
    echo '<div class="cd"><p class="mu">Los próximos partidos aparecerán aquí en cuanto los publique la RFEBM. Mientras tanto, consulta el <a class="lk" href="' . esc_url(soliss_route('calendario')) . '">calendario</a>.</p></div>';
}
?></div></div></section>

<section><div class="w"><div class="sec-h"><div><h2>Últimas noticias</h2></div><a href="<?php echo esc_url(soliss_route('noticias')); ?>" class="lk" data-p="noticias">Todas las noticias</a></div><div class="gr" id="hn" style="grid-template-columns:repeat(auto-fit,minmax(290px,1fr))"><?php
$soliss_latest = new WP_Query(['posts_per_page' => 3, 'ignore_sticky_posts' => true]);
$soliss_i = 0;
while ($soliss_latest->have_posts()) {
    $soliss_latest->the_post();
    get_template_part('template-parts/news-card', null, ['i' => $soliss_i++]);
}
wp_reset_postdata();
?></div></div></section>

<?php $soliss_ag = soliss_agenda_html(4); if ($soliss_ag) : ?>
<section class="alt"><div class="w"><div class="sec-h"><div><h2>Agenda</h2></div><a href="<?php echo esc_url(soliss_route('calendario')); ?>" class="lk" data-p="calendario">Ver el calendario</a></div><?php echo $soliss_ag; ?></div></section>
<?php endif; ?>

<section><div class="w"><div class="sec-h"><div><h2>Nuestros equipos</h2></div><a href="<?php echo esc_url(soliss_route('equipos')); ?>" class="lk" data-p="equipos">Ver todos</a></div><div class="gr pcs cinco" id="he">
<?php
$slugs = ['masc' => 'equipo-masc', 'filial' => 'equipo-filial', 'reg' => 'equipo-reg', 'cantera' => 'equipo-cantera'];
$caras = array_values(array_filter(soliss_data('jugadoras'), function ($p) { return !empty($p['foto']); }));
foreach (soliss_teams() as $k => $m) :
    $bg = isset($slugs[$k]) ? soliss_bgimg($slugs[$k]) : '';
    $sq = '';
    if ($k === 'primera' && count($caras) >= 12) {
        foreach ([1, 6, 11] as $ci) $sq .= '<img src="' . soliss_img('plantilla/' . $caras[$ci]['foto']) . '" alt="" loading="lazy">';
        $sq = '<div class="sq" aria-hidden="true">' . $sq . '</div>';
    }
?>
<a class="pcard sm<?php echo $sq ? ' squad' : ($bg ? '' : ' sin'); ?>" href="<?php echo esc_url(soliss_route($k)); ?>" data-p="<?php echo esc_attr($k); ?>"<?php echo $bg; ?>><?php echo $sq; ?><span><?php echo esc_html($m['b']); ?></span><b><?php echo esc_html($m['t']); ?></b></a>
<?php endforeach; ?></div></div></section>

<section class="alt"><div class="w"><div class="sec-h"><div><h2>Quienes nos apoyan</h2></div><a href="<?php echo esc_url(soliss_route('patro')); ?>" class="lk" data-p="patro">Todos los patrocinadores</a></div>
<?php echo soliss_logo_band(array_values(array_filter(soliss_sponsors(), function ($s) { return !empty($s['logo']); }))); ?></div></section>

<section><div class="w"><div class="sec-h"><div><h2>Síguenos</h2></div><a href="<?php echo esc_url(soliss_route('blog')); ?>" class="lk" data-p="blog">Ver redes</a></div><?php echo soliss_social_tiles(); ?></div></section>
</div>
<?php get_footer(); ?>
