</main>

<?php
$soc = soliss_social();
/* Enlaces del pie (1.12.8): lo que más se busca en la web de un club, en tres grupos. «entradas» va a Cluber, en otra pestaña */
$soliss_pie = [
    'El club' => [['club', 'Quiénes somos'], ['noticias', 'Noticias'], ['blog', 'Redes y blog'], ['patro', 'Patrocinadores'], ['contacto', 'Contacto']],
    'Equipos' => [['primera', 'Soliss BM Pozuelo'], ['masc', 'Limobel BM Pozuelo'], ['filial', 'Ayto. Carrión · BM Pozuelo'], ['reg', 'Equipos regionales'], ['cantera', 'Cantera y Escuela']],
    'Afición' => [['calendario', 'Calendario'], ['resultados', 'Resultados y clasificación'], ['entradas', 'Entradas'], ['socios', 'Hazte socio'], ['tienda', 'Tienda oficial']],
];
?>
<footer><div class="w"><div class="fg">
<div class="fmar"><div class="lg"><div class="lb"><img class="lbi" style="display:block" src="<?php echo soliss_img('club/escudo-claro.png'); ?>" alt=""></div><div class="lt">SOLISS <span>BM POZUELO</span></div></div><p>Club Balonmano Pozuelo de Calatrava.<br>Fabricando talento en casa desde 2007.</p><div class="fsoc"><?php foreach (['instagram', 'youtube', 'x', 'facebook', 'whatsapp'] as $k) { if (!empty($soc[$k])) echo '<a class="si" href="' . esc_url($soc[$k]) . '" target="_blank" rel="noopener" aria-label="' . esc_attr(soliss_social_label($k)) . '" title="' . esc_attr(soliss_social_label($k)) . '">' . soliss_social_icon($k, 19) . '</a>'; } ?></div></div>
<div class="fnav" role="navigation" aria-label="Enlaces del pie"><?php foreach ($soliss_pie as $soliss_g => $soliss_enl) : ?><div><h4><?php echo esc_html($soliss_g); ?></h4><ul><?php foreach ($soliss_enl as $e) : $soliss_ext = $e[0] === 'entradas'; ?><li><a href="<?php echo esc_url($soliss_ext ? soliss_opt('cluber_entradas', SOLISS_CLUBER_ENTRADAS) : soliss_route($e[0])); ?>"<?php echo $soliss_ext ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html($e[1]); ?></a></li><?php endforeach; ?></ul></div><?php endforeach; ?></div>
<div class="fcon"><h4>Contacto</h4><a href="mailto:<?php echo esc_attr(soliss_email()); ?>"><?php echo soliss_icon('mail', 16); ?> <?php echo esc_html(soliss_email()); ?></a><a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', soliss_phone())); ?>"><?php echo soliss_icon('phone', 16); ?> <?php echo esc_html(soliss_phone()); ?></a><a class="fdir" href="<?php echo esc_url(soliss_route('contacto')); ?>"><?php echo soliss_icon('pin', 16); ?> <span>Pabellón Las Espartanas<br>Pozuelo de Calatrava</span></a></div></div>
<div class="fb"><span>© <?php echo esc_html(wp_date('Y')); ?> Club Balonmano Pozuelo de Calatrava · Fotografías: @dariavisual</span><span><a href="<?php echo esc_url(soliss_route('aviso')); ?>">Aviso legal</a><a href="<?php echo esc_url(soliss_route('privacidad')); ?>">Privacidad</a><a href="<?php echo esc_url(soliss_route('condiciones')); ?>">Condiciones de venta</a><a href="<?php echo esc_url(soliss_route('devoluciones')); ?>">Devoluciones</a><a href="<?php echo esc_url(soliss_route('cookies')); ?>">Cookies</a><a href="#" onclick="ckOpen();return false">Configurar cookies</a></span></div></div></footer>

<?php if (!soliss_cmplz()) : /* Con Complianz, el aviso es el suyo */ ?><div class="ck" id="ck" role="dialog" aria-label="Aviso de cookies" hidden><div><b>Cookies</b><p>Usamos cookies técnicas necesarias y, con tu permiso, contenido de terceros (como los resultados de la RFEBM o los vídeos de YouTube) y la medición del origen de las compras. <a class="lk" href="<?php echo esc_url(soliss_route('cookies')); ?>">Más información</a></p></div><div class="row"><button class="btn s sm" onclick="ckSet('necessary')">Solo necesarias</button><button class="btn p sm" onclick="ckSet('all')">Aceptar todas</button></div></div><?php endif; ?>
<div class="toast" id="ts" role="status"></div>
<?php
$soliss_k = soliss_current_key();
$soliss_tab = $soliss_k === 'home' ? 'inicio' : (in_array($soliss_k, ['calendario', 'resultados'], true) ? 'partidos' : (in_array($soliss_k, ['equipos', 'primera', 'masc', 'filial', 'reg', 'cantera'], true) ? 'equipos' : ($soliss_k === 'tienda' ? 'tienda' : '')));
$soliss_tabs = [['inicio', 'home', 'home', 'Inicio'], ['partidos', 'calendario', 'cal', 'Partidos'], ['equipos', 'equipos', 'shield', 'Equipos'], ['tienda', 'tienda', 'shirt', 'Tienda']];
?>
<div class="tabbar" role="navigation" aria-label="Accesos rápidos"><?php foreach ($soliss_tabs as $t) : ?><a href="<?php echo esc_url(soliss_route($t[1])); ?>"<?php echo $soliss_tab === $t[0] ? ' class="on" aria-current="page"' : ''; ?>><?php echo soliss_icon($t[2], 24); ?><span><?php echo esc_html($t[3]); ?></span></a><?php endforeach; ?><button type="button" class="tb-mas" onclick="menu()" aria-controls="nv" aria-expanded="false"><?php echo soliss_icon('menu', 24); ?><span>Más</span></button></div>
<?php wp_footer(); ?>
</body>
</html>
