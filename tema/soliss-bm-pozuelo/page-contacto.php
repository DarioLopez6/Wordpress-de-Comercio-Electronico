<?php
get_header();
$tel = preg_replace('/\s+/', '', soliss_phone());
$maps = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('Pabellón Las Espartanas Pozuelo de Calatrava');
?>
<div class="pg on" id="p-contacto"><div class="pgh"><div class="w"><div class="crumb"><a href="<?php echo esc_url(soliss_route('home')); ?>" data-p="home">Inicio</a> / Contacto</div><h1>Contacto</h1><p>¿Quieres apuntarte a la escuela, patrocinar al club o simplemente saludarnos? Escríbenos o llámanos.</p></div></div>
<section><div class="w"><div class="two top"><div>
<div class="gr dos">
<a class="cd hv rs" href="mailto:<?php echo esc_attr(soliss_email()); ?>"><span class="si big"><?php echo soliss_icon('mail', 21); ?></span><div><b>Correo electrónico</b><p class="mu"><?php echo esc_html(soliss_email()); ?></p></div></a>
<a class="cd hv rs" href="tel:<?php echo esc_attr($tel); ?>"><span class="si big"><?php echo soliss_icon('phone', 20); ?></span><div><b>Teléfono</b><p class="mu"><?php echo esc_html(soliss_phone()); ?></p></div></a></div>
<h3 class="h3">Redes sociales</h3>
<?php echo soliss_social_tiles(); ?>
<h3 class="h3">Dónde estamos</h3>
<div class="gr dos">
<?php echo soliss_photo_url('club-pabellon-espartanas') ? soliss_photo('club-pabellon-espartanas', 'Pabellón Las Espartanas', '16/9') : '<span></span>'; echo soliss_photo_url('club-pabellon-carrion') ? soliss_photo('club-pabellon-carrion', 'Pabellón de Carrión', '16/9') : '<span></span>'; ?>
<div class="cd rs"><span class="si big"><?php echo soliss_icon('pin', 21); ?></span><div><b>Pabellón Las Espartanas</b><p class="mu">Ctra. Ciudad Real-Valdepeñas, s/n, 13179 Pozuelo de Calatrava (Ciudad Real)</p><a class="lk" href="<?php echo esc_url($maps); ?>" target="_blank" rel="noopener">Cómo llegar</a></div></div>
<div class="cd rs"><span class="si big"><?php echo soliss_icon('pin', 21); ?></span><div><b>Pabellón de Carrión de Calatrava</b><p class="mu">Polideportivo Elisa Cendrero Arias. C. Real, 50, 13150 Carrión de Calatrava (Ciudad Real).</p><a class="lk" href="https://maps.app.goo.gl/MARinXKa8aajhELn6" target="_blank" rel="noopener">Cómo llegar</a></div></div></div></div>
<?php while (have_posts()) : the_post(); if (trim(get_the_content()) !== '') : ?>
<div class="cd form"><h3>Escríbenos</h3><div class="entry"><?php the_content(); ?></div></div>
<?php endif; endwhile; ?>
</div></div></section></div>
<?php get_footer(); ?>
