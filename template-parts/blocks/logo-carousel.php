<?php
/**
 * Block template file: template-parts/blocks/logo-carousel.php
 *
 * Logo Carousel Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */


$id = 'logo-carousel-' . $block['id'];
if ( ! empty($block['anchor'] ) ) {
    $id = $block['anchor'];
}


$classes = 'block-logo-carousel';
if( ! empty( $block['className'] ) ) {
    $classes .= ' ' . $block['className'];
}
if( ! empty( $block['align'] ) ) {
    $classes .= ' align' . $block['align'];
}
?>


<div id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $classes ); ?> animate-this-up">
  <?php if(get_field( 'title' )) { ?>
    <h2 class="header-label"><?php echo esc_html( get_field( 'title' ) ); ?></h2>
  <?php } ?>
	<?php echo wp_kses_post( get_field( 'copy' ) ); ?>
	<?php if ( have_rows( 'carousel' ) ) : ?>
    <div class="logo-carousel">
		<?php while ( have_rows( 'carousel' ) ) : the_row(); ?>
    <div class="single-logo">
			<?php $logo = get_sub_field( 'logo' ); ?>
			<?php if ( $logo ) { ?>
				<img src="<?php echo esc_url( $logo['url'] ); ?>" alt="<?php echo esc_attr( $logo['alt'] ); ?>" />
			<?php } ?>
      </div>
		<?php endwhile; ?>
    </div>
	<?php endif; ?>
</div>