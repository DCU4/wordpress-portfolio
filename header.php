<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title><?php echo esc_html(get_the_title()); ?></title>
  <link rel="preconnect" href="https://www.google.com">
  <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
  <link rel="preconnect" href="https://www.gstatic.com" crossorigin>
  <link rel="preload" href="https://fonts.googleapis.com/css2?family=Manrope:wght@100;300;400;500;700&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'" />
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

  <header class="site-header">
    <div class="utility-header-menu-wrapper">
      <div class="container">
        <nav class="navigation">
          <?php
          wp_nav_menu(
            array(
              'theme_location' => 'utility-header-menu',
              'fallback_cb' => false
            )
          );
          ?>
        </nav>
      </div>
    </div>

    <div class="header-menu-wrapper">

      <div class="container flex jcsb aic">
        <?php get_template_part('template-parts/custom-logo'); ?>

        <nav class="navigation">
          <button id="mobile-menu-button">
            <span></span>
            <span></span>
            <span></span>
          </button>

          <?php
          wp_nav_menu(
            array(
              'theme_location' => 'header-menu',
              'fallback_cb' => false
            )
          );
          ?>
        </nav>

      </div>
    </div>
  </header>
  <main>