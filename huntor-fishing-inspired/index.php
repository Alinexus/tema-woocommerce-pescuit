<?php get_header(); ?>
<div class="container">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <article class="page-header-card"><h1><?php the_title(); ?></h1><div><?php the_content(); ?></div></article>
    <?php endwhile; else : ?>
        <article class="page-header-card"><h1>Nothing found</h1><p>No content available yet.</p></article>
    <?php endif; ?>
</div>
<?php get_footer(); ?>
