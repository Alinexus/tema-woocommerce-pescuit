<?php if (!defined('ABSPATH')) { exit; } ?>
</main>
<footer id="contact" class="site-footer">
    <div class="container footer-grid">
        <div>
            <h3 class="footer-title"><i class="fa-solid fa-fish-fins"></i> <?php bloginfo('name'); ?></h3>
            <p>Premium fishing gear for carp, feeder, spinning and predator enthusiasts. Built for performance and trusted on the water.</p>
            <div class="social-links">
                <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
                <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
            </div>
        </div>
        <div><?php if (is_active_sidebar('footer-1')) { dynamic_sidebar('footer-1'); } else { ?><h3 class="footer-title">Categories</h3><ul class="footer-list"><li><a href="#">Rods</a></li><li><a href="#">Reels</a></li><li><a href="#">Lures</a></li><li><a href="#">Accessories</a></li></ul><?php } ?></div>
        <div><?php if (is_active_sidebar('footer-2')) { dynamic_sidebar('footer-2'); } else { ?><h3 class="footer-title">Information</h3><ul class="footer-list"><li><a href="#">Shipping</a></li><li><a href="#">Returns</a></li><li><a href="#">Terms & Conditions</a></li><li><a href="#">Privacy Policy</a></li></ul><?php } ?></div>
        <div><?php if (is_active_sidebar('footer-3')) { dynamic_sidebar('footer-3'); } else { ?><h3 class="footer-title">Contact</h3><ul class="footer-list"><li><i class="fa-solid fa-phone"></i> <?php echo esc_html(hf_get_phone()); ?></li><li><i class="fa-solid fa-envelope"></i> <?php echo esc_html(hf_get_email()); ?></li><li><i class="fa-solid fa-location-dot"></i> Romania</li></ul><?php } ?></div>
    </div>
    <div class="container footer-bottom">
        <div>© <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?>. All rights reserved.</div>
        <div>Inspired by a premium outdoor store layout, adapted for fishing.</div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
