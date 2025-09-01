<?php

/**
 * Block template file: template-parts/blocks/video-highlight.php
 *
 * Video highlight Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

$id = 'video-highlight-' . $block['id'];
if (! empty($block['anchor'])) {
  $id = $block['anchor'];
}

$classes = 'video-highlight';
if (! empty($block['className'])) {
  $classes .= ' ' . $block['className'];
}
if (! empty($block['align'])) {
  $classes .= ' align' . $block['align'];
}

$video_select = get_field('video_select');
$jw_player_id = get_block_data($video_select);
$playlist_or_single_media_video = get_block_data($video_select, 'acf/video-details', 'playlist_or_single_media_video');
$override_video_description = get_field('override_video_description');
$override_video_cta = get_field('override_video_cta');
$override_video_id = get_field('override_video_id');
$override_video_type = get_field('override_video_type');
$live_feed_embed = get_field('live_feed_embed');

if ($override_video_id != '') {
  $video_id = $override_video_id;
  $video_type = $override_video_type;
} else {
  $video_id = $jw_player_id;
  $video_type = $playlist_or_single_media_video;
}
?>

<div id="<?php echo esc_attr($id); ?>" class="<?php echo esc_attr($classes); ?>">
  <div class="container">

    <div class="jw-player">
      <?php
      if ($live_feed_embed != '' || $video_id != '') {
      ?>

        <div class="video-player">
          <div id="videoPlayer-<?php echo esc_attr($video_id); ?>">
            <?php if ($live_feed_embed != '') { ?>
              <div class="live-feed-wrapper">
                <?php echo $live_feed_embed; ?>
              </div>
            <?php } ?>
            <div class="image-wrapper">
              <img src="/wp-content/themes/portfolio/src/img/portfolio_TV_Logo_white_transparent.svg" alt="Portfolio Logo" class="fallback-img">
            </div>
            <p>Loading the player...</p>
          </div>
        </div>


        <?php if ($video_id != '' || $live_feed_embed != '') { ?>
          <svg id="play-btn" role="button" aria-label="play video" xmlns="http://www.w3.org/2000/svg" width="124" height="124" viewBox="0 0 124 124" fill="none">
            <rect x="0.5" y="0.5" width="123" height="123" rx="61.5" stroke="#FF6633" />
            <path d="M82 62L52 79.3205L52 44.6795L82 62Z" fill="#FF6633" />
          </svg>
          <?php
          if ($live_feed_embed == '') { ?>
            <script src="https://cdn.jwplayer.com/libraries/r4oHe9Yx.js"></script>
            <script>
              jwplayer("videoPlayer-<?php echo esc_js($video_id); ?>").setup({
                "playlist": 'https://cdn.jwplayer.com/v2/<?php echo esc_js($video_type); ?>/<?php echo esc_js($video_id); ?>?format=json',
              });
            </script>
        <?php }
        } ?>

        <script>
          jwplayer("videoPlayer-<?php echo esc_js($video_id); ?>").on('play', function() {
            document.querySelector('#videoPlayer-<?php echo esc_js($video_id); ?>').scrollIntoView({
              behavior: "smooth",
              block: "center"
            });
          })
          jwplayer("videoPlayer-<?php echo esc_js($video_id); ?>").on('pause', function() {
            document.querySelector('#videoPlayer-<?php echo esc_js($video_id); ?>').scrollIntoView({
              behavior: "smooth",
              block: "center"
            });
          })
          document.querySelector('.jw-player #play-btn').addEventListener('click', () => {
            const liveFeed = document.querySelector('.live-feed-wrapper');
            if (liveFeed) {
              liveFeed.querySelector('.jwplayer .jw-icon-playback').click();
            } else {
              jwplayer("videoPlayer-<?php echo esc_js($video_id); ?>").play();
            }
          });
        </script>

      <?php } ?>

    </div>
  </div>

  <div class="container">
    <div class="flex aic jcsb">
      <?php

      if ($video_select) :
      ?>
        <div class="video-highlight-info">
          <p class="cat-date">
            <span><?php echo esc_html(get_the_category($video_select)[0]->name); ?></span>
            <span>|</span>
            <span><?php echo esc_html(get_the_date('', $video_select)); ?></span>
          </p>
          <h2><?php echo esc_html(get_the_title($video_select)); ?></h2>
          <div class="video-excerpt">
            <?php echo wp_kses_post(get_the_excerpt($video_select)); ?>
          </div>
        </div>

        <div class="flex">
          <?php get_template_part('template-parts/share-post'); ?>
        </div>

      <?php else: ?>

        <?php if ($override_video_description): ?>
          <div class="video-highlight-info">
            <?php echo wp_kses_post($override_video_description); ?>
          </div>
        <?php endif; ?>

        <?php if ($override_video_cta): ?>
          <div class="flex">
            <?php get_template_part('template-parts/share-post'); ?>
            <a class="button-primary" href="<?php echo esc_url($override_video_cta['url']); ?>" target="<?php echo esc_attr($override_video_cta['target']); ?>"><?php echo esc_html($override_video_cta['title']); ?></a>
          </div>
        <?php endif; ?>

      <?php endif; ?>
    </div>
  </div>

</div>