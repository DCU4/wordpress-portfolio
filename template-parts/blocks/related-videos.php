<?php

/**
 * Block template file: template-parts/blocks/related-videos.php
 *
 * Related Videos Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */
?>
<?php
$url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
$post_id = url_to_postid($url);
$number_of_videos = get_field('number_of_videos');

$args = array(
  'post_type' => 'video',
  'posts_per_page' => $number_of_videos ?? 4,
  'post__not_in' => array($post_id), //exclude currently viewing post
  'tax_query' => array(
    array(
      'taxonomy' => 'category',
      'field' => 'term_id',
      'terms' => wp_get_post_categories($post_id),
      'operator' => 'AND'
    )
  ),
);

$postslist = new WP_Query($args);
if ($postslist->have_posts()) : ?>
  <section class="related-videos">
    <div class="container">
      <h2><?php echo esc_html( get_field('title') ); ?></h2>
      <div class="related-videos-posts">
        <?php
        while ($postslist->have_posts()) : $postslist->the_post();
          get_template_part("template-parts/video-card");
        endwhile;
        wp_reset_postdata(); ?>
      </div>
    </div>
  </section>
<?php endif; ?>