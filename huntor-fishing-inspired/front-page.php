<?php get_header(); ?>

<section class="section">
    <div class="container hero-grid">
        <div class="hero-slider">
            <div class="hero-content">
                <span class="eyebrow"><i class="fa-solid fa-water"></i> Leading fishing gear store</span>
                <h1 class="hero-title">Explore premium fishing equipment built for serious anglers</h1>
                <p class="hero-desc">Discover rods, reels, bait, lures and outdoor accessories for carp, spinning, feeder and predator fishing.</p>
                <div class="hero-actions">
                    <a class="btn" href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : '#'); ?>"><i class="fa-solid fa-store"></i> Shop now</a>
                    <a class="btn btn-light" href="#categories"><i class="fa-solid fa-fish"></i> Browse categories</a>
                </div>
            </div>
        </div>
        <div class="hero-side">
            <div class="side-promo one">
                <div class="side-promo-content">
                    <h3>Fishing gear weekly deals</h3>
                    <p>Save on lures, braid lines and spinning essentials.</p>
                    <a class="btn btn-light" href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : '#'); ?>">View offers</a>
                </div>
            </div>
            <div class="side-promo two">
                <div class="side-promo-content">
                    <h3>Trusted tackle for every water</h3>
                    <p>Carefully selected gear for durability, comfort and performance.</p>
                    <a class="btn btn-light" href="#about-store">Learn more</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="about-store" class="section">
    <div class="container about-grid">
        <div class="about-card card">
            <h3>About our fishing store</h3>
            <p>We built this shop for anglers who want strong equipment, fair prices and a premium shopping experience. From carp sessions to lightweight spinning trips, our catalog is curated to help you fish smarter.</p>
            <a class="btn btn-light" href="#">Learn more</a>
        </div>
        <div class="store-card card">
            <h3>Our store</h3>
            <div class="store-meta">
                <div class="store-meta-item"><div class="meta-icon"><i class="fa-solid fa-location-dot"></i></div><div><strong>Address</strong><br>8162 North Elmwood Street, Rockford</div></div>
                <div class="store-meta-item"><div class="meta-icon"><i class="fa-solid fa-phone"></i></div><div><strong>Phone</strong><br><?php echo esc_html(hf_get_phone()); ?></div></div>
                <div class="store-meta-item"><div class="meta-icon"><i class="fa-regular fa-clock"></i></div><div><strong>Store hours</strong><br>Mon - Fri 09:00 - 19:00<br>Sat 08:00 - 18:00</div></div>
            </div>
        </div>
    </div>
</section>

<section class="section"><div class="container info-strip">
    <div class="info-box card"><div class="icon"><i class="fa-solid fa-truck-fast"></i></div><h3>Free Shipping</h3><p>On selected orders over the minimum cart threshold.</p></div>
    <div class="info-box card"><div class="icon"><i class="fa-solid fa-globe"></i></div><h3>International Delivery</h3><p>Fast shipping options for customers across Europe.</p></div>
    <div class="info-box card"><div class="icon"><i class="fa-solid fa-rotate-left"></i></div><h3>Easy Returns</h3><p>Simple return flow when something is not the right fit.</p></div>
    <div class="info-box card"><div class="icon"><i class="fa-solid fa-shield-halved"></i></div><h3>Delivery Insurance</h3><p>Extra peace of mind for premium and fragile orders.</p></div>
</div></section>

<section id="categories" class="section">
    <div class="container">
        <div class="section-header"><div><h2>Shop by category</h2><p>An outdoor premium layout adapted specifically for a fishing equipment store.</p></div></div>
        <div class="category-banner-grid">
            <a class="category-banner rods" href="#"><div class="content"><h3>Rods</h3><p>Carp, feeder, spinning and match collections.</p><span class="btn btn-light">Shop all</span></div></a>
            <a class="category-banner reels" href="#"><div class="content"><h3>Reels</h3><p>Reliable, balanced and ready for long sessions.</p><span class="btn btn-light">Shop all</span></div></a>
            <a class="category-banner lures" href="#"><div class="content"><h3>Lures & Bait</h3><p>Soft baits, crankbaits, pop-ups and groundbait.</p><span class="btn btn-light">Shop all</span></div></a>
            <a class="category-banner accessories" href="#"><div class="content"><h3>Accessories</h3><p>Lines, hooks, alarms, luggage and more.</p><span class="btn btn-light">Shop all</span></div></a>
        </div>
    </div>
</section>

<?php if (function_exists('do_shortcode')) : ?>
<section class="section">
    <div class="container">
        <div class="section-header"><div><h2>Featured products</h2><p>Inspired by the multi-block product layout in the reference design.</p></div><a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : '#'); ?>">Shop all</a></div>
        <?php echo do_shortcode('[products limit="8" columns="4" visibility="featured"]'); ?>
    </div>
</section>

<section class="section">
    <div class="container double-banner">
        <div class="promo-banner one"><div class="content"><h3>Save up to 150 RON</h3><p>On selected feeder and spinning essentials this week.</p><a class="btn btn-light" href="#">Shop now</a></div></div>
        <div class="promo-banner two"><div class="content"><h3>New season arrivals</h3><p>Fresh tackle, modern rigs and premium outdoor accessories.</p><a class="btn btn-light" href="#">Discover</a></div></div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header"><div><h2>Best sellers</h2><p>Top performing products with a layout adapted to WooCommerce.</p></div><a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : '#'); ?>">Shop all</a></div>
        <?php echo do_shortcode('[products limit="8" columns="4" best_selling="true"]'); ?>
    </div>
</section>

<section class="section"><div class="container"><div class="value-strip"><div><h3>Hot offer this week: free shipping on qualifying orders</h3><p>Designed to echo the premium promotional strip style in the reference layout while staying unique for your fishing brand.</p></div><a class="btn btn-light cta" href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : '#'); ?>"><i class="fa-solid fa-cart-shopping"></i> Start shopping</a></div></div></section>

<section class="section">
    <div class="container">
        <div class="section-header"><div><h2>New arrivals</h2><p>See the latest additions in rods, reels and predator tackle.</p></div></div>
        <?php echo do_shortcode('[products limit="8" columns="4" orderby="date" order="DESC"]'); ?>
    </div>
</section>
<?php endif; ?>

<?php get_footer(); ?>
