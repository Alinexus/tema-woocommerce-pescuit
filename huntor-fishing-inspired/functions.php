<?php
if (!defined('ABSPATH')) { exit; }

function hf_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
    register_nav_menus(array('primary' => __('Primary Menu', 'huntor-fishing-inspired'),'footer'  => __('Footer Menu', 'huntor-fishing-inspired')));
}
add_action('after_setup_theme', 'hf_theme_setup');

function hf_enqueue_assets() {
    wp_enqueue_style('hf-google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap', array(), null);
    wp_enqueue_style('hf-fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css', array(), '6.5.2');
    wp_enqueue_style('hf-style', get_stylesheet_uri(), array('hf-google-fonts', 'hf-fontawesome'), wp_get_theme()->get('Version'));
    wp_enqueue_script('hf-theme', get_template_directory_uri() . '/assets/js/theme.js', array(), wp_get_theme()->get('Version'), true);
}
add_action('wp_enqueue_scripts', 'hf_enqueue_assets');

function hf_widgets_init() {
    register_sidebar(array('name'=>__('Shop Sidebar','huntor-fishing-inspired'),'id'=>'shop-sidebar','description'=>__('Widgets for shop pages.','huntor-fishing-inspired'),'before_widget'=>'<section class="widget">','after_widget'=>'</section>','before_title'=>'<h3 class="footer-title">','after_title'=>'</h3>'));
    foreach (array('footer-1', 'footer-2', 'footer-3') as $footer_id) {
        register_sidebar(array('name'=>sprintf(__('Footer %s','huntor-fishing-inspired'), substr($footer_id,-1)),'id'=>$footer_id,'before_widget'=>'<section>','after_widget'=>'</section>','before_title'=>'<h3 class="footer-title">','after_title'=>'</h3>'));
    }
}
add_action('widgets_init', 'hf_widgets_init');

function hf_customize_register($wp_customize) {
    $wp_customize->add_section('hf_contact_section', array('title' => __('Store Details', 'huntor-fishing-inspired'),'priority' => 30));
    $settings = array('hf_phone'=>'+40 700 000 000','hf_email'=>'contact@fishingstore.ro','hf_notice'=>'FREE SHIPPING ON ORDERS OVER 250 RON');
    foreach ($settings as $key => $default) {
        $sanitize = $key === 'hf_email' ? 'sanitize_email' : 'sanitize_text_field';
        $wp_customize->add_setting($key, array('default'=>$default,'sanitize_callback'=>$sanitize));
    }
    $wp_customize->add_control('hf_phone', array('label'=>__('Phone','huntor-fishing-inspired'),'section'=>'hf_contact_section','type'=>'text'));
    $wp_customize->add_control('hf_email', array('label'=>__('Email','huntor-fishing-inspired'),'section'=>'hf_contact_section','type'=>'email'));
    $wp_customize->add_control('hf_notice', array('label'=>__('Top Notice','huntor-fishing-inspired'),'section'=>'hf_contact_section','type'=>'text'));
}
add_action('customize_register', 'hf_customize_register');

function hf_get_phone(){ return get_theme_mod('hf_phone', '+40 700 000 000'); }
function hf_get_email(){ return get_theme_mod('hf_email', 'contact@fishingstore.ro'); }
function hf_get_notice(){ return get_theme_mod('hf_notice', 'FREE SHIPPING ON ORDERS OVER 250 RON'); }
function hf_cart_count(){ if (function_exists('WC') && WC()->cart) { return WC()->cart->get_cart_contents_count(); } return 0; }

function hf_primary_menu_fallback() {
    echo '<ul class="menu">';
    echo '<li><a href="' . esc_url(home_url('/')) . '"><i class="fa-solid fa-house"></i> Home</a></li>';
    echo '<li><a href="' . esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop')) . '"><i class="fa-solid fa-store"></i> Shop</a></li>';
    echo '<li><a href="#categories"><i class="fa-solid fa-fish"></i> Categories</a></li>';
    echo '<li><a href="#contact"><i class="fa-solid fa-envelope"></i> Contact</a></li>';
    echo '</ul>';
}

function hf_excerpt_more($more){ return '...'; }
add_filter('excerpt_more', 'hf_excerpt_more');
function hf_body_classes($classes){ $classes[] = 'hf-theme'; return $classes; }
add_filter('body_class', 'hf_body_classes');
function hf_woocommerce_columns(){ return wp_is_mobile() ? 1 : 4; }
add_filter('loop_shop_columns', 'hf_woocommerce_columns');
function hf_related_products_args($args){ $args['posts_per_page']=4; $args['columns']=wp_is_mobile()?1:4; return $args; }
add_filter('woocommerce_output_related_products_args', 'hf_related_products_args');
remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);

function hf_breadcrumb_wrapper() {
    if (!is_front_page() && function_exists('woocommerce_breadcrumb')) {
        echo '<div class="container"><div class="archive-description-card">';
        woocommerce_breadcrumb(array('delimiter' => ' / '));
        echo '</div></div>';
    }
}
add_action('woocommerce_before_main_content', 'hf_breadcrumb_wrapper', 5);

function hf_page_intro_shop() {
    if (is_shop() || is_product_taxonomy()) {
        echo '<div class="page-header-card">';
        if (is_shop()) {
            echo '<h1>' . esc_html(get_the_title(wc_get_page_id('shop'))) . '</h1>';
            echo '<p>Rods, reels, lures and premium accessories for every fishing style.</p>';
        } else {
            single_term_title('<h1>', '</h1>');
            the_archive_description('<p>', '</p>');
        }
        echo '</div>';
    }
}
add_action('woocommerce_before_shop_loop', 'hf_page_intro_shop', 5);

function hf_cart_fragment($fragments) {
    ob_start(); ?><span class="hf-cart-count"><?php echo esc_html(hf_cart_count()); ?></span><?php
    $fragments['span.hf-cart-count'] = ob_get_clean();
    return $fragments;
}
add_filter('woocommerce_add_to_cart_fragments', 'hf_cart_fragment');
