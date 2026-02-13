<?php get_header(); ?>
<main>
  <section class="about" id="about">
    <div class="about-content">

      <div class="about-img">
        <img class="about-image"
          src="<?php echo esc_url( get_theme_mod('about_image', get_theme_file_uri('/images/about.png')) ); ?>"
          alt="About image" />
      </div>

      <div class="about-details">
        <h2><?php echo esc_html( get_theme_mod('about_heading') ?: 'this is default'); ?></h2>
        <p><?php echo wp_kses_post( get_theme_mod('about_description') ); ?></p>
      </div>

    </div>
  </section>
  </section>
  <section class="gallery" id="gallery">
    <div class="gallery-content">
      <div class="gallery-header">
        <h1><?php echo esc_html( get_theme_mod('gallery_heading') ?: 'this is title'); ?></h1>
        <button class="gallery-btn">SEE ALL</button>
      </div>
      <div class="gallery-imgs">

        <?php
      $gallery_query = new WP_Query([
        'post_type' => 'gallery',
        'posts_per_page' => 8,
      ]);

      if ( $gallery_query->have_posts() ) :
        while ( $gallery_query->have_posts() ) :
          $gallery_query->the_post();
      ?>

        <div class="gallery-img" style="background-image: url('<?php echo get_the_post_thumbnail_url(); ?>')">
          <h3><?php the_title(); ?></h3>
        </div>

        <?php
        endwhile;
        wp_reset_postdata();
      endif;
      ?>

      </div>
      <button class="gallery-btn gallery-b-btn">SEE ALL</button>
    </div>
  </section>
</main>



<?php get_footer(); ?>