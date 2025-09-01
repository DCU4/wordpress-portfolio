<?php 
  $body_copy = get_sub_field('standard_body_copy');
  $narrower_width = get_sub_field('narrower_width');
  $add_white_two_tone = get_sub_field('add_white_two_tone');
?>

<?php if( $add_white_two_tone[0] == 'yes') { ?>
  <div class="two-tone">
    <section class="container standard-body-copy <?php echo $narrower_width[0] == 'yes' ? 'narrow' : '' ?>">
      <?php 
        echo $body_copy;
      ?>
    </section>
  </div>
<?php } else { ?>
  <section class="container standard-body-copy <?php echo $narrower_width[0] == 'yes' ? 'narrow' : '' ?>">
    <?php 
      echo $body_copy;
    ?>
  </section>
<?php } ?>