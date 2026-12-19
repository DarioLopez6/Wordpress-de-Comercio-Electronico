<?php
get_header();
$esc = soliss_data('escuela');
$dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'];
$cats = [['Alevín femenino', 32, 'cantera-alevin-fem', '', ''], ['Benjamín mixto', 34, 'cantera-benjamin', 'Torneo «Lanzando por Ellas» 2026', ''], ['Alevín masculino', 20, 'cantera-alevin-masc', '', 'Cantera espartana'], ['Prebenjamín mixto', 28, 'cantera-prebenjamin', '', 'Marea espartana']];
function soliss_sched($rows, $dias) {
    $h = '<div class="tw"><table class="std sch"><thead><tr><th>Hora</th>';
    foreach ($dias as $d) $h .= '<th>' . esc_html($d) . '</th>';
    $h .= '</tr></thead><tbody>';
    foreach ($rows as $r) {
        $h .= '<tr><td><b>' . esc_html($r[0]) . '</b></td>';
        foreach ($r[1] as $c) $h .= '<td>' . ($c !== '' ? esc_html($c) : '<span class="mu">·</span>') . '</td>';
        $h .= '</tr>';
    }
    $h .= '</tbody></table></div>';
    /* En móvil, el mismo horario día a día (en escritorio y tablet no se ve) */
    $h .= '<div class="sch-m">';
    foreach ($dias as $i => $d) {
        $li = '';
        foreach ($rows as $r) {
            $c = $r[1][$i] ?? '';
            if ($c === '') continue;
            $li .= '<li><time>' . esc_html($r[0]) . '</time><span>' . implode('<br>', array_map('esc_html', explode(' · ', $c))) . '</span></li>';
        }
        $h .= '<div class="sch-d"><b>' . esc_html($d) . '</b>' . ($li !== '' ? '<ul>' . $li . '</ul>' : '<span class="mu">Sin entrenamientos</span>') . '</div>';
    }
    return $h . '</div>';
}
?>
<div class="pg on" id="p-eq" data-team="cantera">
<?php soliss_team_head('cantera', 'Niños y niñas de Pozuelo, Carrión, Miguelturra, Ciudad Real y otros municipios aprenden balonmano, compañerismo y respeto. La cantera es el mayor tesoro del club.'); ?>
<section class="tabsec"><?php soliss_team_tabs('cantera'); ?></section>
<section><div class="w"><div class="ey">Escuelas deportivas</div><h2>Alevín, benjamín y prebenjamín</h2><p class="lead">La base de la pirámide del club: más de 110 niños y niñas que dan sus primeros pasos en el balonmano.</p>
<div class="gr cuatro"><?php foreach ($cats as $e) echo '<div class="cd"><div class="cf">' . soliss_photo($e[2], 'Foto: ' . $e[0], '4/3', '', $e[4]) . ($e[3] ? '<span class="cf-p">' . esc_html($e[3]) . '</span>' : '') . '</div><h3 style="font-size:1.02rem;margin:14px 0 4px">' . esc_html($e[0]) . '</h3><small class="mu">' . (int) $e[1] . ' componentes</small></div>'; ?></div></div></section>

<section class="alt"><div class="w"><div class="ey">Curso 2026/27</div><h2>Inscripciones</h2>
<div class="two top"><div class="cd"><h3 style="font-size:1.05rem;margin-bottom:10px">Escuelas Deportivas Municipales de Pozuelo de Calatrava</h3>
<ul class="lst"><li><b>Precio:</b> 35 € la primera escuela; 30 € la segunda y siguientes.</li><li><b>Plazo de inscripción:</b> del viernes 14 al 28 de agosto. Los horarios pueden sufrir alguna modificación según el número de inscripciones.</li><li><b>Pago:</b> mediante TPV en el gimnasio municipal o por transferencia (los datos están en el formulario).</li><li><b>Datos que se piden:</b> nombre y apellidos y año de nacimiento del niño o la niña, nombre y apellidos de la madre, el padre o el tutor y teléfono de contacto (preferiblemente WhatsApp).</li></ul>
<div class="row" style="margin-top:18px"><a class="btn p" href="<?php echo soliss_doc('inscripcion-escuelas-2026-27.pdf'); ?>" target="_blank" rel="noopener">Formulario de inscripción (PDF)</a><a class="btn s" href="mailto:<?php echo esc_attr(soliss_email()); ?>">Consultar plazas</a></div></div>
<div class="cd"><h3 style="font-size:1.05rem;margin-bottom:10px">Del patio a la élite</h3><p class="mu" style="font-size:.92rem;margin-bottom:12px">Las escuelas son el origen de la cantera: el club apuesta por formar a sus propias jugadoras y jugadores, y esa base es lo que ha llevado a sus equipos a competir en categoría nacional.</p><p class="mu" style="font-size:.92rem">Además, el club organiza campus y talleres de verano de forma altruista en municipios de toda la provincia de Ciudad Real.</p><div class="row" style="margin-top:18px"><a class="btn s" href="<?php echo esc_url(soliss_route('tienda')); ?>#apoyo"><?php echo soliss_icon('heart', 17); ?> Apoya a la cantera</a></div></div></div></div></section>

<section><div class="w"><h2>Campus, torneos y buenos ratos</h2><p class="lead">La cantera juega todo el año: campus de verano en los pueblos, torneos, la Spartan Handball Cup y noches de cine con el club.</p>
<?php echo soliss_zoom_band([['cantera-campus', 'Campus de verano'], ['cantera-teatro', 'La cantera, en el auditorio'], ['club-spartan-grupo', 'Spartan Handball Cup']]); ?></div></section>

<section class="alt"><div class="w"><div class="ey">Horarios 2026/27</div><h2>Balonmano en el pabellón</h2><p class="lead">Horario de los entrenamientos de balonmano en el Pabellón (temporada 2026/27). Consulta el PDF de inscripción para ver el horario completo de todas las escuelas.</p>
<?php echo soliss_sched($esc['pabellon'], $dias); ?>
<h3 style="margin:34px 0 14px;font-size:1.1rem">Horario en el colegio</h3>
<?php echo soliss_sched($esc['colegio'], $dias); ?></div></section>
</div>
<?php get_footer(); ?>
