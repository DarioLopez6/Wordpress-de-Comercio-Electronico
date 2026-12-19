<?php
/* Listado de noticias: página "Noticias" y archivos por categoría. */
$news_page_id = (int) get_option('page_for_posts');
$news_url = $news_page_id ? get_permalink($news_page_id) : home_url('/');
$cats = get_categories(['hide_empty' => false, 'orderby' => 'term_id', 'order' => 'ASC']);
$current_cat = is_category() ? get_queried_object_id() : 0;
?>
<div class="pg on" id="p-noticias"><div class="pgh"><div class="w"><div class="crumb"><a data-p="home" href="<?php echo esc_url(home_url('/')); ?>">Inicio</a> / Noticias</div><h1>Noticias y actualidad</h1><p>Crónicas de los partidos, fichajes, campus, torneos, acuerdos y reconocimientos del club.</p></div></div>
<section><div class="w"><div class="sec-h"><div class="row" id="nf">
<a class="btn <?php echo $current_cat ? 's' : 'p'; ?> sm" href="<?php echo esc_url($news_url); ?>">Todas</a>
<?php foreach ($cats as $c) : ?>
<a class="btn <?php echo ($current_cat == $c->term_id) ? 'p' : 's'; ?> sm" href="<?php echo esc_url(get_category_link($c)); ?>"><?php echo esc_html($c->name); ?></a>
<?php endforeach; ?>
</div>

</div>
<div class="gr" id="nw" style="grid-template-columns:repeat(auto-fit,minmax(300px,1fr))">
<?php
if (have_posts()) {
    $soliss_i = 0;
    while (have_posts()) {
        the_post();
        get_template_part('template-parts/news-card', null, ['i' => $soliss_i++]);
    }
} else {
    echo '<div class="cd"><p class="mu">Todavía no hay noticias publicadas.</p></div>';
}
?>
</div>
<?php $soliss_links = paginate_links(['type' => 'array', 'prev_text' => '←', 'next_text' => '→']); ?>
<?php if ($soliss_links) : ?><div class="pag"><?php echo implode('', $soliss_links); ?></div><?php endif; ?>
</div></section></div>
