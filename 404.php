<?php
/*
  404 not found template
  */
?>

<?php get_header(); ?>

<div class="container section">
  <div class="header">
    <header>
      <h1><?php echo esc_html__('Error 404', 'text-domain'); ?></h1>
    </header>
  </div>
  <p><?php echo esc_html__('The page you are looking for might have been removed, had its name changed or is temporarily unavailable', 'text-domain'); ?></p>
  <a href="<?php echo esc_url(home_url('/')); ?>" class="button-primary"><?php echo esc_html__('Return to Homepage', 'text-domain'); ?></a>
</div>

<?php get_footer(); ?>