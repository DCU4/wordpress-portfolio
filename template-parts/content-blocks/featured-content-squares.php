<?php 
  $title = get_sub_field('title');
?>

<section class="featured-content-squares">
  <?php if ($title): ?>
  <h2><?php the_sub_field('title'); ?></h2>
  <?php endif; ?>
  <?php if (have_rows("content_squares")) : ?>
    <div class="squares-row container">
    <?php while (have_rows("content_squares")) : the_row(); 
        $image = get_sub_field('image');
        $title = get_sub_field('title');
        $description = get_sub_field('description');
      ?>
      <div class="content-square" style="background-image:url('<?php echo $image['url']; ?>')">
        <h3><?php echo $title; ?></h3>
        <p><?php echo $description; ?></p>
      </div>
    <?php endwhile; ?>
    </div>
    <?php endif; ?>
</section>