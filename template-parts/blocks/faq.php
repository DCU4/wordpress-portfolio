<?php

/**
 * Block template file: template-parts/blocks/faq.php
 *
 * Faq Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */


$id = 'faq-' . $block['id'];
if (!empty($block['anchor'])) {
  $id = $block['anchor'];
}


$classes = 'block-faq';
if (!empty($block['className'])) {
  $classes .= ' ' . $block['className'];
}
if (!empty($block['align'])) {
  $classes .= ' align' . $block['align'];
}

$title = get_field('title');
?>

<div id="<?php echo esc_attr($id); ?>" class="<?php echo esc_attr($classes); ?> container section">
  <div class="<?php echo esc_attr( $title !== '' ? 'flex' : '' ); ?> jcsb">
    <abbr class="visually-hidden" title="Frequently Asked Questions">FAQ</abbr>
    <?php if ($title) { ?>
      <h2 class="header-label"><?php echo esc_html( $title ); ?></h2>
    <?php } ?>
    <?php if (have_rows('faq')) : $n = 0; ?>
      <div class="faq-wrapper">
        <?php while (have_rows('faq')) : the_row(); ?>
          <dl>
            <dt>
              <button class="question" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr( 'faq_desc_' . $n ); ?>">
                <?php echo esc_html( get_sub_field('question') ); ?>
              </button>
            </dt>
            <dd>
              <div id="<?php echo esc_attr( 'faq_desc_' . $n ); ?>" class="answer">
                <?php echo wp_kses_post( get_sub_field('answer') ); ?>
              </div>
            </dd>
          </dl>
        <?php $n++; endwhile; ?>
      </div>
    <?php endif; ?>
  </div>
</div>