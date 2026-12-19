<?php get_header(); ?>
<div class="pg on" id="p-tienda"><div class="pgh"><div class="w"><div class="crumb"><a href="<?php echo esc_url(soliss_route('home')); ?>" data-p="home">Inicio</a> / Tienda</div><h1>Tienda oficial · Nunca rendirse</h1><p>Productos oficiales del club para la temporada 2026/27.</p></div></div>
<section><div class="w"><div class="cd" style="text-align:center"><p class="mu">La tienda se está preparando. Mientras tanto puedes consultar el <a class="lk" href="<?php echo soliss_doc('catalogo-productos-oficiales-2026-27.pdf'); ?>" target="_blank" rel="noopener">catálogo en PDF</a> o escribirnos a <a class="lk" href="mailto:<?php echo esc_attr(soliss_email()); ?>"><?php echo esc_html(soliss_email()); ?></a>.</p></div></div></section>
<?php get_template_part('template-parts/tienda-info'); ?>
</div>
<?php get_footer(); ?>
