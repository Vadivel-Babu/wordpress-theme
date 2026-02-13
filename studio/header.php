<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <?php
    $hero_image = get_theme_mod('hero_image');
    echo $hero_image;

    if ($hero_image === '') {
        $hero_image = get_theme_file_uri('/images/hero.png');
    }
  ?>
  <div class="hero-background" style="background-image: url('<?php echo esc_url($hero_image); ?>')">
    <header class="site-header">
      <div class="container header-inner">
        <div class="logo">
          <a href="<?php echo home_url('/'); ?>"> <?php bloginfo('name'); ?></a>
        </div>
        <nav class="main-nav">

          <?php
            wp_nav_menu([
              'theme_location' => 'primary_menu',
              'container' => false,
              'menu_class' => 'menu'
            ]);
            ?>

          <button class="menu-btn">
            <img src="<?php echo get_theme_file_uri('/images/menu.svg'); ?>" alt="menu-btn" />
          </button>
        </nav>
        <nav class="main-nav-mobile">
          <div class="menu-header">
            <div class="logo">
              <a href="#">loopstudios</a>
            </div>
            <button class="menu-btn--close">
              <img src="<?php echo get_theme_file_uri('/images/close.svg'); ?>" alt="menu-btn" />
            </button>
          </div>

          <?php
            wp_nav_menu([
              'theme_location' => 'primary_menu',
              'container' => false,
              'menu_class' => 'nav_link--mobile'
            ]);
            ?>

        </nav>
      </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
      <div class="container hero-content">
        <div class="hero-box">
          <h1>
            <?php echo esc_html( get_theme_mod('hero_heading') ?: 'this is title'); ?>
          </h1>
        </div>
      </div>
    </section>
  </div>