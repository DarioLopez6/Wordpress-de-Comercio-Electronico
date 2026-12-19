<?php
$tallas = soliss_data('tallas');
?>
<span id="tallas"></span>
<section class="alt"><div class="w"><div class="two" style="align-items:start"><div><h2>Cómo recibir tu pedido</h2><ul class="lst"><li><b>Provincia de Ciudad Real:</b> no se envía; recoge tu pedido en el Pabellón Las Espartanas (Pozuelo de Calatrava).</li><li><b>Resto de provincias:</b> envío agrupado. El club envía los pedidos de cada provincia en un único envío cuando se reúne el mínimo de prendas; en el carrito y en el pago ves cuántas faltan.</li><li><b>Productos digitales:</b> se descargan al terminar la compra, sin envío.</li></ul></div>
<div class="cd"><h3 style="font-size:1.05rem;margin-bottom:10px">Tabla de medidas</h3><p class="mu" style="font-size:.9rem;margin-bottom:14px">Medidas orientativas de la ropa oficial. Pueden variar ± 2 cm según el tejido y la costura.</p><a class="btn s sm" href="<?php echo soliss_doc('tabla-de-medidas.pdf'); ?>" target="_blank" rel="noopener">Descargar tabla (PDF)</a> <a class="btn s sm" href="<?php echo soliss_doc('catalogo-productos-oficiales-2026-27.pdf'); ?>" target="_blank" rel="noopener">Catálogo (PDF)</a> <a class="btn s sm" href="<?php echo esc_url(SOLISS_CATALOGO); ?>" target="_blank" rel="noopener">Catálogo online ↗</a></div></div>
<div class="tallas"><?php foreach ($tallas as $t) : ?>
<details class="cd" id="guia-<?php echo esc_attr($t['id']); ?>" ><summary><?php echo esc_html($t['titulo']); ?></summary>
<div class="tw" style="margin-top:12px"><table class="std"><thead><tr><?php foreach ($t['cols'] as $c) echo '<th>' . esc_html($c) . '</th>'; ?></tr></thead><tbody><?php foreach ($t['filas'] as $f) { echo '<tr>'; foreach ($f as $ci => $v) echo '<td>' . ($ci === 0 ? '<b>' . esc_html($v) . '</b>' : esc_html(soliss_num($v))) . '</td>'; echo '</tr>'; } ?></tbody></table></div></details>
<?php endforeach; ?></div></div></section>
