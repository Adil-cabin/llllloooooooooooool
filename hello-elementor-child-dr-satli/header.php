<?php if (!defined('ABSPATH')) { exit; } ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0d9488" />
<?php /* Basic social fallbacks (plugins like Rank Math will override/add proper tags) */ ?>
<meta property="og:site_name" content="<?php bloginfo('name'); ?>" />
<meta property="og:type" content="website" />
<meta property="og:image" content="<?php echo esc_url( drsatli_default_og_image_url() ); ?>" />
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:image" content="<?php echo esc_url( drsatli_default_og_image_url() ); ?>" />
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header" role="banner">
  <div class="container-custom" style="padding:1rem 0;">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="site-brand">
      <?php if (has_custom_logo()) { the_custom_logo(); } else { ?><strong><?php bloginfo('name'); ?></strong><?php } ?>
    </a>
  </div>
</header>
<main id="content" class="site-content" role="main">
