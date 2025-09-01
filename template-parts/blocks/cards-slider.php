<?php
/**
 * Block template file: template-parts/blocks/two-column-cards.php
 *
 * Two Column Cards Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */


$id = 'cards-slider-' . $block['id'];
if ( ! empty($block['anchor'] ) ) {
    $id = $block['anchor'];
}


$classes = 'block-cards-slider';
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
  <div class="copy-wrapper">
	  <?php echo wp_kses_post( get_field( 'copy' ) ); ?>
  </div>
	<?php if ( have_rows( 'cards' ) ) : ?>
    <div class="cards-wrapper cards-slider">
      <?php while ( have_rows( 'cards' ) ) : the_row(); ?>
        <div class="single-card">
          <?php $image = get_sub_field( 'image' ); ?>
          <?php if ( $image ) { ?>
            <a class="image-wrapper" href="<?php echo esc_url( get_sub_field( 'link' ) ); ?>">
              <img src="<?php echo esc_url( $image['sizes']['505x379'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>" />
            </a>
          <?php } ?>
          <p><a href="<?php echo esc_url( get_sub_field( 'link' ) ); ?>"><?php echo esc_html( get_sub_field( 'title' ) ); ?></a></p>
        </div>
      <?php endwhile; ?>
    </div>
	<?php endif; ?>
</div>