<?php
/**
 * Block template file: template-parts/blocks/fast-facts.php
 *
 * Fast Facts Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */


$id = 'fast-facts-' . $block['id'];
if ( ! empty($block['anchor'] ) ) {
    $id = $block['anchor'];
}


$classes = 'block-fast-facts';
if( ! empty( $block['className'] ) ) {
    $classes .= ' ' . $block['className'];
}
if( ! empty( $block['align'] ) ) {
    $classes .= ' align' . $block['align'];
}
?>

<div id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $classes ); ?> animate-this-up">
	<div class="facts-copy-wrapper">
    <?php if(get_field( 'title' )) { ?>
      <h2 class="header-label"><?php echo esc_html( get_field( 'title' ) ); ?></h2>
    <?php } ?>
    <div class="copy-wrapper">
      <?php echo wp_kses_post( get_field( 'copy' ) ); ?>
      <?php $cta = get_field( 'cta' ); ?>
      <?php if ( $cta ) { ?>
        <a class="button button-secondary-dark-blue" href="<?php echo esc_url( $cta['url'] ); ?>" target="<?php echo esc_attr( $cta['target'] ); ?>"><?php echo esc_html( $cta['title'] ); ?></a>
      <?php } ?>
    </div>
  </div>

	<?php if ( have_rows( 'facts' ) ) : ?>
    <div class="facts-wrapper <?php echo esc_attr( get_field( 'facts_layout' ) ); ?>">
		<?php while ( have_rows( 'facts' ) ) : the_row(); ?>
      <div class="single-fact animate-this-up">
        <p><?php echo esc_html( get_sub_field( 'data' ) ); ?></p>
        <p><?php echo wp_kses_post( get_sub_field( 'description' ) ); ?></p>
      </div>
		<?php endwhile; ?>
    </div>
	<?php endif; ?>
</div>