<?php
get_header();
$soc = soliss_social();
?>
<div class="pg on" id="p-blog"><div class="pgh"><div class="w"><div class="crumb"><a href="<?php echo esc_url(soliss_route('home')); ?>" data-p="home">Inicio</a> / Noticias / Redes y blog</div><h1>La marea en redes</h1><p>El día a día del club en Instagram, YouTube, X y Facebook: detrás de las cámaras, vestuario, retransmisiones y minuto a minuto.</p></div></div>
<section><div class="w"><?php echo soliss_social_tiles(); ?></div></section>
<?php $soliss_vid = soliss_youtube_embed(soliss_opt('video', 'https://youtu.be/_J_pu7aerg4')); if ($soliss_vid) : ?>
<section class="alt"><div class="w"><div class="vidw"><div><div class="ey">YouTube</div><h2>Vídeo destacado</h2><p class="mu">Partidos, resúmenes y momentos del club en nuestro canal.</p><?php if (!empty($soc['youtube'])) : ?><a class="btn s" href="<?php echo esc_url($soc['youtube']); ?>" target="_blank" rel="noopener"><?php echo soliss_social_icon('youtube', 18); ?> Ver el canal</a><?php endif; ?></div>
<?php echo $soliss_vid; ?></div>
<?php echo soliss_videos_html(); ?></div></section>
<?php endif; ?>
<section><div class="w"><h2>Momentos del club en redes</h2>
<?php while (have_posts()) : the_post(); ?>
<?php if (trim(get_the_content()) !== '') : ?>
<div class="entry"><?php the_content(); ?></div>
<?php else : ?>
<div class="gr feed">
<?php
$momentos = [
    ['noticia-primera-victoria', 'instagram', 'Primera victoria en la Liga Guerreras Iberdrola'],
    ['posado-risas', 'instagram', 'Detrás de las cámaras del posado 2026/27'],
    ['noticia-paseo-campeonas', 'youtube', 'El paseo de las campeonas por Pozuelo', '9-32piS1JgU'],
    ['equipo-masc', 'instagram', 'El Limobel gana el derbi en el Quijote Arena'],
    ['posado-porteras', 'instagram', 'Nuestras porteras, en el posado oficial'],
    ['club-hospital', 'facebook', 'Visita navideña al Hospital General de Ciudad Real'],
    ['noticia-spartan-presentacion', 'youtube', 'Presentación de la VI Spartan Handball Cup', '5ovvJqux8XE'],
    ['posado-balon', 'instagram', 'Posado oficial 2026/27'],
    ['noticia-fiesta-ascenso', 'youtube', 'La fiesta del ascenso, en el auditorio', '5fNxJvfp7gQ'],
];
foreach ($momentos as $m) {
    $u = soliss_photo_url($m[0]);
    $yt = isset($m[3]) ? $m[3] : '';
    $link = $yt ? 'https://youtu.be/' . $yt : (!empty($soc[$m[1]]) ? $soc[$m[1]] : '');
    $tag = $link ? 'a' : 'div';
    echo '<' . $tag . ' class="fd"' . ($link ? ' href="' . esc_url($link) . '" target="_blank" rel="noopener"' : '') . ($yt ? ' data-yt="' . esc_attr($yt) . '"' : '') . '><div class="fd-i" style="background-image:url(\'' . esc_url_raw($u) . '\')"><span class="si big">' . soliss_social_icon($m[1], 18) . '</span></div><p>' . esc_html($m[2]) . '</p><small>Ver en ' . esc_html(soliss_social_label($m[1])) . '</small></' . $tag . '>';
}
?></div>
<?php endif; ?>
<?php endwhile; ?>
</div></section></div>
<?php get_footer(); ?>
