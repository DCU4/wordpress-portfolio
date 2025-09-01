<?php
/**
 * Block template file: template-parts/blocks/image-with-mobile-option.php
 *
 * Image with Mobile option Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

$desktop_image = get_field('desktop_image');
$mobile_image = get_field('mobile_image');
?>

<div class="block-image-with-mobile">
  <?php if (!empty($desktop_image)): ?>
    <picture>
      <?php if (!empty($mobile_image)): ?>
        <source srcset="<?php echo esc_url($mobile_image['url']); ?>" media="(max-width: 768px)">
      <?php endif; ?>
      <img src="<?php echo esc_url($desktop_image['url']); ?>" alt="<?php echo esc_attr($desktop_image['alt']); ?>">
    </picture>
  <?php endif; ?>
</div>
