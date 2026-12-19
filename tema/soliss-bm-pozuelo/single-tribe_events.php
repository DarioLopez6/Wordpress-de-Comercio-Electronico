<?php
/* Página de un evento del club */
get_header();
while (have_posts()) : the_post();
    $id = get_the_ID();
    $e = soliss_ev($id);
    $img = get_the_post_thumbnail_url($id, 'large');
    $pasado = $e['fin'] < strtotime(current_time('mysql'));
?>
<div class="pg on" id="p-evento"><div class="pgh"><div class="w"><div class="crumb"><a data-p="home" href="<?php echo esc_url(soliss_route('home')); ?>">Inicio</a> / <a data-p="calendario" href="<?php echo esc_url(soliss_route('calendario')); ?>">Calendario</a> / Evento</div><span class="bd o"><?php echo esc_html($e['cat']); ?></span><h1 style="font-size:clamp(1.6rem,3.4vw,2.4rem)"><?php the_title(); ?></h1><p data-no-translation><?php echo esc_html($e['fecha'] . ' · ' . $e['hora']); ?></p></div></div>
<section><div class="w art evt"><div>
<?php if ($img) : ?><div class="nt art-f" style="background:url('<?php echo esc_url($img); ?>') center 22%/cover"></div><?php endif; ?>
<?php if ($pasado) : ?><p class="evt-p">Este evento ya se ha celebrado.</p><?php endif; ?>
<div class="entry"><?php the_content(); ?></div>
<?php echo soliss_share_html($id); ?>
<div class="row" style="margin-top:28px"><a class="btn s" data-p="calendario" href="<?php echo esc_url(soliss_route('calendario')); ?>">← Volver al calendario</a></div></div>
<aside><div class="cd evt-d"><h3>Detalles</h3>
<p><span class="si"><?php echo soliss_icon('cal', 17); ?></span><span><b>Cuándo</b><span data-no-translation><?php echo esc_html($e['fecha']); ?><br><?php echo esc_html($e['hora']); ?></span></span></p>
<?php if ($e['lugar'] !== '') : ?><p><span class="si"><?php echo soliss_icon('pin', 17); ?></span><span><b>Dónde</b><span><?php echo esc_html($e['lugar']); ?></span><?php if ($e['dir']) : ?><span class="mu" data-no-translation><?php echo esc_html($e['dir']); ?></span><?php endif; ?><a class="lk" href="<?php echo esc_url($e['maps']); ?>" target="_blank" rel="noopener">Cómo llegar</a></span></p><?php endif; ?>
<?php if (!$pasado) : ?><a class="btn p" href="<?php echo esc_url(tribe_get_single_ical_link($id)); ?>"><?php echo soliss_icon('cal', 17); ?> Guardar en mi calendario</a><a class="btn s" href="<?php echo esc_url(tribe_get_gcal_link($id)); ?>" target="_blank" rel="noopener">Google Calendar ↗</a><?php endif; ?></div></aside></div></section>
<?php $mas = soliss_agenda_html(4, $id); if ($mas) : ?>
<section class="alt"><div class="w"><h2>Más eventos</h2><?php echo $mas; ?></div></section>
<?php endif; ?>
</div>
<?php endwhile; get_footer(); ?>
