<?php
/**
 * Template Name: Elementor Full Width (No Title)
 * Description: Full-width blank canvas for building with Elementor.
 */
if (!defined('ABSPATH')) { exit; }
get_header();
while ( have_posts() ) : the_post();
  the_content();
endwhile;
get_footer();
