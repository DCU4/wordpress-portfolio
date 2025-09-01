<?php
$image = get_sub_field('image');
$text = get_sub_field('text');
$cta = get_sub_field('cta');
$narrower_width = get_sub_field('narrower_width');
$darker_blue_background = get_sub_field('darker_blue_background');
?>
<section class="image-text-wrapper <?php echo $narrower_width[0] == 'yes' ? 'container' : '' ?> <?php echo $darker_blue_background[0] == 'yes' ? 'darker-blue' : '' ?>">
  <div class="image-wrapper image-reveal">
    <img loading="lazy" src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
  </div>
  <div class="text-wrapper">
    <div class="text">
      <?php echo $text; ?>
      <a class="arrow-link <?php echo $darker_blue_background[0] == 'yes' ? 'arrow-dark-blue' : 'arrow-blue' ?>" href="<?php echo $cta['url'] ?>" target="<?php echo $cta['target']; ?>"><?php echo $cta['title'] ?: 'Learn More' ?></a>
    </div>
  </div>
</section>