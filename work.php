<?php
/*
  Template Name: Work
  */
?>

<?php get_header(); ?>
<?php if (have_posts()) {
  while (have_posts()) : the_post(); ?>
    <section class="work-hero">
      <h1><?php the_title(); ?></h1>
    </section>
    <article class="work-content">
      <?php the_content(); ?>
    </article>
<?php endwhile;
} ?>
<section class="work-page">
  <div class="work-posts container grid-container cols-1-2-3">
    <?php
    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
    $args = array(
      'post_type' => 'work',
      'posts_per_page' => 6,
      'post_status' => 'publish',
      'paged'           => $paged,
    );
    $postslist = new WP_Query($args);
    if ($postslist->have_posts()) :
      while ($postslist->have_posts()) : $postslist->the_post();
    ?>

        <?php get_template_part('template-parts/card'); ?>

      <?php endwhile; ?>
  </div>
  <!-- <div class="pagination">
        <?php
        // echo paginate_links( array(
        //     'base'         => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
        //     'total'        => $postslist->max_num_pages,
        //     'current'      => max( 1, get_query_var( 'paged' ) ),
        //     'format'       => '?paged=%#%',
        //     'show_all'     => true,
        //     'type'         => 'plain',
        //     'end_size'     => 3,
        //     'mid_size'     => 2,
        //     'prev_next'    => true,
        //     'prev_text'    => sprintf( '<i></i> %1$s', __( '<', 'text-domain' ) ),
        //     'next_text'    => sprintf( '%1$s <i></i>', __( '>', 'text-domain' ) ),
        //     'add_args'     => false,
        //     'add_fragment' => '',
        // ) );
        ?>
      </div> -->
<?php wp_reset_postdata();
    endif; ?>

</section>

<?php get_footer(); ?>