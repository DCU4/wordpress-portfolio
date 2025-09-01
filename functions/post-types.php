<?php

// WORK POST TYPE

function create_work_posttype() {
  register_post_type( 'work',
    array(
      'labels' => array(
        'name' => __( 'Work', 'textdomain' ),
        'singular_name' => __( 'Work', 'textdomain' ),
        'search_items'      => __( 'Search Work', 'textdomain' ),
        'all_items'         => __( 'All Work', 'textdomain' ),
        'parent_item'       => __( 'Parent Work', 'textdomain' ),
        'parent_item_colon' => __( 'Parent Work:', 'textdomain' ),
        'edit_item'         => __( 'Edit Work', 'textdomain' ),
        'update_item'       => __( 'Update Work', 'textdomain' ),
        'add_new_item'      => __( 'Add New Work', 'textdomain' ),
        'new_item_name'     => __( 'New Work Name', 'textdomain' ),
        'menu_name'         => __( 'Work', 'textdomain' ),
      ),
      'supports' => array(
        'title',
        'editor',
        'thumbnail',
        'revisions',
        'custom-fields',
      ),
      'public' => true,
      'has_archive' => true,
      'capability_type' => 'post',
      'show_in_rest' => true,
      'taxonomies'  => array( 'post_tag', 'category' ),
      'menu_icon' => 'dashicons-portfolio'
    )
  );
}

add_action( 'init', 'create_work_posttype' );
