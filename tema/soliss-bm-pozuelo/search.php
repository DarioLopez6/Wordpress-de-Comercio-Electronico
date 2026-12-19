<?php
get_header();
$q = get_search_query();
$res = soliss_search($q);
$found = !empty($res) || have_posts();
?>
<div class="pg on" id="p-buscar"><div class="pgh"><div class="w"><div class="crumb"><a data-p="home" href="<?php echo esc_url(home_url('/')); ?>">Inicio</a> / Buscar</div><h1>Resultados para «<?php echo esc_html($q); ?>»</h1>
<form class="srch" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" style="margin-top:16px"><input type="search" name="s" value="<?php echo esc_attr($q); ?>" placeholder="Buscar en la web…" required><button class="btn p" type="submit">Buscar</button></form></div></div>
<section><div class="w">
<?php if ($res) : ?><div class="sres"><?php foreach ($res as $group => $items) : ?>
<div><h3><?php echo esc_html($group); ?></h3><?php foreach (array_slice($items, 0, 12) as $it) echo '<a class="cd hv tile" href="' . esc_url($it['u']) . '"><div><b>' . esc_html($it['t']) . '</b>' . ($it['x'] && $group !== 'Secciones' ? '<small>' . esc_html($it['x']) . '</small>' : '') . '</div></a>'; ?></div>
<?php endforeach; ?></div><?php endif; ?>
<?php if (have_posts()) : ?>
<h3 style="margin:34px 0 14px;font-size:1.1rem">Noticias</h3>
<div class="gr" style="grid-template-columns:repeat(auto-fit,minmax(300px,1fr))"><?php $soliss_i = 0; while (have_posts()) { the_post(); get_template_part('template-parts/news-card', null, ['i' => $soliss_i++]); } ?></div>
<?php $soliss_links = paginate_links(['type' => 'array', 'prev_text' => '←', 'next_text' => '→']); if ($soliss_links) echo '<div class="pag">' . implode('', $soliss_links) . '</div>'; ?>
<?php endif; ?>
<?php if (!$found) : ?>
<div class="cd" style="text-align:center"><h3 style="margin-bottom:8px">No hemos encontrado nada</h3><p class="mu">Prueba con otra palabra, por ejemplo el nombre de una jugadora, «calendario», «tienda» o «socios».</p></div>
<?php endif; ?>
</div></section></div>
<?php get_footer(); ?>
