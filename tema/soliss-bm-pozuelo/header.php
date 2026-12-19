<?php
/* Cabecera: logo, menú, buscador, redes y botones. */
$soc = soliss_social();
$soliss_woo = class_exists('WooCommerce') && function_exists('wc_get_cart_url');
$soliss_n = ($soliss_woo && function_exists('WC') && WC()->cart) ? (int) WC()->cart->get_cart_contents_count() : 0;
$soliss_cart = $soliss_woo ? wc_get_cart_url() : soliss_route('tienda');
?><!DOCTYPE html>
<html <?php language_attributes(); ?> data-theme="light">
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<script>try{var t=localStorage.getItem("soliss_theme");if(t==="dark"||t==="light")document.documentElement.setAttribute("data-theme",t)}catch(e){}</script>
<script>/* Móvil (dv-m): menos de 768 px, o teléfono táctil en horizontal. Tablet (dv-t): táctil de 768 a 1366 px. Escritorio: ninguna clase. Al cambiar de tamaño espera a que termine y no hace caso de tamaños absurdos (capturas, impresión, marcos ocultos). */(function(){var d=document.documentElement,z;function mm(q){return !!(window.matchMedia&&window.matchMedia(q).matches)}function v(){var w=window.innerWidth||d.clientWidth;if(w<200)return;var s=Math.min(screen.width||w,screen.height||w),t=mm("(pointer:coarse)")||(navigator.maxTouchPoints>1&&/Macintosh/.test(navigator.userAgent)),c=(w<768||(t&&s<600))?"m":(t&&w<=1366)?"t":"";d.classList.toggle("dv-m",c==="m");d.classList.toggle("dv-t",c==="t")}v();window.addEventListener("resize",function(){clearTimeout(z);z=setTimeout(v,150)})})();</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header><div class="w hi">
<a href="<?php echo esc_url(soliss_route('home')); ?>" class="lg" data-p="home"><div class="lb"><img class="lbi lbi-d" src="<?php echo soliss_img('club/escudo-claro.png'); ?>" alt="Escudo del Club Balonmano Pozuelo de Calatrava"><img class="lbi lbi-l" src="<?php echo soliss_img('club/escudo-oscuro.png'); ?>" alt=""></div><div><div class="lt">SOLISS <span>BM POZUELO</span></div></div></a>
<nav id="nv" aria-label="Menú principal"><ul>
<li><a href="<?php echo esc_url(soliss_route('club')); ?>" data-p="club">El club</a></li>
<li><a href="<?php echo esc_url(soliss_route('equipos')); ?>" data-p="equipos" data-g="primera,masc,filial,reg,cantera">Equipos</a><div class="dd">
<a href="<?php echo esc_url(soliss_route('primera')); ?>" data-p="primera">Soliss BM Pozuelo<small>Liga Guerreras Iberdrola</small></a>
<a href="<?php echo esc_url(soliss_route('masc')); ?>" data-p="masc">Limobel BM Pozuelo<small>Primera Nacional masculina</small></a>
<a href="<?php echo esc_url(soliss_route('filial')); ?>" data-p="filial">Ayto. Carrión · BM Pozuelo<small>División de Honor Plata femenina</small></a>
<a href="<?php echo esc_url(soliss_route('reg')); ?>" data-p="reg">Equipos regionales<small>Territorial, juvenil, cadete e infantil</small></a>
<a href="<?php echo esc_url(soliss_route('cantera')); ?>" data-p="cantera">Cantera y Escuela<small>Alevín, benjamín y prebenjamín</small></a></div></li>
<li><a href="<?php echo esc_url(soliss_route('calendario')); ?>" data-p="calendario">Calendario</a></li>
<li><a href="<?php echo esc_url(soliss_route('resultados')); ?>" data-p="resultados">Resultados</a></li>
<li><a href="<?php echo esc_url(soliss_route('noticias')); ?>" data-p="noticias" data-g="blog,articulo">Noticias</a><div class="dd">
<a href="<?php echo esc_url(soliss_route('noticias')); ?>" data-p="noticias">Noticias del club</a>
<a href="<?php echo esc_url(soliss_route('blog')); ?>" data-p="blog">Redes y blog</a></div></li>
<li><a href="<?php echo esc_url(soliss_route('socios')); ?>" data-p="socios">Socios</a></li>
<li><a href="<?php echo esc_url(soliss_route('tienda')); ?>" data-p="tienda">Tienda</a></li>
<li><a href="<?php echo esc_url(soliss_route('patro')); ?>" data-p="patro">Patrocinadores</a></li>
<li><a href="<?php echo esc_url(soliss_route('contacto')); ?>" data-p="contacto">Contacto</a></li>
<li class="mcta"><a class="btn sm cta-s" href="<?php echo esc_url(soliss_route('socios')); ?>">Hazte socio</a></li>
<li class="mx"><small>Redes, tema e idioma</small><div class="mx-r"><?php
foreach (['instagram', 'youtube', 'x', 'facebook', 'whatsapp'] as $k) {
    if (!empty($soc[$k])) echo '<a class="si" href="' . esc_url($soc[$k]) . '" target="_blank" rel="noopener" aria-label="' . esc_attr(soliss_social_label($k)) . '" title="' . esc_attr(soliss_social_label($k)) . '">' . soliss_social_icon($k, 19) . '</a>';
}
?><span class="ac2-sep" aria-hidden="true"></span><button class="si th" onclick="th()" aria-label="Cambiar entre tema claro y oscuro" title="Tema claro / oscuro"><?php echo soliss_icon('theme', 19); ?></button><?php echo soliss_lang_switch_html(); ?></div></li></ul></nav>
<div class="acw">
<div class="ac">
<form class="hs" id="hs" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>"><input type="search" id="sq" name="s" placeholder="Buscar en la web…" autocomplete="off" aria-label="Buscar en la web"><button type="button" class="ib" onclick="toggleSearch()" aria-label="Buscar"><?php echo soliss_icon('search', 19); ?><span class="spn" aria-hidden="true"></span></button></form>
<a class="ib" href="<?php echo esc_url($soliss_cart); ?>" aria-label="Carrito"><?php echo soliss_icon('bag', 19); ?><span id="cc" class="cnt"><?php echo $soliss_n; ?></span></a>
<a class="btn sm cta-s" href="<?php echo esc_url(soliss_route('socios')); ?>">Hazte socio</a><a class="btn p sm cta-e" href="<?php echo esc_url(soliss_opt('cluber_entradas', SOLISS_CLUBER_ENTRADAS)); ?>" target="_blank" rel="noopener">Entradas</a>
<button id="bg" class="ic" aria-label="Menú" aria-expanded="false" aria-controls="nv" onclick="menu()">☰</button>
</div>
<div class="ac2"><?php
foreach (['instagram', 'youtube', 'x', 'facebook', 'whatsapp'] as $k) {
    if (!empty($soc[$k])) echo '<a class="si" href="' . esc_url($soc[$k]) . '" target="_blank" rel="noopener" aria-label="' . esc_attr(soliss_social_label($k)) . '" title="' . esc_attr(soliss_social_label($k)) . '">' . soliss_social_icon($k, 15) . '</a>';
}
?><span class="ac2-sep" aria-hidden="true"></span><button class="si th" onclick="th()" aria-label="Cambiar entre tema claro y oscuro" title="Tema claro / oscuro"><?php echo soliss_icon('theme', 15); ?></button><?php
$soliss_lang = soliss_lang_switch_html();
if ($soliss_lang) echo '<span class="lsw own">' . $soliss_lang . '</span>';
elseif (shortcode_exists('language-switcher')) echo '<span class="lsw">' . do_shortcode('[language-switcher]') . '</span>';
elseif (shortcode_exists('gtranslate')) echo '<span class="lsw">' . do_shortcode('[gtranslate]') . '</span>';
?></div>
</div>
</div></header>
<main>
