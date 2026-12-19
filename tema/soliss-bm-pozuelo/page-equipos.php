<?php get_header(); ?>
<div class="pg on" id="p-equipos"><div class="pgh"><div class="w"><div class="crumb"><a href="<?php echo esc_url(soliss_route('home')); ?>" data-p="home">Inicio</a> / Equipos</div><h1>Nuestros equipos</h1><p>Tres equipos nacionales —dos femeninos y uno masculino—, equipos regionales y una cantera que suma más de 300 deportistas en 14 equipos.</p></div></div>
<section><div class="w"><div class="gr eqs" id="ge">
<?php foreach (soliss_teams() as $k => $m) : ?>
<a class="cd hv" href="<?php echo esc_url(soliss_route($k)); ?>" data-p="<?php echo esc_attr($k); ?>"><?php echo soliss_photo($k === 'primera' ? 'posado-equipo' : 'equipo-' . $k, 'Foto del equipo: ' . $m['t'], '16/9', $k === 'primera' ? 'object-position:center 14%' : ''); ?><span class="bd o" style="margin:14px 0 8px;display:inline-block"><?php echo esc_html($m['b']); ?></span><h3 style="font-size:1.05rem;margin-bottom:6px"><?php echo esc_html($m['t']); ?></h3><p class="mu" style="font-size:.86rem;margin-bottom:12px"><?php echo esc_html($m['l']); ?></p><b style="color:var(--rd);font-size:.82rem">Ver equipo →</b></a>
<?php endforeach; ?></div></div></section></div>
<?php get_footer(); ?>
