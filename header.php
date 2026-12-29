<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="wrap nav">
  <a class="brand" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
  <nav><?php wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'fallback_cb' => false, 'depth' => 1]); ?></nav>
  <?php if (class_exists('WooCommerce')) : ?>
    <a class="cart-link" href="<?php echo esc_url(wc_get_cart_url()); ?>">Cart<?php echo afzoneh_count(); ?></a>
    <a class="account" href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>"><?php echo is_user_logged_in() ? 'My account' : 'Log in / Register'; ?></a>
  <?php endif; ?>
</header>
<main class="wrap">
