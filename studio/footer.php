<footer class="footer" id="footer">
  <div class="footer-content">
    <div class="footer-content-left">
      <div class="logo footer">
        <a href="<?php echo home_url('/'); ?>"> <?php bloginfo('name'); ?></a>
      </div>
      <nav class="footer-nav">
        <?php
            wp_nav_menu([
              'theme_location' => 'primary_menu',
              'container' => false,
              'menu_class' => 'menu'
            ]);
            ?>
      </nav>
    </div>
    <div class="footer-content-right">
      <div class="social-icon">
        <a href="#" target="_blank">
          <img src="<?php echo get_theme_file_uri('/images/facebook.svg');?>" alt="facebook" />
        </a>
        <a href="#" target="_blank">
          <img src="<?php echo get_theme_file_uri('/images/x.svg');?>" alt="x" />
        </a>
        <a href="#" target="_blank">
          <img src="<?php echo get_theme_file_uri('/images/pintrest.svg');?>" alt="pintrest" />
        </a>
        <a href="#" target="_blank">
          <img src="<?php echo get_theme_file_uri('/images/insta.svg');?>" alt="instagram" />
        </a>
      </div>
      <p>
        © <span class="year">2021</span> <?php bloginfo('name'); ?>. All rights reserved.
      </p>
    </div>
  </div>
</footer>
<?php wp_footer(); ?>
</body>

</html>