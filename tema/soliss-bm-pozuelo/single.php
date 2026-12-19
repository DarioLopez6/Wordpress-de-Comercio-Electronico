<?php get_header(); while (have_posts()) : the_post();
$cats = get_the_category();
$label = $cats ? $cats[0]->name : 'Noticias';
$cover = soliss_cover(get_the_ID(), 'large');
$news_page_id = (int) get_option('page_for_posts');
$news_url = $news_page_id ? get_permalink($news_page_id) : home_url('/');
?>
<div class="pg on" id="p-articulo"><div class="pgh"><div class="w"><div class="crumb"><a data-p="home" href="<?php echo esc_url(home_url('/')); ?>">Inicio</a> / <a data-p="noticias" href="<?php echo esc_url($news_url); ?>">Noticias</a> / Artículo</div><span class="bd o"><?php echo esc_html($label); ?></span><h1 style="font-size:clamp(1.6rem,3.4vw,2.4rem)"><?php the_title(); ?></h1><small class="mu"><?php echo esc_html(get_the_date()); ?></small></div></div>
<section><div class="w art"><div>
<?php if ($cover['has']) : ?><div class="nt art-f" style="<?php echo esc_attr($cover['style']); ?>"></div><?php endif; ?>
<div class="entry"><?php the_content(); ?></div>
<?php echo soliss_share_html(get_the_ID()); ?>
<div class="row" style="margin-top:28px"><a class="btn s" data-p="noticias" href="<?php echo esc_url($news_url); ?>">← Volver a noticias</a></div></div>
<aside><h3>Más noticias</h3><?php
$mas = new WP_Query(['posts_per_page' => 4, 'post__not_in' => [get_the_ID()], 'ignore_sticky_posts' => true, 'no_found_rows' => true]);
while ($mas->have_posts()) : $mas->the_post(); ?><a class="cd hv" href="<?php the_permalink(); ?>"><small class="mu nmeta"><span><?php echo esc_html(get_the_date()); ?></span><?php echo soliss_like_chip(get_the_ID()); ?></small><b><?php the_title(); ?></b></a><?php endwhile; wp_reset_postdata(); ?></aside></div></section></div>
<?php endwhile; get_footer(); ?>
