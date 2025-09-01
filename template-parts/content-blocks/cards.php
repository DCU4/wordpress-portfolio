<section class="cards">
  <?php for($i = 0; $i <= 1; $i++)  { ?>
    <img id="box-<?php echo $i; ?>" class="box" src="/wp-content/themes/portfolio/dist/img/box.svg">
  <?php } ?>
  <div class="waves-lightblue"></div>
  <h2><?php echo get_sub_field('title'); ?></h2>
  <?php if (have_rows("cards")) : ?>
    <div class="cards-list">
      <?php while (have_rows("cards")) : the_row();
        $image = get_sub_field('image');
        $title = get_sub_field('title');
        $description = get_sub_field('description');
        $link = get_sub_field('link');
      ?>

        <div class="single-card">
          <div class="image-wrapper">
            <a href="<?php echo $link['url'] ?>" target="<?php echo $link['target'] ?>">
              <img loading="lazy" src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
            </a>
          </div>
          <div class="card-info">
            <a href="<?php echo $link['url'] ?>" target="<?php echo $link['target'] ?>">
              <h3><?php echo $title; ?></h3>
            </a>
            <p><?php echo $description; ?></p>
            <a class="arrow-link arrow-blue" href="<?php echo $link['url'] ?>" target="<?php echo $link['target'] ?>"><?php echo $link['title'] ?: 'Learn More' ?></a>
          </div>
        </div>

      <?php endwhile; ?>
    </div>
  <?php endif; ?>
</section>