<?php

require_once locate_template('/functions/enqueue.php');
require_once locate_template('/functions/setup.php');
require_once locate_template('/functions/navmenus.php');
require_once locate_template('/functions/filter.php');
require_once locate_template('/functions/post-types.php');
require_once locate_template('/functions/helpers.php');
// require_once locate_template('/functions/widgets.php');
require_once locate_template('/functions/image-sizes.php');
require_once locate_template('/functions/blocks.php');
require_once locate_template('/functions/ajax/videos-filter.php');



function add_style_select_buttons($buttons) {
  array_unshift($buttons, 'styleselect');
  return $buttons;
}
// Register our callback to the appropriate filter
add_filter('mce_buttons_2', 'add_style_select_buttons');

//add custom styles to the WordPress editor
function portfolio_editor_custom_styles($init_array) {
  $style_formats = array(
    array(
      'title' => 'Primary button',
      'selector' => 'a',
      'classes' => 'button-primary',
      'wrapper' => false,
    ),
    array(
      'title' => 'Secondary button',
      'selector' => 'a',
      'classes' => 'button-secondary',
      'wrapper' => false,
    ),
    array(
      'title' => 'Ghost Primary button',
      'selector' => 'a',
      'classes' => 'button-primary-ghost',
      'wrapper' => false,
    ),
    array(
      'title' => 'Small Pill',
      'selector' => 'p',
      'classes' => 'cat-date',
      'wrapper' => false,
    ),
    array(
      'title' => 'Small Pill Navy',
      'selector' => 'p',
      'classes' => 'small-pill-navy',
      'wrapper' => false,
    )
  );
  $init_array['style_formats'] = json_encode($style_formats);

  $custom_colours = '
    "F1F1F8", "Gray",
    "FF6633", "Orange",
    "260CEF", "Bright Blue",
    "0D2894", "Blue",
    "0B173D", "Navy",
    "0D2847", "Grey Blue",
    "141F2E", "Dark Blue",
    "020B25", "Darker Blue",
    "9747FF", "Lavender",
    "7A31FF", "Purple",
    "5541F0", "Purple Blue"
  ';

  $init_array['textcolor_map'] = '['.$custom_colours.']';

  // change the number of rows in the grid if the number of colors changes
  // 8 swatches per row
  $init_array['textcolor_rows'] = 1;

  return $init_array;
}
add_filter('tiny_mce_before_init', 'portfolio_editor_custom_styles');

function portfolio_gutenberg_color_palette() {
  add_theme_support('editor-color-palette', array(
      array(
        'name'  => __('Gray', 'portfolio'),
        'slug'  => 'gray',
        'color' => '#F1F1F8',
      ),
      array(
        'name'  => __('Orange', 'portfolio'),
        'slug'  => 'orange',
        'color' => '#FF6633',
      ),
      array(
        'name'  => __('Bright Blue', 'portfolio'),
        'slug'  => 'bright-blue',
        'color' => '#260CEF',
      ),
      array(
        'name'  => __('Blue', 'portfolio'),
        'slug'  => 'blue',
        'color' => '#0D2894',
      ),
      array(
        'name'  => __('Navy', 'portfolio'),
        'slug'  => 'navy',
        'color' => '#0B173D',
      ),
      array(
        'name'  => __('Grey Blue', 'portfolio'),
        'slug'  => 'grey-blue',
        'color' => '#0D2847',
      ),
      array(
        'name'  => __('Dark Blue', 'portfolio'),
        'slug'  => 'dark-blue',
        'color' => '#141F2E',
      ),
      array(
        'name'  => __('Darker Blue', 'portfolio'),
        'slug'  => 'darker-blue',
        'color' => '#020B25',
      ),
      array(
        'name'  => __('Lavender', 'portfolio'),
        'slug'  => 'lavender',
        'color' => '#9747FF',
      ),
      array(
        'name'  => __('Purple', 'portfolio'),
        'slug'  => 'purple',
        'color' => '#7A31FF',
      ),
      array(
        'name'  => __('Purple Blue', 'portfolio'),
        'slug'  => 'purple-blue',
        'color' => '#5541F0',
      )
  ));
}
add_action('after_setup_theme', 'portfolio_gutenberg_color_palette');
add_theme_support('disable-custom-colors');

// regular wysiwyg color palette
// function my_mce4_options( $init ) {
//   $custom_colours = '
//       "F1F1F8", "Portfolio Grey",
//   ';

//   // build colour grid default+custom colors
//   $init['textcolor_map'] = '[' . $custom_colours . ']';

//   // change the number of rows in the grid if the number of colors changes
//   // 8 swatches per row
//   $init['textcolor_rows'] = 1;

//     return $init;
// }
// add_filter('tiny_mce_before_init', 'my_mce4_options');



// Move Yoast to bottom
function yoasttobottom() {
  return 'low';
}
add_filter('wpseo_metabox_prio', 'yoasttobottom');


function enable_svg_upload($upload_mimes) {
  $upload_mimes['svg'] = 'image/svg+xml';
  $upload_mimes['svgz'] = 'image/svg+xml';
  return $upload_mimes;
}
add_filter('upload_mimes', 'enable_svg_upload', 10, 1);


function wrap_classic_block($block_content, $block) {
  if (! empty($block_content) && ! ctype_space($block_content)) {
    // adding container wrapper to classic block
    if ($block['blockName'] === null) {
      $block_content = '<div class="container section">' . $block_content . '</div>';
    }
    // adding container wrapper to base gutenberg blocks
    if (
      $block['blockName'] === "core/paragraph" ||
      $block['blockName'] === "core/heading" ||
      $block['blockName'] === "core/list" ||
      $block['blockName'] === "core/buttons" ||
      $block['blockName'] === "core/columns" ||
      $block['blockName'] === "core/image"
    ) {
      $block_content = '<div class="container">' . $block_content . '</div>';
    }
  }
  return $block_content;
}
add_filter('render_block', 'wrap_classic_block', 10, 2);


add_filter('pre_option_rg_gforms_disable_css', '__return_true');


function include_work_post_type($query) {
  if (!is_admin() && $query->is_main_query() && is_category()) {
    $query->set('post_type', array('post', 'work'));
  }
}
add_action('pre_get_posts', 'include_work_post_type');

