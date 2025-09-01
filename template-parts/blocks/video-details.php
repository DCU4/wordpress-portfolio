<?php

/**
 * Block template file: template-parts/blocks/video-details.php
 *
 * Video Detail Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

$url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
$post_id = url_to_postid($url);
?>

<section class="video-detail-block">
  
  <?php echo get_template_part('template-parts/jw-player'); ?>

  <div class="container">
    <div class="single-video-details flex aic jcsb">
      <div class="info">
        <?php if (!empty(get_the_category($post_id)) && isset(get_the_category($post_id)[0])): ?>
          <p class="small-tag"><?php echo esc_html( get_the_category($post_id)[0]->name ); ?></p>
        <?php endif; ?>
        <h1><?php echo esc_html( get_the_title($post_id) ); ?></h1>
        <div class="video-desc">
          <?php
          if (get_field('video_description')): ?>
            <?php echo wp_kses_post( get_field('video_description') ); ?>
          <?php endif; ?>
          <!-- <button>... more</button> -->
        </div>

        <p class="video-date-length">
          <time datetime="<?php echo esc_attr( get_the_date('', $post_id) ); ?>"><?php echo esc_html( get_the_date('', $post_id) ); ?></time>
          <?php if (get_field('video_length')): ?>
            | <?php echo esc_html( get_field('video_length') ); ?>
          <?php endif; ?>
        </p>

      </div>

      <?php get_template_part('template-parts/share-post'); ?>

    </div>
  </div>
</section>