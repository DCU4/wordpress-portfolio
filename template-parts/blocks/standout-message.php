<?php
/**
 * Block template file: template-parts/blocks/standout-message.php
 *
 * Standout Message Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */


$id = 'standout-message-' . $block['id'];
if ( ! empty($block['anchor'] ) ) {
    $id = $block['anchor'];
}


$classes = 'block-standout-message';
if( ! empty( $block['className'] ) ) {
    $classes .= ' ' . $block['className'];
}
if( ! empty( $block['align'] ) ) {
    $classes .= ' align' . $block['align'];
}
?>

<div id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $classes ); ?> container animate-this-up">
  <?php if(get_field( 'title' )) { ?>
    <h2 class="header-label"><?php the_field( 'title' ); ?></h2>
  <?php } ?>
	<div class="message-copy <?php the_field( 'message_size' ); ?> <?php echo get_field( 'quote_style' ) == 1 ? 'quote' : '' ?>">
    <?php the_field( 'message' ); ?>	
    
    <?php if ( get_field( 'quote_style' ) == 1 ) { ?>
      <p class="author">- <?php the_field( 'author' ); ?></p>
    <?php } ?>
  </div>
  
  
	<div class="additional-copy <?php the_field( 'message_size' ); ?> animate-this-up">
    <?php the_field( 'additional_copy' ); ?>
    <?php $cta = get_field( 'cta' ); ?>
    <?php if ( $cta ) { ?>
      <a class="button button-secondary-dark-blue" href="<?php echo $cta['url']; ?>" target="<?php echo $cta['target']; ?>"><?php echo $cta['title']; ?></a>
    <?php } ?>
  </div>

</div>