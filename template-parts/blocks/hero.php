<?php
/**
 * Block template file: template-parts/blocks/hero.php
 *
 * Hero Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */


$id = 'hero-' . $block['id'];
if ( ! empty($block['anchor'] ) ) {
    $id = $block['anchor'];
}


$classes = 'block-hero';
if( ! empty( $block['className'] ) ) {
    $classes .= ' ' . $block['className'];
}
if( ! empty( $block['align'] ) ) {
    $classes .= ' align' . $block['align'];
}
?>

<div id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $classes ); ?>">
	<?php $hero_image = get_field( 'hero_image' ); ?>
	<?php if ( $hero_image ) { ?>
    <div class="image-wrapper">
		<img src="<?php echo esc_url( $hero_image['url'] ); ?>" alt="<?php echo esc_attr( $hero_image['alt'] ); ?>" />
    </div>
	<?php } ?>
  <div class="hero-copy-wrapper <?php echo esc_attr( $hero_image ? '' : 'without-image' ); ?>">
    <h1>
      <?php if (get_field('hero_title')) {
          echo esc_html( get_field( 'hero_title' ) );
        } else {
          echo esc_html( get_the_title() );
        } ?>
    </h1>
    <?php if (get_field('hero_subtitle')) { ?>
      <div class="hero-subtitle">
      <?php echo wp_kses_post( get_field( 'hero_subtitle' ) ); ?>
      </div>
    <?php } ?>
  </div>
  <div class="down-arrow"></div>
</div>