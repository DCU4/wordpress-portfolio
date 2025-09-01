<?php 
  $pre_title = get_sub_field('pre_title');
  $title = get_sub_field('title');
  $subtitle = get_sub_field('subtitle');
  $cta = get_sub_field('cta');
?>

<section class="cta-block">
  <?php for($i = 0; $i <= 1; $i++)  { ?>
    <img id="box-<?php echo $i; ?>" class="box" src="/wp-content/themes/portfolio/dist/img/box.svg">
  <?php } ?>
  <div class="container">
    <?php if($pre_title){ ?>
      <p class="pre-title"><?php echo $pre_title; ?></p>
    <?php } ?>
    <?php if($title){ ?>
      <h2><?php echo $title; ?></h2>
    <?php } ?>
    <?php if($subtitle){ ?>
      <p><?php echo $subtitle; ?></p>
    <?php } ?>
    <a class="button" href="<?php echo $cta['url'] ?>" target="<?php echo $cta['target']; ?>"><?php echo $cta['title'] ?: 'Learn More'; ?></a>
  </div>
  <div class="light-blue-bg"></div>
</section>