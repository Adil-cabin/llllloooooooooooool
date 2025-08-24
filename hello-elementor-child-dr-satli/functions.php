<?php
/**
 * Hello Elementor Child - Dr. Satli
 */

if (!defined('ABSPATH')) { exit; }

add_action('wp_enqueue_scripts', function(){
  $parent_style = 'hello-elementor';
  wp_enqueue_style($parent_style, get_template_directory_uri() . '/style.css', [], null);
  wp_enqueue_style('hello-elementor-child-dr-satli', get_stylesheet_uri(), [$parent_style], wp_get_theme()->get('Version'));
}, 20);

// Theme supports
add_action('after_setup_theme', function(){
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('woocommerce');
});

// Register image sizes useful for cards/og
add_action('after_setup_theme', function(){
  add_image_size('card-md', 600, 400, true);
  add_image_size('hero-xl', 1600, 900, true);
});

// Allow SVG upload (optional)
add_filter('upload_mimes', function($mimes){
  $mimes['svg'] = 'image/svg+xml';
  return $mimes;
});

// Clean head - emojis
add_action('init', function(){
  remove_action('wp_head', 'print_emoji_detection_script', 7);
  remove_action('wp_print_styles', 'print_emoji_styles');
});

// Elementor: force full width template by default
add_filter('hello_elementor_page_title', '__return_false');

// Utility: get default social image url (upload this image and set id via Customizer/Theme mod if desired)
function drsatli_default_og_image_url(){
  $attachment_id = get_theme_mod('drsatli_default_og_image_id');
  if($attachment_id){
    $src = wp_get_attachment_image_src($attachment_id, 'hero-xl');
    if(!empty($src[0])) return $src[0];
  }
  // Prefer JPG placeholder if present, else fallback to SVG placeholder
  $jpg_path = get_stylesheet_directory() . '/assets/images/og-default.jpg';
  if (file_exists($jpg_path)) {
    return get_stylesheet_directory_uri() . '/assets/images/og-default.jpg';
  }
  $svg_path = get_stylesheet_directory() . '/assets/images/og-default.svg';
  if (file_exists($svg_path)) {
    return get_stylesheet_directory_uri() . '/assets/images/og-default.svg';
  }
  // Final fallback: site icon or home url (not ideal but safe)
  if (function_exists('get_site_icon_url') && get_site_icon_url()) {
    return get_site_icon_url();
  }
  return home_url('/');
}
