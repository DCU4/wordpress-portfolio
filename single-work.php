<?php
/**
 * The template for displaying a single work post
 *
 */
?>

<?php get_header(); ?>
<section class="single-work">
<?php if(have_posts()){ while (have_posts()) : the_post(); ?>
  <div class="single-work-content">
    <div class="container flex aic jcsb">
      <h1 class="work-title"><?php echo get_the_title(); ?></h1>
      <?php if (has_post_thumbnail( ) ): ?>
        <?php $image = wp_get_attachment_image_src( get_post_thumbnail_id( ), 'full' ); ?>
        <img alt="<?php echo get_the_title(); ?>" src="<?php echo esc_url( $image[0] ); ?>"/>
      <?php endif; ?>
    </div>
      <article>
        <?php the_content(); ?>
      </article>
    </div>
<?php endwhile; }?>


</section>


<?php get_footer(); ?>