<?php
/**
 * Block template file: template-parts/blocks/featured-intro.php
 *
 * Featured Intro Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */


$id = 'featured-intro-' . $block['id'];
if ( ! empty($block['anchor'] ) ) {
    $id = $block['anchor'];
}


$classes = 'block-featured-intro';
if( ! empty( $block['className'] ) ) {
    $classes .= ' ' . $block['className'];
}
if( ! empty( $block['align'] ) ) {
    $classes .= ' align' . $block['align'];
}
?>


<div id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $classes ); ?> animate-this-up">
  <div class="container section animate-this-up">
    <?php echo wp_kses_post( get_field( 'intro_copy' ) ); ?>
    <?php $cta = get_field( 'cta' ); ?>
    <?php if ( $cta ) { ?>
      <a class="button button-secondary-dark-blue" href="<?php echo esc_url( $cta['url'] ); ?>" target="<?php echo esc_attr( $cta['target'] ); ?>"><?php echo esc_html( $cta['title'] ); ?></a>
    <?php } ?>
  </div>
</div>