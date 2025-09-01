<?php

/**
 * Block template file: template-parts/blocks/featured-media-and-text.php
 *
 * Featured Media And Text Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */


$id = 'featured-media-and-text-' . $block['id'];
if (! empty($block['anchor'])) {
  $id = $block['anchor'];
}

$classes = 'block-featured-media-and-text';
if (! empty($block['className'])) {
  $classes .= ' ' . $block['className'];
}
if (! empty($block['align'])) {
  $classes .= ' align' . $block['align'];
}
?>
<?php if (get_field('title') !== '' || get_field('text') !== '' || get_field('image') !== '') { ?>
<div id="<?php echo esc_attr($id); ?>" class="<?php echo esc_attr($classes); ?> animate-this-up">
  <div class="container flex">
    <div class="text">
      <?php if (get_field('eyebrow')) { ?>
        <p class="cat-date"><?php echo esc_html(get_field('eyebrow')); ?></p>
      <?php } ?>
      <?php if (get_field('title')) { ?>
        <h2><?php echo esc_html(get_field('title')); ?></h2>
      <?php } ?>
      <?php echo wp_kses_post(get_field('text')); ?>
      <?php $cta = get_field('cta'); ?>
      <?php if ($cta) { ?>
        <a class="button-secondary" href="<?php echo esc_url($cta['url']); ?>" target="<?php echo esc_attr($cta['target']); ?>"><?php echo esc_html($cta['title']); ?></a>
      <?php } ?>
    </div>

    <?php $image = get_field('image'); ?>
    <?php if ($image) { ?>
      <div class="image-wrapper">
        <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
      </div>
    <?php } ?>
  </div>
</div>
<?php } ?>