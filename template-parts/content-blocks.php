<?php if (have_rows("content_blocks")) : ?>
  <?php while (have_rows("content_blocks")) : the_row(); ?>

    <?php if (get_row_layout() == "image_text") : ?>

      <?php get_template_part("template-parts/content-blocks/image-text"); ?>

    <?php elseif (get_row_layout() == "icon_actions") : ?>

      <?php get_template_part("template-parts/content-blocks/icon-actions"); ?>

    <?php elseif (get_row_layout() == "standard_body_copy") : ?>

      <?php get_template_part("template-parts/content-blocks/standard-body-copy"); ?>

    <?php elseif (get_row_layout() == "upcoming_events") : ?>

      <?php get_template_part("template-parts/content-blocks/upcoming-events"); ?>

    <?php elseif (get_row_layout() == "featured_events_slider") : ?>

      <?php get_template_part("template-parts/content-blocks/featured-events-slider"); ?>

    <?php elseif (get_row_layout() == "featured_content_squares") : ?>

      <?php get_template_part("template-parts/content-blocks/featured-content-squares"); ?>
      
    <?php elseif (get_row_layout() == "in_the_news") : ?>

      <?php get_template_part("template-parts/content-blocks/in-the-news"); ?>

    <?php elseif (get_row_layout() == "cta_block") : ?>

      <?php get_template_part("template-parts/content-blocks/cta-block"); ?>

    <?php elseif (get_row_layout() == "leadership_slider") : ?>

      <?php get_template_part("template-parts/content-blocks/leadership-slider"); ?>

    <?php elseif (get_row_layout() == "resources") : ?>

      <?php get_template_part("template-parts/content-blocks/resources"); ?>

    <?php elseif (get_row_layout() == "icon_cards") : ?>

      <?php get_template_part("template-parts/content-blocks/icon-cards"); ?>

    <?php elseif (get_row_layout() == "cards") : ?>

      <?php get_template_part("template-parts/content-blocks/cards"); ?>

    <?php endif; ?>

  <?php endwhile; ?>
<?php endif; ?>