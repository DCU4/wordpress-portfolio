<?php
/*
  Template Name: Light Theme
  */
?>

<?php get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

    <section class="header">
      <header>
        <?php if (has_post_thumbnail()) : ?>
          <div class="image-wrapper">
            <?php $image = wp_get_attachment_image_src(get_post_thumbnail_id(), '1440x420'); ?>
            <img loading="lazy" alt="<?php echo esc_attr(get_the_title()); ?>" src="<?php echo esc_url($image[0]); ?>" />
          </div>
        <?php endif; ?>
        <div class="header-copy-wrapper">
          <h1><?php the_title(); ?></h1>
        </div>
      </header>
    </section>
    <article>
      <?php the_content(); ?>
    </article>

<?php endwhile;
endif; ?>


<?php get_footer(); ?>