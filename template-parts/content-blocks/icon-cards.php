<section class="icon-cards">
  <?php if (have_rows("icon_cards")) : ?>
    <div class="icon-cards-list">
      <?php while (have_rows("icon_cards")) : the_row();
        $icon = get_sub_field('icon');
        $title = get_sub_field('title');
        $description = get_sub_field('description');
        $cta = get_sub_field('cta');
      ?>

        <div class="single-icon-card">
          <div class="image-wrapper ">
            <img loading="lazy" src="<?php echo $icon['url']; ?>" alt="<?php echo $icon['alt']; ?>">
          </div>
          <div class="card-info">
            <h3><?php echo $title; ?></h3>
            <p><?php echo $description; ?></p>
            <a class="button" href="<?php echo $cta['url'] ?>" target="<?php echo $cta['target'] ?>"><?php echo $cta['title'] ?: 'Learn More' ?></a>
          </div>
        </div>

      <?php endwhile; ?>
    </div>
  <?php endif; ?>
</section>