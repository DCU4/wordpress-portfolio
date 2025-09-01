<?php if (have_rows("resources")) : ?>
  <section class="resources container" id="resources">
      <?php while (have_rows("resources")) : the_row();
        $image = get_sub_field('image');
        $title = get_sub_field('title');
        $description = get_sub_field('description');
        $link = get_sub_field('link');
      ?>
        <div class="single-resource-card">
          <div class="image-wrapper">
            <a href=" <?php echo $link['url'] ?>" target="<?php echo $link['target'] ?>">
              <img loading="lazy" src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
            </a>
          </div>
          <div class="resource-info-wrapper"">
            <a href=" <?php echo $link['url'] ?>" target="<?php echo $link['target'] ?>">
              <h3><?php echo $title; ?></h3>
            </a>
            <p><?php echo $description; ?></p>
            <a class="arrow-link arrow-blue" href="<?php echo $link['url'] ?>" target="<?php echo $link['target'] ?>"><?php echo $link['title'] ?: 'Learn More' ?></a>
          </div>
        </div>
      <?php endwhile; ?>
  </section>
<?php endif; ?>