<div class="flex aic">

  <?php
  if (have_rows('social_media', 'options')): ?>
    <div class="social-icons flex aic">
      <?php
      while (have_rows('social_media', 'options')): the_row();
        $icon = get_sub_field('icon');
        $link = get_sub_field('link');
      ?>
        <?php if ($link) { ?>
          <a href="<?php echo esc_url($link); ?>" target="_blank">
            <img loading="lazy" src="<?php echo esc_url($icon['url']); ?>" alt="<?php echo esc_attr($icon['alt']); ?>" />
          </a>
        <?php } ?>
      <?php endwhile; ?>
    </div>

    <h4>Follow Us</h4>
  <?php
  endif; ?>
</div>