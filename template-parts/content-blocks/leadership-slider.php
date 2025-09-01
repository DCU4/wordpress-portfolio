<?php
  $title = get_sub_field('title');
  $cta = get_sub_field('cta');
?>
<section class="leadership-slider-wrapper container">

  <h2><?php echo $title; ?></h2>

  <?php
  $leadership_list = get_sub_field('leadership_list');
  $args = array(
    'post_type' => 'board-leadership',
    'posts_per_page' => -1,
    'post_status' => 'publish',
    'order' => 'ASC',
    'orderby' => 'ID',
  );

  if (isset($leadership_list)) {
    $args['post__in'] = $leadership_list;
  }

  $postslist = new WP_Query($args);
  if ($postslist->have_posts()) : ?>
    <div class="leadership-slider flexslider">
      <ul class="slides">
        <?php
        while ($postslist->have_posts()) : $postslist->the_post();
        $position = get_field('position');
        ?> 
        <li class="leadership-post-content">
          <div class="leadership-post-content-wrapper">
            <?php if (has_post_thumbnail()) : ?>
              <div class="image-wrapper">
                <?php $image = wp_get_attachment_image_src(get_post_thumbnail_id(), '150x150'); ?>
                <a href="<?php the_permalink(); ?>">
                  <img loading="lazy" alt="<?php echo get_the_title(); ?>" src="<?php echo esc_url($image[0]); ?>" />
                </a>
              </div>
            <?php endif; ?>
            <a href="<?php the_permalink(); ?>">
              <h3 class="leadership-title"><?php echo get_the_title(); ?></h3>
            </a>
          </div>
        </li>
        <?php endwhile; ?>
      </ul>
      <div class="custom-arrows">
        <a href="#" class="flex-prev">Prev
          <svg xmlns="http://www.w3.org/2000/svg" width="17.978" height="12.584" viewBox="0 0 17.978 12.584">
            <path id="arrow-white" d="M13.685,5,12.418,6.267l4.117,4.126H2v1.8H16.535l-4.126,4.126,1.276,1.267,6.292-6.292Z" transform="translate(-2 -5)" fill="#fff"/>
          </svg>
        </a>
        <a href="#" class="flex-next">Next
          <svg xmlns="http://www.w3.org/2000/svg" width="17.978" height="12.584" viewBox="0 0 17.978 12.584">
            <path id="arrow-white" d="M13.685,5,12.418,6.267l4.117,4.126H2v1.8H16.535l-4.126,4.126,1.276,1.267,6.292-6.292Z" transform="translate(-2 -5)" fill="#fff"/>
          </svg>
        </a>
      </div>
    </div>
  <?php wp_reset_postdata(); endif; ?>
  <a class="button" href="<?php echo $cta['url'] ?>" target="<?php echo $cta['target']; ?>"><?php echo $cta['title'] ?: 'Learn More'; ?></a>

</section>