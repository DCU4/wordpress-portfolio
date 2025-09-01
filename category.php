<?php get_header(); ?>

<section class="container section">
  <h1><?php echo esc_html(single_cat_title('', false)); ?></h1>
  <?php 
  if (have_posts()) {
    while (have_posts()) : the_post();  
      get_template_part('template-parts/video-card');
    endwhile;
  } else { ?>
     <p>The page you are looking for might have been removed, had its name changed or is temporarily unavailable</p>
     <a href="/" class="button-primary">Return to Homepage</a>
  <?php }
  ?>
</section>

<?php get_footer(); ?>