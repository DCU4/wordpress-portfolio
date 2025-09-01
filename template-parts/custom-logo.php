<?php
$custom_logo_id = get_theme_mod('custom_logo');
$image = wp_get_attachment_image_src($custom_logo_id, 'full');

if ($image) { ?>
  <a class="logo" href="/">
    <img src="<?php echo esc_url($image[0]); ?>" alt="Portfolio logo">
  </a>
<?php } else { ?>
  <a class="logo no-logo" href="/">
    Dylan Connor - WordPress Portfolio
  </a>
<?php } ?>