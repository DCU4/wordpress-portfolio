<?php

// VIDEOS AJAX FILTER
function videos_ajax_filter() {

  if (!isset($_POST['video_grid_nonce']) || !wp_verify_nonce($_POST['video_grid_nonce'], 'video_grid_nonce')) {
    wp_send_json_error('Invalid nonce');
    die();
  }

  $page = (get_query_var('paged')) ? get_query_var('paged') : 1;
  $number_of_videos = isset($_POST['number_of_videos']) ? intval($_POST['number_of_videos']) : 8;

  // default
  $args = array(
    'post_type' => 'video',
    'posts_per_page' => $number_of_videos,
    'post_status' => 'publish',
    'paged' => $page
  );

  if (isset($_POST['video_cats']) && $_POST['video_cats'] !== '') {
    $cat_id = isset($_POST['video_cats']) ? array_map('sanitize_text_field', (array) $_POST['video_cats']) : [];
    if (!empty($cat_id)) {
      $args['tax_query'][] = array(
        'taxonomy' => 'category',
        'field'    => 'term_id',
        'terms'    => $cat_id,
        'operator' => 'IN',
      );
    }
  }

  if (isset($_POST['pre_filtered_cats'])) {
    $pre_filtered_cats = isset($_POST['pre_filtered_cats']) ? array_map('sanitize_text_field', (array) $_POST['pre_filtered_cats']) : [];
    if (!empty($pre_filtered_cats)) {
      $args['tax_query'][] = array(
        'taxonomy' => 'category',
        'field'    => 'term_id',
        'terms'    => $pre_filtered_cats,
        'operator' => 'IN',
      );
    }
  }

  $query = new WP_Query($args);
  if ($query->have_posts()) : ?>
    <div class="video-grid animate-this-in animated">
      <span class="spinner"></span>
      <?php
      while ($query->have_posts()) : $query->the_post(); ?>
        <div class="grid-item">
          <?php get_template_part("template-parts/video-card"); ?>
        </div>
      <?php endwhile; ?>
    </div>

    <div class="pagination" data-number-of-videos="<?php echo esc_attr($number_of_videos); ?>">
      <?php

      echo paginate_links(array(
        'total'        => $query->max_num_pages,
        'current'      => max(1, $page),
        'format'       => '?paged=%#%',
        'type'         => 'plain',
        'show_all'     => false,
        'prev_next'    => true,
        'prev_text'    => sprintf('%1$s', __('Back', 'text-domain')),
        'next_text'    => sprintf('%1$s', __('Next', 'text-domain')),
      ));
      ?>
    </div>
  <?php
  else :
    ob_start();
  ?>
    <span class="spinner visually-hidden"></span>
    <p>Sorry, there are no videos available within the categories selected.</p>
  <?php
    $content = ob_get_clean();
    echo $content;
  endif;
  die();
}

add_action('wp_ajax_videos_filter', 'videos_ajax_filter'); // wp_ajax_{ACTION HERE} 
add_action('wp_ajax_nopriv_videos_filter', 'videos_ajax_filter');


function videos_ajax_pagination() {

  if (!isset($_POST['video_grid_nonce']) || !wp_verify_nonce($_POST['video_grid_nonce'], 'video_grid_nonce')) {
    wp_send_json_error('Invalid nonce');
    die();
  }

  $page = isset($_POST['page']) ? intval($_POST['page']) : 1;
  $filter_data = $_POST['filter_data'];
  $decoded_string = urldecode($filter_data);
  parse_str($decoded_string, $parsed_array);
  $videos_cats = isset($parsed_array['videos_cats']) ? $parsed_array['videos_cats'] : null;

  $number_of_videos = isset($_POST['number_of_videos']) ? intval($_POST['number_of_videos']) : 8;

  // default
  $args = array(
    'post_type' => 'video',
    'posts_per_page' => $number_of_videos,
    'post_status' => 'publish',
    'paged' => $page
  );

  if (isset($videos_cats) && !empty($videos_cats)) {
    if (isset($_POST['video_cats'])) {
      $cat_id = isset($_POST['video_cats']) ? array_map('sanitize_text_field', (array) $_POST['video_cats']) : [];
      if (!empty($cat_id)) {
        $args['tax_query'][] = array(
          'taxonomy' => 'category',
          'field'    => 'term_id',
          'terms'    => $cat_id,
          'operator' => 'IN',
        );
      }
    }
  }

  if (isset($_POST['pre_filtered_cats'])) {
    $pre_filtered_cats = isset($_POST['pre_filtered_cats']) ? array_map('sanitize_text_field', (array) $_POST['pre_filtered_cats']) : [];
    if (!empty($pre_filtered_cats)) {
      $args['tax_query'][] = array(
        'taxonomy' => 'category',
        'field'    => 'term_id',
        'terms'    => $pre_filtered_cats,
        'operator' => 'IN',
      );
    }
  }

  $query = new WP_Query($args);
  if ($query->have_posts()) :
  ?>

    <div class="video-grid animate-this-in animated">
      <span class="spinner"></span>
      <?php
      while ($query->have_posts()) : $query->the_post(); ?>
        <div class="grid-item">
          <?php get_template_part("template-parts/video-card"); ?>
        </div>
      <?php endwhile; ?>
    </div>
    <div class="pagination" data-number-of-videos="<?php echo esc_attr($number_of_videos); ?>">
      <?php
      echo paginate_links(array( 
        'total'        => $query->max_num_pages,
        'current'      => max(1, $page),
        'format'       => '?paged=%#%',
        'type'         => 'plain',
        'prev_next'    => true,
        'prev_text'    => sprintf('%1$s', __('Back', 'text-domain')),
        'next_text'    => sprintf('%1$s', __('Next', 'text-domain')),
        'show_all'     => false
      ));
      ?>
    </div>
<?php
  endif;
  die();
}

add_action('wp_ajax_videos_ajax_pagination', 'videos_ajax_pagination');
add_action('wp_ajax_nopriv_videos_ajax_pagination', 'videos_ajax_pagination');
