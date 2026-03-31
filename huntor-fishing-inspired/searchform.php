<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <label>
        <span class="screen-reader-text"><?php echo _x('Search:', 'label', 'huntor-fishing-inspired'); ?></span>
        <input type="search" class="search-field" placeholder="Search rods, reels, bait..." value="<?php echo get_search_query(); ?>" name="s" />
    </label>
    <input type="hidden" name="post_type" value="product" />
    <button type="submit"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
</form>
