<?php

add_action( 'acf/init', 'register_video_details' );
function register_video_details() {
	if ( function_exists( 'acf_register_block_type' ) ) {
		acf_register_block_type( array(
			'name' 					=> 'video_details',
			'title' 				=> __( 'Video Details' ),
			'description' 			=> __( 'Displays additional video details' ),
			'category' 				=> 'formatting',
			'icon'					=> 'layout',
			'keywords'				=> array( 'video' ),
			'mode'					=> 'edit',
			'render_template'		=> 'template-parts/blocks/video-details.php',
		));
	}
}


add_action( 'acf/init', 'register_video_highlight' );
function register_video_highlight() {
	if ( function_exists( 'acf_register_block_type' ) ) {
		acf_register_block_type( array(
			'name' 					=> 'video_highlight',
			'title' 				=> __( 'Video Highlight' ),
			'description' 			=> __( 'Displays selected video, title, and description.' ),
			'category' 				=> 'formatting',
			'icon'					=> 'layout',
			'keywords'				=> array( 'video' ),
			'mode'					=> 'edit',
			'render_template'		=> 'template-parts/blocks/video-highlight.php',
		));
	}
}

add_action( 'acf/init', 'register_related_videos' );
function register_related_videos() {
	if ( function_exists( 'acf_register_block_type' ) ) {
		acf_register_block_type( array(
			'name' 					=> 'related_videos',
			'title' 				=> __( 'Related Videos' ),
			'description' 			=> __( 'Displays related videos by category of current video detail page.' ),
			'category' 				=> 'formatting',
			'icon'					=> 'layout',
			'keywords'				=> array( 'video' ),
			'mode'					=> 'edit',
			'render_template'		=> 'template-parts/blocks/related-videos.php',
		));
	}
}

add_action( 'acf/init', 'register_jw_frame' );
function register_jw_frame() {
	if ( function_exists( 'acf_register_block_type' ) ) {
		acf_register_block_type( array(
			'name' 					=> 'jw_frame',
			'title' 				=> __( 'JW Player' ),
			'description' 			=> __( 'Displays a video player.' ),
			'category' 				=> 'formatting',
			'icon'					=> 'layout',
			'keywords'				=> array( 'JW, Player' ),
			'mode'					=> 'edit',
			'render_template'		=> 'template-parts/blocks/jw-player.php',
		));
	}
}


add_action( 'acf/init', 'register_video_grid' );
function register_video_grid() {
	if ( function_exists( 'acf_register_block_type' ) ) {
		acf_register_block_type( array(
			'name' 					=> 'video_grid',
			'title' 				=> __( 'Video Grid' ),
			'description' 			=> __( 'Displays a video grid with optional categories and title. Categories will filter the videos.' ),
			'category' 				=> 'formatting',
			'icon'					=> 'layout',
			'keywords'				=> array( 'video, grid' ),
			'mode'					=> 'edit',
			'render_template'		=> 'template-parts/blocks/video-grid.php',
		));
	}
}


add_action( 'acf/init', 'register_faq_block' );
function register_faq_block() {

	if ( function_exists( 'acf_register_block_type' ) ) {

		// Register FAQ block
		acf_register_block_type( array(
			'name' 					=> 'faq',
			'title' 				=> __( 'FAQ' ),
			'description' 			=> __( 'A custom FAQ block with optional title.' ),
			'category' 				=> 'formatting',
			'icon'					=> 'layout',
			'keywords'				=> array( 'faq' ),
			'mode'					=> 'edit',
			// 'align'				=> 'wide',
			'render_template'		=> 'template-parts/blocks/faq.php',
		));

	}

}



// add_action( 'acf/init', 'register_hero_block' );
// function register_hero_block() {

// 	if ( function_exists( 'acf_register_block_type' ) ) {

// 		// Register Hero block
// 		acf_register_block_type( array(
// 			'name' 					=> 'hero',
// 			'title' 				=> __( 'Hero' ),
// 			'description' 			=> __( 'A custom Hero block.' ),
// 			'category' 				=> 'formatting',
// 			'icon'					=> 'layout',
// 			'keywords'				=> array( 'hero' ),
// 			'mode'					=> 'edit',
// 			// 'align'				=> 'wide',
// 			'render_template'		=> 'template-parts/blocks/hero.php',
// 			// 'render_callback'	=> 'hero_block_render_callback',
// 			// 'enqueue_style' 		=> get_template_directory_uri() . '/template-parts/blocks/hero/hero.css',
// 			// 'enqueue_script' 	=> get_template_directory_uri() . '/template-parts/blocks/hero/hero.js',
// 			// 'enqueue_assets' 	=> 'hero_block_enqueue_assets',
// 		));

// 	}

// }


add_action( 'acf/init', 'register_featured_intro_block' );
function register_featured_intro_block() {

	if ( function_exists( 'acf_register_block_type' ) ) {

		// Register Featured Intro block
		acf_register_block_type( array(
			'name' 					=> 'featured-intro',
			'title' 				=> __( 'Featured Intro' ),
			'description' 			=> __( 'A custom Featured Intro block.' ),
			'category' 				=> 'formatting',
			'icon'					=> 'layout',
			'keywords'				=> array( 'featured', 'intro' ),
			'mode'					=> 'edit',
			// 'align'				=> 'wide',
			'render_template'		=> 'template-parts/blocks/featured-intro.php',
			// 'render_callback'	=> 'featured_intro_block_render_callback',
			// 'enqueue_style' 		=> get_template_directory_uri() . '/template-parts/blocks/featured-intro/featured-intro.css',
			// 'enqueue_script' 	=> get_template_directory_uri() . '/template-parts/blocks/featured-intro/featured-intro.js',
			// 'enqueue_assets' 	=> 'featured_intro_block_enqueue_assets',
		));

	}

}


// add_action( 'acf/init', 'register_fast_facts_block' );
// function register_fast_facts_block() {

// 	if ( function_exists( 'acf_register_block_type' ) ) {

// 		// Register Fast Facts block
// 		acf_register_block_type( array(
// 			'name' 					=> 'fast-facts',
// 			'title' 				=> __( 'Fast Facts' ),
// 			'description' 			=> __( 'A custom Fast Facts block.' ),
// 			'category' 				=> 'formatting',
// 			'icon'					=> 'layout',
// 			'keywords'				=> array( 'fast', 'facts' ),
// 			'mode'					=> 'edit',
// 			// 'align'				=> 'wide',
// 			'render_template'		=> 'template-parts/blocks/fast-facts.php',
// 			// 'render_callback'	=> 'fast_facts_block_render_callback',
// 			// 'enqueue_style' 		=> get_template_directory_uri() . '/template-parts/blocks/fast-facts/fast-facts.css',
// 			// 'enqueue_script' 	=> get_template_directory_uri() . '/template-parts/blocks/fast-facts/fast-facts.js',
// 			// 'enqueue_assets' 	=> 'fast_facts_block_enqueue_assets',
// 		));

// 	}

// }


// add_action( 'acf/init', 'register_standout_message_block' );
// function register_standout_message_block() {

// 	if ( function_exists( 'acf_register_block_type' ) ) {

// 		// Register Standout Message block
// 		acf_register_block_type( array(
// 			'name' 					=> 'standout-message',
// 			'title' 				=> __( 'Standout Message' ),
// 			'description' 			=> __( 'A custom Standout Message block.' ),
// 			'category' 				=> 'formatting',
// 			'icon'					=> 'layout',
// 			'keywords'				=> array( 'standout', 'message' ),
// 			'mode'					=> 'edit',
// 			// 'align'				=> 'wide',
// 			'render_template'		=> 'template-parts/blocks/standout-message.php',
// 			// 'render_callback'	=> 'standout_message_block_render_callback',
// 			// 'enqueue_style' 		=> get_template_directory_uri() . '/template-parts/blocks/standout-message/standout-message.css',
// 			// 'enqueue_script' 	=> get_template_directory_uri() . '/template-parts/blocks/standout-message/standout-message.js',
// 			// 'enqueue_assets' 	=> 'standout_message_block_enqueue_assets',
// 		));

// 	}

// }


// add_action( 'acf/init', 'register_copy_with_form_block' );
// function register_copy_with_form_block() {

// 	if ( function_exists( 'acf_register_block_type' ) ) {

// 		// Register Copy With Form block
// 		acf_register_block_type( array(
// 			'name' 					=> 'copy-with-form',
// 			'title' 				=> __( 'Copy With Form' ),
// 			'description' 			=> __( 'A custom Copy With Form block.' ),
// 			'category' 				=> 'formatting',
// 			'icon'					=> 'layout',
// 			'keywords'				=> array( 'copy', 'with', 'form' ),
// 			'mode'					=> 'edit',
// 			// 'align'				=> 'wide',
// 			'render_template'		=> 'template-parts/blocks/copy-with-form.php',
// 			// 'render_callback'	=> 'copy_with_form_block_render_callback',
// 			// 'enqueue_style' 		=> get_template_directory_uri() . '/template-parts/blocks/copy-with-form/copy-with-form.css',
// 			// 'enqueue_script' 	=> get_template_directory_uri() . '/template-parts/blocks/copy-with-form/copy-with-form.js',
// 			// 'enqueue_assets' 	=> 'copy_with_form_block_enqueue_assets',
// 		));

// 	}

// }


// add_action( 'acf/init', 'register_cards_slider_block' );
// function register_cards_slider_block() {

// 	if ( function_exists( 'acf_register_block_type' ) ) {

// 		// Register Cards Slider block
// 		acf_register_block_type( array(
// 			'name' 					=> 'cards-slider',
// 			'title' 				=> __( 'Cards Slider' ),
// 			'description' 			=> __( 'A custom Cards Slider block.' ),
// 			'category' 				=> 'formatting',
// 			'icon'					=> 'layout',
// 			'keywords'				=> array( 'three', 'column', 'cards' ),
// 			'mode'					=> 'edit',
// 			// 'align'				=> 'wide',
// 			'render_template'		=> 'template-parts/blocks/cards-slider.php',
// 			// 'render_callback'	=> 'two_column_cards_block_render_callback',
// 			// 'enqueue_style' 		=> get_template_directory_uri() . '/template-parts/blocks/two-column-cards/two-column-cards.css',
// 			// 'enqueue_script' 	=> get_template_directory_uri() . '/template-parts/blocks/two-column-cards/two-column-cards.js',
// 			// 'enqueue_assets' 	=> 'two_column_cards_block_enqueue_assets',
// 		));

// 	}

// }



add_action( 'acf/init', 'register_featured_media_and_text_block' );
function register_featured_media_and_text_block() {

	if ( function_exists( 'acf_register_block_type' ) ) {

		// Register Featured Media and Text block
		acf_register_block_type( array(
			'name' 					=> 'featured-media-and-text',
			'title' 				=> __( 'Featured Media and Text' ),
			'description' 			=> __( 'A custom Featured Media and Text block.' ),
			'category' 				=> 'formatting',
			'icon'					=> 'layout',
			'keywords'				=> array( 'featured', 'media', 'and', 'text' ),
			'mode'					=> 'edit',
			'render_template'		=> 'template-parts/blocks/featured-media-and-text.php',
		));

	}

}


add_action( 'acf/init', 'register_image_with_mobile_option' );
function register_image_with_mobile_option() {

	if ( function_exists( 'acf_register_block_type' ) ) {

		// Register Image with Mobile option block
		acf_register_block_type( array(
			'name' 					=> 'image-with-mobile-option',
      'title' 				=> __( 'Image with Mobile option' ),
			'description' 			=> __( 'A custom Image with Mobile option block.' ),
			'category' 				=> 'formatting',
			'icon'					=> 'layout',
			'keywords'				=> array( 'mobile', 'image', 'option' ),
			'mode'					=> 'edit',
			'render_template'		=> 'template-parts/blocks/image-with-mobile-option.php',
		));

	}

}


// add_action( 'acf/init', 'register_logo_carousel_block' );
// function register_logo_carousel_block() {

// 	if ( function_exists( 'acf_register_block_type' ) ) {

// 		// Register Logo Carousel block
// 		acf_register_block_type( array(
// 			'name' 					=> 'logo-carousel',
// 			'title' 				=> __( 'Logo Carousel' ),
// 			'description' 			=> __( 'A custom Logo Carousel block.' ),
// 			'category' 				=> 'formatting',
// 			'icon'					=> 'layout',
// 			'keywords'				=> array( 'logo', 'carousel' ),
// 			'mode'					=> 'edit',
// 			// 'align'				=> 'wide',
// 			'render_template'		=> 'template-parts/blocks/logo-carousel.php',
// 			// 'render_callback'	=> 'logo_carousel_block_render_callback',
// 			// 'enqueue_style' 		=> get_template_directory_uri() . '/template-parts/blocks/partners-slider/partners-slider.css',
// 			// 'enqueue_script' 	=> get_template_directory_uri() . '/template-parts/blocks/partners-slider/partners-slider.js',
// 			// 'enqueue_assets' 	=> 'logo_carousel_block_enqueue_assets',
// 		));

// 	}

// }


// add_action( 'acf/init', 'register_post_type_cards_block' );
// function register_post_type_cards_block() {

// 	if ( function_exists( 'acf_register_block_type' ) ) {

// 		// Register Post Type Cards block
// 		acf_register_block_type( array(
// 			'name' 					=> 'post-type-cards',
// 			'title' 				=> __( 'Post Type Cards' ),
// 			'description' 			=> __( 'A custom Post Type Cards block.' ),
// 			'category' 				=> 'formatting',
// 			'icon'					=> 'layout',
// 			'keywords'				=> array( 'post', 'type', 'cards' ),
// 			'mode'					=> 'edit',
// 			// 'align'				=> 'wide',
// 			'render_template'		=> 'template-parts/blocks/post-type-cards.php',
// 			// 'render_callback'	=> 'post_type_cards_block_render_callback',
// 			// 'enqueue_style' 		=> get_template_directory_uri() . '/template-parts/blocks/post-type-cards/post-type-cards.css',
// 			// 'enqueue_script' 	=> get_template_directory_uri() . '/template-parts/blocks/post-type-cards/post-type-cards.js',
// 			// 'enqueue_assets' 	=> 'post_type_cards_block_enqueue_assets',
// 		));

// 	}

// }
