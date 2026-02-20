<?php get_header(); ?>

<main class="mobile-home">

  <!-- Announcement Bar -->
  <div class="announcement-bar">
    <?php echo get_field('announcement_text'); ?>
  </div>

  <!-- Hero Section -->
  <section class="hero-section">
    <img src="<?php echo get_field('hero_image'); ?>" alt="Hero Image">
    <h1><?php echo get_field('hero_heading'); ?></h1>
    <p><?php echo get_field('hero_subheading'); ?></p>
    <a href="<?php echo get_field('hero_button_link'); ?>" class="hero-btn">
      <?php echo get_field('hero_button_text'); ?>
    </a>
  </section>

  <!-- Brand Logos -->
  <section class="brand-logos">
    <?php if (have_rows('brand_logos')): ?>
      <?php while (have_rows('brand_logos')): the_row(); ?>
        <img src="<?php echo get_sub_field('brand_logo'); ?>" alt="Brand Logo">
      <?php endwhile; ?>
    <?php endif; ?>
  </section>

  <!-- New Arrivals -->
  <section class="new-arrivals">
    <h2>New Arrivals</h2>

    <?php
      $category = get_field('new_arrivals_category');

      $args = array(
        'post_type' => 'product',
        'posts_per_page' => 2,
        'tax_query' => array(
          array(
            'taxonomy' => 'product_cat',
            'field' => 'term_id',
            'terms' => $category
          )
        )
      );

      $loop = new WP_Query($args);

      while ($loop->have_posts()) : $loop->the_post();
      global $product;
    ?>
      <div class="product-card">
        <?php the_post_thumbnail(); ?>
        <h3><?php the_title(); ?></h3>
        <span><?php echo $product->get_price_html(); ?></span>
      </div>
    <?php endwhile; wp_reset_postdata(); ?>
  </section>

</main>

<?php get_footer(); ?>