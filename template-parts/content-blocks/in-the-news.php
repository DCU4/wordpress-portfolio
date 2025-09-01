<section id="in-the-news" class="gradient-lightblue-darkblue with-boxes">
  <?php for($i = 0; $i <= 2; $i++)  { ?>
    <img id="box-<?php echo $i; ?>" class="box" src="/wp-content/themes/portfolio/dist/img/box.svg">
  <?php } ?>
  <div class="waves-lightblue"></div>
  <div class="news-wrapper container">
  <h2>In The News</h2>
      <?php
      $news_list = get_sub_field('news_list');
      $args = array(
        'post_type' => 'post',
        'posts_per_page' => 8,
        'post_status' => 'publish',
      );
      if (isset($news_list)) {
        $args['post__in'] = $news_list;
      }
      $postslist = new WP_Query($args);
      if ($postslist->have_posts()) :?> 
      
      <div class="news-slider flexslider">
        <ul class="slides">
        <?php
        while ($postslist->have_posts()) : $postslist->the_post();
          $external_url = get_field('external_url');
          $link = $external_url ? $external_url : get_the_permalink();
          $target = $external_url ? '_blank' : '';
          $category = get_the_category();
        ?>

          <li class="news-post-content">
            <div class="news-post-content-wrapper">
            <?php if (has_post_thumbnail()) : ?>
              <div class="image-wrapper">
                <?php $image = wp_get_attachment_image_src(get_post_thumbnail_id(), '350x287'); ?>
                <a target="<?php echo $target; ?>" href="<?php echo $link; ?>">
                  <img loading="lazy" alt="<?php echo get_the_title(); ?>" src="<?php echo esc_url($image[0]); ?>" />
                </a>
              </div>
            <?php endif; ?>
            <div class="news-title-wrapper">
              <p class="cat"><?php echo $category[0]->name; ?> </p>
              
              <a target="<?php echo $target; ?>" href="<?php echo $link; ?>">
                <h3 class="news-title"><?php echo get_the_title(); ?></h3>
              </a>
            </div>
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
  <?php wp_reset_postdata();
      endif; ?>
  </div>
  
</section>