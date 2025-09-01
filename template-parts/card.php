
<div class="single-card">

  <div class="image-wrapper flex aic jcc">
    <a href="<?php echo get_the_permalink(); ?>">
      <?php $image = wp_get_attachment_image_src(get_post_thumbnail_id(), '720x406');
      if ($image) : ?>
        <img loading="lazy" alt="<?php echo get_the_title(); ?>" src="<?php echo esc_url($image[0]); ?>" width="720" height="406" />
     <?php endif; ?>
    </a>
  </div>
  <div class="single-card-info">
    <a href="<?php the_permalink(); ?>">
      <h3 class="card-title"><?php echo get_the_title(); ?></h3>
    </a>
    <p class="category"><?php echo get_the_category_list(' / ') ?></p>
  </div>
</div>