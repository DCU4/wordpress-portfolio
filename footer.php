</main>
<footer class="site-footer">

  <section class="footer-grid footer-menu-wrapper container">

    <nav class="navigation">
      <?php
      wp_nav_menu(
        array(
          'theme_location' => 'footer-menu',
          'fallback_cb' => false
        )
      );
      ?>
    </nav>
  </section>

  <section class="copyright utility-footer-menu-wrapper container flex aic">
  
    <?php if ( has_nav_menu( 'utility-footer-menu' ) ) : ?>
      <nav class="navigation">
        <?php
        wp_nav_menu(
          array( 
            'theme_location' => 'utility-footer-menu',
            'fallback_cb' => false
          )
        );
        ?>
      </nav>
    <?php endif; ?>
    <nav class="navigation">
    <ul>
      <li>
        <a target="_blank" href="https://www.linkedin.com/in/dylan-connor/">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24" aria-label="LinkedIn">
            <path d="M19 0h-14c-2.76 0-5 2.24-5 5v14c0 2.76 2.24 5 5 5h14c2.76 0 5-2.24 5-5v-14c0-2.76-2.24-5-5-5zm-11.75 20h-3v-10h3v10zm-1.5-11.27c-.97 0-1.75-.79-1.75-1.76s.78-1.76 1.75-1.76 1.75.79 1.75 1.76-.78 1.76-1.75 1.76zm15.25 11.27h-3v-5.6c0-1.34-.03-3.07-1.87-3.07-1.87 0-2.16 1.46-2.16 2.97v5.7h-3v-10h2.88v1.36h.04c.4-.76 1.38-1.56 2.84-1.56 3.04 0 3.6 2 3.6 4.59v5.61z"/>
            </svg>
            <!-- LinkedIn -->
        </a>
      </li>
      <li>
        <a target="_blank" href="https://github.com/DCU4">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor"
            aria-label="GitHub">
            <path
              d="M12 0C5.37 0 0 5.4 0 12.07c0 5.33 3.44 9.85 8.21 11.45.6.11.82-.26.82-.58 0-.29-.01-1.05-.02-2.05-3.34.73-4.04-1.63-4.04-1.63-.55-1.4-1.34-1.77-1.34-1.77-1.09-.75.08-.74.08-.74 1.21.09 1.85 1.26 1.85 1.26 1.07 1.85 2.8 1.32 3.49 1.01.11-.79.42-1.32.76-1.62-2.66-.31-5.47-1.34-5.47-5.95 0-1.31.47-2.38 1.24-3.22-.12-.31-.54-1.56.12-3.25 0 0 1.01-.33 3.3 1.23a11.36 11.36 0 0 1 6 0C17.98 4.1 19 4.43 19 4.43c.67 1.69.25 2.94.12 3.25.77.84 1.24 1.91 1.24 3.22 0 4.62-2.81 5.63-5.48 5.94.43.37.81 1.1.81 2.22 0 1.61-.01 2.91-.01 3.3 0 .32.22.7.83.58A12.02 12.02 0 0 0 24 12.07C24 5.4 18.63 0 12 0z" />
          </svg>
          <!-- Github -->
        </a>
      </li>
      <li>
        <a target="_blank" href="mailto:DylanJConnor4@gmail.com">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"
            style="vertical-align:middle;margin-right:6px;">
            <path
              d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 2v.01L12 13 4 6.01V6h16zm0 12H4V8.99l8 6.99 8-6.99V18z"
              stroke="currentColor" stroke-width="1" fill="currentColor"/>
            </svg>
          <!-- Contact -->
        </a>
      </li>
    </ul>
  </nav>
  </section>

</footer>
<?php wp_footer(); ?>
</body>

</html>