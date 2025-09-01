<?php

function portfolio_scripts() {

  // wp_enqueue_style('slick-style', get_template_directory_uri() . '/src/js/libs/slick/slick.min.css', array(), date("H:i:s"));
  // wp_enqueue_script('slick-script', get_template_directory_uri() . '/src/js/libs/slick/slick.min.js', array('jquery'), date("H:i:s"), true);
  // wp_enqueue_script('portfolio-slider-script', get_template_directory_uri() . '/dist/js/slider.min.js', array('jquery'), date("H:i:s"), true);

  wp_enqueue_style('portfolio-style', get_template_directory_uri() . '/dist/css/index.css', array(), date("H:i:s"));
  wp_enqueue_script('portfolio-script', get_template_directory_uri() . '/dist/js/index.js', array('jquery'), date("H:i:s"), true);

  // Ensure the script is localized after being enqueued
  wp_localize_script('portfolio-script', 'portfolio_ajax', array(
    'nonce' => wp_create_nonce('video_grid_nonce'),
    'ajax_url' => admin_url('admin-ajax.php'),
  ));
}

add_action( 'wp_enqueue_scripts', 'portfolio_scripts' );


function portfolio_admin_scripts() {
  wp_enqueue_style('portfolio-editor-styles', get_template_directory_uri() . '/src/css/custom-editor-styles.css'); // Adjust path as neededarray(), date("H:i:s"), 'all');
}
add_action('admin_enqueue_scripts', 'portfolio_admin_scripts');
