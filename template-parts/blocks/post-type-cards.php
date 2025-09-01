<?php
/**
 * Block template file: template-parts/blocks/post-type-cards.php
 *
 * Post Type Cards Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */


$id = 'post-type-cards-' . $block['id'];
if ( ! empty($block['anchor'] ) ) {
    $id = $block['anchor'];
}


$classes = 'block-post-type-cards';
if( ! empty( $block['className'] ) ) {
    $classes .= ' ' . $block['className'];
}
if( ! empty( $block['align'] ) ) {
    $classes .= ' align' . $block['align'];
}
?>


<div id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $classes ); ?> container section">
  <?php if(get_field( 'title' )) { ?>
    <h2 class="header-label"><?php echo esc_html( get_field( 'title' ) ); ?></h2>
  <?php } ?>
  <div class="copy-wrapper">
	<?php echo wp_kses_post( get_field( 'description' ) ); ?>
  </div>
	<?php if ( have_rows( 'post_type_list' ) ) : ?>
    <div class="post-type-list">
		<?php while ( have_rows( 'post_type_list' ) ) : the_row(); ?>
			<?php $post_type_id = get_sub_field( 'post_type' ); ?>
      <div class="single-post">
        <a href="<?php echo esc_url( get_the_permalink($post_type_id) ); ?>">
          <?php if (has_post_thumbnail($post_type_id)) : ?>
            <div class="image-wrapper">
              <?php $image = wp_get_attachment_image_src(get_post_thumbnail_id($post_type_id), '400x300'); ?>
              <img class="featured-image" loading="lazy" alt="<?php echo esc_attr( get_the_title($post_type_id) ); ?>" src="<?php echo esc_url( $image[0] ); ?>" />
            </div>
          <?php endif; ?>
          <h3><?php echo esc_html( get_the_title($post_type_id) ); ?></h3>
        </a>
      </div>
		<?php endwhile; ?>
    </div>
	<?php endif; ?>
</div>