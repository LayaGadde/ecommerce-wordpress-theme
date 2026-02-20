<?php
// Load theme stylesheet
function custom_theme_assets() {
  wp_enqueue_style('custom-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'custom_theme_assets');