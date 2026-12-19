<?php get_header(); ?>
<div class="pg on" id="p-calendario"><div class="pgh"><div class="w"><div class="crumb"><a href="<?php echo esc_url(soliss_route('home')); ?>" data-p="home">Inicio</a> / Calendario</div><h1>Calendario</h1><p>Partidos del club (datos oficiales de la RFEBM) y eventos. Pulsa un día o un evento para ver su detalle.</p></div></div>
<section><div class="w">
<div class="cd calg"><span class="si big"><?php echo soliss_icon('cal', 22); ?></span><div><b>Guarda los partidos en tu calendario</b><p class="mu">Para Google Calendar, Outlook o el móvil. Si te suscribes, los cambios de hora se actualizan solos.</p></div>
<div class="calg-b"><?php foreach (soliss_ics_teams() as $ck => $ct) : $u = soliss_ics_url($ck); ?><div><span><?php echo esc_html($ct[0]); ?></span><a class="btn s sm" href="<?php echo esc_url(preg_replace('#^https?://#', 'webcal://', $u), ['webcal']); ?>">Suscribirme</a><a class="btn s sm" href="<?php echo esc_url($u); ?>">Descargar</a></div><?php endforeach; ?></div></div>
<div class="calw" id="cal">
<div class="cal-h"><button class="btn s sm" type="button" onclick="calMove(-1)" aria-label="Mes anterior">‹</button><h3 id="cal-t"></h3><button class="btn s sm" type="button" onclick="calMove(1)" aria-label="Mes siguiente">›</button><button class="btn s sm" type="button" onclick="calHoy()">Hoy</button></div>
<div class="cal-leg" id="cal-leg"></div>
<div class="cal-g" id="cal-g"></div>
<div class="cal-d" id="cal-d" hidden></div>
<h4 class="cal-at">Eventos de este mes</h4>
<div class="cal-ag" id="cal-ag"></div>
<noscript><p class="mu">Activa JavaScript para ver el calendario.</p></noscript>
</div>
<p class="mu" style="font-size:.78rem;margin-top:14px">Los partidos se actualizan solos con los datos oficiales de la Real Federación Española de Balonmano. Los eventos del club los añade el equipo de la web. Las horas «por confirmar» aparecen hasta que la RFEBM las fija.</p>
</div></section>
<?php $soliss_ag = soliss_agenda_html(8); if ($soliss_ag) : ?>
<section class="alt"><div class="w"><h2>Próximos eventos</h2><?php echo $soliss_ag; ?></div></section>
<?php endif; ?></div>
<?php get_footer(); ?>
