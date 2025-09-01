<section class="icon-actions gradient-lightblue-darkblue with-boxes">

<div id="box-wrapper">
  <?php for($i = 0; $i <= 4; $i++)  { ?>
    <img id="box-<?php echo $i; ?>" class="box" src="/wp-content/themes/portfolio/dist/img/box.svg">
  <?php } ?>
</div>

  <h2><?php echo the_sub_field('title'); ?></h2>
  <?php if (have_rows("icon_actions")) : ?>
    <div class="actions-list">
      <?php while (have_rows("icon_actions")) : the_row(); 
        $icon = get_sub_field('icon');
        $title = get_sub_field('title');
        $subtitle = get_sub_field('subtitle');
        $cta = get_sub_field('cta');
      ?>

        <div class="single-icon-action">
          <img loading="lazy" src="<?php echo $icon['url']; ?>" alt="<?php echo $icon['alt']; ?>">
          <h3><?php echo $title; ?> </h3>
          <p><?php echo $subtitle; ?></p>
          <a class="button" href="<?php echo $cta['url'] ?>" target="<?php echo $cta['target']; ?>"><?php echo $cta['title'] ?: 'Learn More'; ?></a>
        </div>

      <?php endwhile; ?>
    </div>
  <?php endif; ?>
</section>
