<?php
/**
 * Galería de la ficha: foto grande que se desliza, miniaturas y, en las camisetas personalizables, la vista previa.
 *
 * @package WooCommerce\Templates
 * @version 11.1.0
 */
defined('ABSPATH') || exit;

global $product;
$ids = array_values(array_unique(array_filter(array_merge([(int) $product->get_image_id()], array_map('intval', $product->get_gallery_image_ids())))));
$pre = function_exists('soliss_perso_svg') ? soliss_perso_svg($product) : '';
$nom = $product->get_name();
$zt = soliss_is_en() ? soliss_tr_texto($nom) : $nom;
?>
<div class="images pgal">
<div class="pgal-m" data-zoom-g role="group" tabindex="0" aria-label="<?php echo esc_attr(soliss_tr('Fotos del producto')); ?>">
<?php foreach ($ids as $i => $id) : ?>
<a class="pgal-s" href="<?php echo esc_url(wp_get_attachment_image_url($id, 'full')); ?>" data-zoom="<?php echo esc_attr($zt); ?>"><?php echo wp_get_attachment_image($id, 'full', false, ['alt' => $nom, 'loading' => $i ? 'lazy' : 'eager', 'class' => 'attachment-full']); ?></a>
<?php endforeach; ?>
<?php if (!$ids) : ?><span class="pgal-s"><?php echo wc_placeholder_img('woocommerce_single'); ?></span><?php endif; ?>
<?php if ($pre) : ?><span class="pgal-s pre" id="pgal-pre"><?php echo $pre; ?></span><?php endif; ?>
</div>
<?php $n = count($ids) + ($pre ? 1 : 0); if ($n > 1) : ?>
<div class="pgal-t">
<?php foreach ($ids as $i => $id) : ?><button type="button" data-i="<?php echo (int) $i; ?>"<?php echo $i ? '' : ' aria-current="true"'; ?> aria-label="<?php echo esc_attr(soliss_tr('Foto') . ' ' . ($i + 1)); ?>"><?php echo wp_get_attachment_image($id, 'thumbnail', false, ['alt' => '', 'loading' => 'lazy']); ?></button><?php endforeach; ?>
<?php if ($pre) : ?><button type="button" class="pre" data-i="<?php echo count($ids); ?>" aria-label="<?php echo esc_attr(soliss_tr('Vista previa con tu nombre')); ?>"><?php echo soliss_icon('shirt', 24); ?><span>Tu nombre</span></button><?php endif; ?>
</div>
<?php endif; ?>
</div>
