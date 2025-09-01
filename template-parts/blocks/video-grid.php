<?php

/**
 * Block template file: template-parts/blocks/video-grid.php
 *
 * Video Grid Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */


$cats = get_field('categories');
$pre_filtered_cats = get_field('pre_filtered_categories');
$number_of_videos = get_field('number_of_videos') ?? 8;

$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
$args = array(
  'post_type' => 'video',
  'posts_per_page' => $number_of_videos ?? 8,
  'post_status' => 'publish',
  'paged' => $paged
);

if (!empty($pre_filtered_cats)) {
  $cat_ids = array(reset($pre_filtered_cats)->term_id);

  // if (!empty($cats)) {
  //   $cat_ids[] = reset($cats)->term_id;
  // }

  $args['tax_query'] = array(
    array(
      'taxonomy' => 'category',
      'field'    => 'term_id',
      'terms'    => $cat_ids,
      'operator' => 'IN',
    )
  );
}

?>

<section class="video-grid-block">
  <div class="container">
    <div class="flex jcsb aic filter-wrapper">
      <?php if (get_field('title')) { ?>
        <h2><?php the_field('title'); ?></h2>
      <?php } ?>

      <?php $nonce = wp_create_nonce('video_grid_nonce'); ?>
      <form id="video-grid-filter" action="<?php echo esc_url(site_url() . '/wp-admin/admin-ajax.php'); ?>" method="POST">
        <input type="hidden" name="video_grid_nonce" value="<?php echo esc_attr($nonce); ?>">
        <input type="hidden" name="number_of_videos" value="<?php echo esc_attr($number_of_videos); ?>">
        <input type="hidden" name="action" value="videos_filter">

        <?php if ($cats) { ?>
          <fieldset class="flex aic jcfe">
            <legend class="visually-hidden">Video Categories</legend>
            <?php if (empty($pre_filtered_cats)) { ?>
              <input
                checked
                class="visually-hidden"
                type="radio"
                name="video_cats"
                id="all"
                value="" />

              <label class="default-tag" for="all">
                All
              </label>
            <?php } ?>
            <?php
            $i = 0;
            foreach ($cats as $cat) {
            ?>
              <input
                <?php echo (!empty($pre_filtered_cats) && $i == 0) ? 'checked' : ''; ?>
                class="visually-hidden"
                type="radio"
                name="video_cats"
                id="<?php echo esc_attr($cat->slug); ?>"
                value="<?php echo esc_attr($cat->term_id); ?>" />

              <label class="default-tag" for="<?php echo esc_attr($cat->slug); ?>">
                <?php echo esc_html($cat->name); ?>
              </label>

            <?php $i++;
            }  ?>
          </fieldset>
        <?php } ?>

        <?php if (!empty($pre_filtered_cats)) { ?>
          <input type="hidden" name="pre_filtered_cats" value="<?php echo implode(',', wp_list_pluck($pre_filtered_cats, 'term_id')); ?>">
        <?php } ?>
        <button class="visually-hidden" aria-label="filter">Filter</button>
      </form>

    </div>


    <div class="video-grid-container">
      <div id="results">
        <?php
        $postslist = new WP_Query($args);
        if ($postslist->have_posts()) : ?>
          <div class="video-grid">
            <span class="spinner"></span>
            <?php
            while ($postslist->have_posts()) : $postslist->the_post(); ?>

              <div class="grid-item">
                <?php get_template_part("template-parts/video-card"); ?>
              </div>
            <?php endwhile; ?>
          </div>
          <div class="pagination" data-number-of-videos="<?php echo esc_attr($number_of_videos); ?>">
            <?php
            echo paginate_links(array(
              'total'        => $postslist->max_num_pages,
              'current'      => max(1, $paged),
              'format'       => '?paged=%#%',
              'type'         => 'plain',
              'prev_next'    => true,
              'prev_text'    => sprintf('%1$s', __('Back', 'text-domain')),
              'next_text'    => sprintf('%1$s', __('Next', 'text-domain')),
              'show_all'     => false
            ));
            ?>
          </div>
        <?php wp_reset_postdata();
        endif; ?>
      </div>
    </div>
  </div>
</section>