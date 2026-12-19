<?php
get_header();
$alta = soliss_opt('cluber_socio', SOLISS_CLUBER_SOCIOS);
$asis = soliss_opt('cluber_asistencia', SOLISS_CLUBER);
?>
<div class="pg on" id="p-socios"><div class="pgh"><div class="w"><div class="crumb"><a href="<?php echo esc_url(soliss_route('home')); ?>" data-p="home">Inicio</a> / Socios</div><h1>Hazte socio</h1><p>Tu apoyo permite que un club de cantera compita en la élite del balonmano español.</p><div class="row" style="margin-top:20px"><a class="btn p" href="<?php echo esc_url($alta); ?>" target="_blank" rel="noopener">Hazme socio · Cluber</a><a class="btn s" href="<?php echo esc_url($asis); ?>" target="_blank" rel="noopener">Confirmar asistencia</a></div></div></div>

<section><div class="w"><h2>Ventajas de ser socio</h2><div class="gr six" id="vs">
<?php
$vs = [
    ['ticket', 'Prioridad en las entradas', 'Antes que el público general.'],
    ['check', 'Confirma tu asistencia', 'Hasta las 00:00 h del día del partido.'],
    ['tag', 'Precios de socio', 'Más baratos en toda la tienda.'],
    ['case', 'Club de empresas', 'Ventajas en empresas colaboradoras.'],
    ['card', 'Tu carnet, en Cluber', 'Tu cuota y tu carnet, siempre a mano.'],
    ['heart', 'Apoyas la cantera', 'Equipos de base y escuelas.'],
];
foreach ($vs as $v) echo '<div class="cd hv vt"><span class="si big">' . soliss_icon($v[0], 23) . '</span><h3>' . esc_html($v[1]) . '</h3><p class="mu">' . esc_html($v[2]) . '</p></div>'; ?></div></div></section>

<?php $cuotas = soliss_data('cuotas'); if ($cuotas) : ?>
<section class="alt" id="cuotas"><div class="w"><div class="cuo"><?php if (soliss_photo_url('cartel-socios')) : ?><a class="cuo-c" href="<?php echo esc_url(soliss_photo_url('cartel-socios')); ?>" data-zoom="Campaña de socios 2026/27: «La historia se viste de rojo»"><img src="<?php echo esc_url(soliss_photo_url('cartel-socios')); ?>" alt="Campaña de socios 2026/27: «La historia se viste de rojo»" loading="lazy"></a><?php endif; ?>
<div><div class="ey">Temporada 2026/27</div><h2>La historia se viste de rojo</h2><p class="lead">Una cuota por temporada y todo lo que pasa en Las Espartanas es un poco más tuyo.</p>
<div class="gr tres cuo-g"><?php foreach ($cuotas['cuotas'] as $q) echo '<div class="cd cuo-p' . (!empty($q['destacada']) ? ' top' : '') . '"><span>' . esc_html($q['nombre']) . '</span><b data-no-translation>' . esc_html(soliss_euros($q['precio'])) . '</b><small class="mu">' . esc_html($q['nota']) . '</small></div>'; ?></div>
<div class="row" style="margin-top:22px"><a class="btn p" href="<?php echo esc_url($alta); ?>" target="_blank" rel="noopener">Hazme socio · Cluber</a></div>
<p class="mu cuo-n"><?php echo esc_html($cuotas['aviso']); ?></p></div></div></div></section>
<?php endif; ?>

<section><div class="w"><h2>Cómo hacerte socio</h2><div class="gr six" id="pa">
<?php
$pa = [['1', 'Pulsa «Hazme socio»', 'Te llevamos a Cluber, la plataforma con la que el club gestiona a sus socios.'], ['2', 'Rellena tus datos', 'Nombre, apellidos, teléfono y cuota. Solo personas mayores de edad.'], ['3', 'Disfruta de las ventajas', 'Entradas, asistencia y precios de socio.']];
foreach ($pa as $s) echo '<div class="cd"><div class="num">' . $s[0] . '</div><h4>' . esc_html($s[1]) . '</h4><p class="mu">' . esc_html($s[2]) . '</p></div>'; ?></div></div></section>

<section class="alt"><div class="w"><div class="two top"><div><h2>Dudas habituales</h2><div id="fq">
<?php
$fq = [
    ['¿Puede ser socio un menor de edad?', 'Por ahora solo se admiten socios mayores de edad.'],
    ['¿Cómo pago la cuota?', 'El pago se realiza a través de Cluber, de forma segura.'],
    ['¿Cómo me doy de baja?', 'La baja se gestiona también desde Cluber.'],
    ['¿Cómo confirmo mi asistencia a un partido?', 'Desde Cluber, hasta las 00:00 h del día del partido. Si no puedes ir, avísalo ahí y tu localidad quedará libre.'],
    ['¿Qué ventajas tengo en la tienda?', 'Todos los productos oficiales tienen un precio de socio más bajo que el precio general.'],
];
foreach ($fq as $q) echo '<details class="cd fq"><summary>' . esc_html($q[0]) . '</summary><p class="mu">' . esc_html($q[1]) . '</p></details>'; ?></div></div>
<div class="gr">
<div class="ban"><h3>¿Listo para unirte?</h3><p>Te llevamos a Cluber para completar el alta de forma segura.</p><a class="btn g1" href="<?php echo esc_url($alta); ?>" target="_blank" rel="noopener">Hazme socio</a></div>
<div class="cd rs"><span class="si big"><?php echo soliss_icon('heart', 22); ?></span><div><b>Apoya a la cantera</b><p class="mu">¿No puedes venir al pabellón? Desde <span data-no-translation><?php echo esc_html(soliss_euros(soliss_apoyo_desde())); ?></span>, con un recuerdo digital.</p><a class="lk" href="<?php echo esc_url(soliss_route('tienda')); ?>#apoyo">Ver los apoyos</a></div></div>
<div class="cd rs"><span class="si big"><?php echo soliss_social_icon('whatsapp', 22); ?></span><div><b>Canal de WhatsApp</b><p class="mu">Las novedades del club, directas a tu móvil.</p><a class="lk" href="<?php echo esc_url(soliss_social()['whatsapp']); ?>" target="_blank" rel="noopener">Unirme al canal</a></div></div></div></div></div></section></div>
<?php get_footer(); ?>
