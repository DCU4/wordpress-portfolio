<?php
/*
  Template Name: Homepage
  */
?>

<?php get_header(); ?>

<h1 class="visually-hidden">Portfolio Homepage</h1>

<?php 
if (have_posts()) {
  while (have_posts()) : the_post();  
    if (get_the_content()) {
      the_content();
    }
  endwhile;
}
?>



<?php get_footer(); ?>