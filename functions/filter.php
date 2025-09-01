<?php 

add_action('wp_ajax_news_loadmorebutton', 'news_loadmore_ajax_handler');
add_action('wp_ajax_nopriv_news_loadmorebutton', 'news_loadmore_ajax_handler');

function news_loadmore_ajax_handler() {
  $query_data = stripslashes( $_POST['query'] );
  $params = maybe_unserialize( $query_data );
	$params['paged'] = $_POST['page'] + 1; // we need next page to be loaded
  $params['posts_per_page'] = 9;
  $params['post_status'] = 'publish';

  $query = new WP_Query( $params );
	if( $query->have_posts() ) :
    while( $query->have_posts() ): $query->the_post();
    $external_publication = get_field('external_publication');
    $external_link = get_field('external_link');
    $link = $external_link != '' ? $external_link : get_the_permalink();
    $target = $external_link != '' ? '_blank' : '';
    $cat = $external_publication != '' ? $external_publication : get_the_terms($query->ID, 'category')[0]->name;
    
    ob_start();
    ?>

      <div class="animate-this-up">
        <a class="single-news-post" target="<?php echo $target; ?>" href="<?php echo $link; ?>">
          <p class="cat header-label"><?php echo $cat; ?></p>
          <h3 class="news-title"><?php echo get_the_title(); ?></h3>
          <p class="date"><?php print get_the_date(); ?></p>
        </a>
      </div>
    
    <?php
    $content = ob_get_clean();
    echo $content;
    endwhile;
  endif;
  die();
}