<?php if (!defined('ABSPATH')) { exit; } ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
    <div class="topbar">
        <div class="container topbar-inner">
            <div class="topbar-left">
                <span><i class="fa-solid fa-truck-fast"></i> <?php echo esc_html(hf_get_notice()); ?></span>
                <a href="tel:<?php echo esc_attr(hf_get_phone()); ?>"><i class="fa-solid fa-phone"></i> <?php echo esc_html(hf_get_phone()); ?></a>
            </div>
            <div class="topbar-right">
                <a href="#"><i class="fa-solid fa-location-dot"></i> Store locator</a>
                <a href="#"><i class="fa-solid fa-gift"></i> Rewards</a>
                <a href="#"><i class="fa-solid fa-blog"></i> Blog</a>
            </div>
        </div>
    </div>
    <div class="container header-main">
        <div class="site-branding">
            <a href="<?php echo esc_url(home_url('/')); ?>">
                <span class="logo-icon"><i class="fa-solid fa-fish-fins"></i></span>
                <span><?php bloginfo('name'); ?></span>
            </a>
            <button class="mobile-menu-toggle" type="button" aria-expanded="false" aria-controls="site-navigation">
                <i class="fa-solid fa-bars"></i>
                <span class="screen-reader-text">Open menu</span>
            </button>
        </div>
        <div class="header-search">
            <?php if (function_exists('get_product_search_form')) { get_product_search_form(); } else { get_search_form(); } ?>
        </div>
        <div class="header-actions">
            <a class="header-action-link" href="#"><i class="fa-regular fa-heart"></i> Wishlist</a>
            <a class="header-action-link" href="#"><i class="fa-regular fa-user"></i> Account</a>
            <?php if (function_exists('wc_get_cart_url')) : ?>
                <a class="header-action-link" href="<?php echo esc_url(wc_get_cart_url()); ?>">
                    <i class="fa-solid fa-cart-shopping"></i> Cart
                    <span class="hf-cart-count"><?php echo esc_html(hf_cart_count()); ?></span>
                </a>
            <?php endif; ?>
        </div>
    </div>
    <nav id="site-navigation" class="main-navigation">
        <div class="container">
            <?php wp_nav_menu(array('theme_location' => 'primary','container' => false,'fallback_cb' => 'hf_primary_menu_fallback')); ?>
        </div>
    </nav>
</header>
<main class="site-main">
