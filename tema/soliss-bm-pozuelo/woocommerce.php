<?php
/* Plantilla para todas las páginas de WooCommerce (tienda, producto, categorías). */
get_header();
?>
<div class="pg on" id="p-tienda"><div class="pgh<?php echo is_shop() ? '' : ' baja'; ?>"><div class="w"><div class="crumb"><a data-p="home" href="<?php echo esc_url(home_url('/')); ?>">Inicio</a> / <a data-p="tienda" href="<?php echo esc_url(soliss_route('tienda')); ?>">Tienda</a></div>
<?php if (is_shop()) : ?><h1>Tienda oficial · Nunca rendirse</h1><p>La ropa con la que compiten las Espartanas, el Limobel y toda la cantera. Temporada 2026/27.</p><?php else : ?><p>Tienda oficial · temporada 2026/27</p><?php endif; ?></div></div>
<section><div class="w woo">
<?php if (is_shop() && !is_search()) : echo soliss_shop_front(); else : ?>
<?php if (is_shop() || is_product_category()) :
    $soliss_cats = get_terms(['taxonomy' => 'product_cat', 'hide_empty' => true, 'exclude' => [get_option('default_product_cat')]]);
    if (!is_wp_error($soliss_cats) && $soliss_cats) : ?>
<div class="row catf" style="margin-bottom:22px"><a class="btn <?php echo is_shop() ? 'p' : 's'; ?> sm" href="<?php echo esc_url(soliss_route('tienda')); ?>">Todo</a><?php foreach ($soliss_cats as $t) echo '<a class="btn ' . (is_product_category($t->slug) ? 'p' : 's') . ' sm" href="' . esc_url(get_term_link($t)) . '">' . esc_html($t->name) . '</a>'; ?></div>
<?php endif; endif; woocommerce_content(); endif; ?></div></section>
<?php if (is_shop()) get_template_part('template-parts/tienda-info'); ?>
</div>
<?php get_footer(); ?>
