<?php

/**
 * The template for displaying a single post
 *
 */
?>


<?php get_header(); ?>

<section class="single-post-wrapper">

  <article>
    <?php the_content(); ?>
  </article>

</section>


<?php get_footer(); ?>