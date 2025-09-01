<?php

// register main nav menu
function register_my_menus() {
  register_nav_menus(
    array(
      'header-menu' => __( 'Header Menu' ),
      'utility-header-menu' => __( 'Header Utility Menu' ),
      'footer-menu' => __( 'Footer Menu' ),
      'utility-footer-menu' => __( 'Footer Utility Menu' ),
    )
  );
}
add_action( 'init', 'register_my_menus' );


// add active class to current nav item
function special_nav_class ($classes, $item) {
  if (in_array('current-menu-item', $classes) ){
    $classes[] = 'active ';
  }
  return $classes;
}
add_filter('nav_menu_css_class' , 'special_nav_class' , 10 , 2);
