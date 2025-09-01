<?php
function portfolio_setup_image_sizes() {

  add_image_size( '400x300', 400, 300, true );

  add_image_size( '720x406', 720, 406, true );

  add_image_size( '150x150', 150, 150, true );

  add_image_size( '1440x420', 1440, 420, true );

}

add_action( 'after_setup_theme', 'portfolio_setup_image_sizes' );
