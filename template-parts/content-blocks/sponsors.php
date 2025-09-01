<section class="sponsors">
  <h2><?php echo get_sub_field('title') ?></h2>
  <?php if (have_rows("sponsors_list")) : ?>
    <div class="sponsors-list">
      <?php while (have_rows("sponsors_list")) : the_row();
        $image = get_sub_field('sponsor_logo');
      ?>

        <div class="sponsor-icon">
          <img loading="lazy" src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
        </div>

      <?php endwhile; ?>
    </div>
  <?php endif; ?>
</section>