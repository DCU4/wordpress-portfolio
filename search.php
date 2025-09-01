<?php get_header(); ?>


<section class="section">

  <div class="search-results container">
    <h1 class="visually-hidden">Search portfolio</h1>
    <?php
    $s = get_search_query();
    $args = array(
      's' => $s
    );

    $search_query = new WP_Query($args);
    if ($search_query->have_posts()) { ?>

      <div class="results-info">
        <h2><?php echo esc_html($search_query->post_count . " Search results for '" . $s . "'"); ?></h2>
      </div>
      <?php while ($search_query->have_posts()) : $search_query->the_post(); ?>
        <div class="search-post animate-this-up flex aic">
          <a href="<?php echo esc_url(get_the_permalink()); ?>" class="image-wrapper">
            <?php $image = wp_get_attachment_image_src(get_post_thumbnail_id(), '720x406');
            if ($image) : ?>
              <img loading="lazy" alt="<?php echo esc_attr(get_the_title()); ?>" src="<?php echo esc_url($image[0]); ?>" width="720" height="406" />
            <?php else : ?>
              <img class="fallback-img" loading="lazy" alt="Portfolio Logo" src="/wp-content/themes/portfolio/src/img/portfolio_TV_Logo_white_transparent.svg" width="720" height="406" />
            <?php endif; ?>
          </a>
          <div class="search-post-info">
            <h3><a href="<?php echo esc_url(get_the_permalink()); ?>"><?php echo esc_html(get_the_title()); ?> </a></h3>
            <div class="excerpt">
              <?php echo wp_kses_post(get_the_excerpt()); ?>
            </div>
          </div>
        </div>
      <?php endwhile;
      wp_reset_postdata();
    } else { ?>
      <p>Sorry, but nothing matched your search criteria. Please try again with some different keywords.</p>
    <?php } ?>
  </div>
</section>

<?php get_footer(); ?>