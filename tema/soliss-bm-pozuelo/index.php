<?php get_header(); while (have_posts()) : the_post(); ?>
<div class="pg on"><div class="pgh"><div class="w"><div class="crumb"><a data-p="home" href="<?php echo esc_url(home_url('/')); ?>">Inicio</a> / <?php the_title(); ?></div><h1><?php the_title(); ?></h1></div></div>
<section><div class="w arh"><div class="entry"><?php the_content(); ?></div></div></section></div>
<?php endwhile; get_footer(); ?>
