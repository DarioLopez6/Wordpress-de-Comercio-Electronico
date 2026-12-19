<?php
/* Tarjeta de noticia. Uso: get_template_part('template-parts/news-card', null, ['i' => 0]); */
$i = $args['i'] ?? 0;
$cats = get_the_category();
$label = $cats ? $cats[0]->name : 'Noticias';
$cover = soliss_cover($i, 'medium_large');
$text = soliss_resumen(soliss_entradilla(), 120);
?>
<a class="cd nw hv" href="<?php the_permalink(); ?>">
<div class="nt<?php echo $cover['has'] ? '' : ' sin'; ?>"<?php echo $cover['style'] ? ' style="' . esc_attr($cover['style']) . '"' : ''; ?>><span class="bd"><?php echo esc_html($label); ?></span><?php if (!empty($cover['score'])) : ?><strong class="nt-m"><?php echo esc_html($cover['score']); ?></strong><?php endif; ?></div>
<div class="nb"><small class="mu nmeta"><span><?php echo esc_html(get_the_date()); ?></span><?php echo soliss_like_chip(get_the_ID()); ?></small><h3><?php the_title(); ?></h3><p class="mu" style="font-size:.86rem" data-no-translation><?php echo esc_html($text); ?></p><b style="color:var(--rd);font-size:.82rem">Leer más →</b></div>
</a>
