<?php if (!defined('ABSPATH')) { exit; } get_header('shop'); ?>
<div class="container grid-2">
    <div>
        <?php do_action('woocommerce_before_main_content'); ?>
        <?php if (woocommerce_product_loop()) : ?>
            <?php do_action('woocommerce_before_shop_loop'); ?>
            <?php woocommerce_product_loop_start(); ?>
            <?php if (wc_get_loop_prop('total')) : while (have_posts()) : the_post(); ?>
                <?php do_action('woocommerce_shop_loop'); ?>
                <?php wc_get_template_part('content', 'product'); ?>
            <?php endwhile; endif; ?>
            <?php woocommerce_product_loop_end(); ?>
            <?php do_action('woocommerce_after_shop_loop'); ?>
        <?php else : ?>
            <?php do_action('woocommerce_no_products_found'); ?>
        <?php endif; ?>
        <?php do_action('woocommerce_after_main_content'); ?>
    </div>
    <aside class="widget-area">
        <?php if (is_active_sidebar('shop-sidebar')) { dynamic_sidebar('shop-sidebar'); } else { ?>
            <section class="widget"><h3 class="footer-title"><i class="fa-solid fa-filter"></i> Filters</h3><p>Add WooCommerce widgets into “Shop Sidebar”.</p></section>
        <?php } ?>
    </aside>
</div>
<?php get_footer('shop'); ?>
