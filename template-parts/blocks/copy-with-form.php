<?php

/**
 * Block template file: template-parts/blocks/copy-with-form.php
 *
 * Copy With Form Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */


$id = 'copy-with-form-' . $block['id'];
if (!empty($block['anchor'])) {
  $id = $block['anchor'];
}


$classes = 'block-copy-with-form';
if (!empty($block['className'])) {
  $classes .= ' ' . $block['className'];
}
if (!empty($block['align'])) {
  $classes .= ' align' . $block['align'];
}
?>

<div id="<?php echo esc_attr($id); ?>" class="<?php echo esc_attr($classes); ?> container animate-this-up">
  <div class="copy-wrapper">
    <?php if (get_field('title')) { ?>
      <h2 class="header-label"><?php echo esc_html( get_field('title') ); ?></h2>
    <?php } ?>
    <?php echo wp_kses_post( get_field('copy') ); ?>
  </div>
  <?php
  $form_object = get_field('form');
  if ($form_object) :
  ?>
    <div class="form-wrapper">
      <?php echo do_shortcode('[gravityform id="' . esc_attr( $form_object['id'] ) . '" title="false" ajax="true"]'); ?>
    </div>
  <?php endif; ?>

</div>