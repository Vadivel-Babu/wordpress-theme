<?php

//adding css and js file.
function studio_theme_assets(){
  wp_enqueue_style('google-fonts',"https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&display=swap",[],
    null);
  wp_enqueue_style('studio-style',get_stylesheet_uri(),[],microtime(),'all');
  wp_enqueue_script('studio-main',get_theme_file_uri('/js/main.js'),[],microtime(),true);
}
add_action('wp_enqueue_scripts','studio_theme_assets');

function studio_register_menus() {
  register_nav_menus([
    'primary_menu' => 'Primary Menu'
  ]);
}
add_action('after_setup_theme', 'studio_register_menus');



function studio_hero_customizer($wp_customize){
  
  $wp_customize->add_section('hero_section',[
    'title' => 'Hero Section',
    'priority' => 30
  ]);
  $wp_customize->add_setting('hero_heading', [
    'default' => 'Immersive experiences that deliver',
    'sanitize_callback' => 'sanitize_text_field',
  ]);
  $wp_customize->add_control('hero_heading', [
    'label' => 'Hero Heading',
    'section' => 'hero_section',
    'type' => 'text',
  ]);

  $wp_customize->add_setting('hero_image');

  $wp_customize->add_control(
    new WP_Customize_Image_Control(
      $wp_customize,
      'hero_image',
      [
        'label' => 'Hero Image',
        'section' => 'hero_section',
      ]
    )
  );
}
add_action('customize_register','studio_hero_customizer');



function studio_about_customizer($wp_customize) {

  // Section
  $wp_customize->add_section('about_section', [
    'title' => 'About Section',
    'priority' => 30,
  ]);

  // Heading
  $wp_customize->add_setting('about_heading', [
    'default' => 'The leader in interactive VR',
    'sanitize_callback' => 'sanitize_text_field',
  ]);

  $wp_customize->add_control('about_heading', [
    'label' => 'About Heading',
    'section' => 'about_section',
    'type' => 'text',
  ]);

  // Description
  $wp_customize->add_setting('about_description', [
    'default' => 'Founded in 2011, Loopstudios has been producing world-class virtual reality projects...',
    'sanitize_callback' => 'wp_kses_post',
  ]);

  $wp_customize->add_control('about_description', [
    'label' => 'About Description',
    'section' => 'about_section',
    'type' => 'textarea',
  ]);

  // Image
  $wp_customize->add_setting('about_image');

  $wp_customize->add_control(
    new WP_Customize_Image_Control(
      $wp_customize,
      'about_image',
      [
        'label' => 'About Image',
        'section' => 'about_section',
      ]
    )
  );
}
add_action('customize_register', 'studio_about_customizer');


function studio_gallery_customizer($wp_customize){
    // Section
  $wp_customize->add_section('gallery_section', [
    'title' => 'Gallery Section',
    'priority' => 30,
  ]);

  // Heading
  $wp_customize->add_setting('gallery_heading', [
    'default' => 'OUR CREATIONS',
    'sanitize_callback' => 'sanitize_text_field',
  ]);

  $wp_customize->add_control('gallery_heading', [
    'label' => 'Gallery Heading',
    'section' => 'gallery_section',
    'type' => 'text',
  ]);
}

add_action('customize_register', 'studio_gallery_customizer');

function studio_register_gallery_cpt() {
  register_post_type('gallery', [
    'labels' => [
      'name' => 'Gallery',
      'singular_name' => 'Gallery Item',
    ],
    'public' => true,
    'menu_icon' => 'dashicons-format-gallery',
    'supports' => ['title', 'thumbnail'],
  ]);
}

add_action('init', 'studio_register_gallery_cpt');
add_theme_support('post-thumbnails');