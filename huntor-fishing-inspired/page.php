<?php get_header(); ?>
<div class="container">
    <?php while (have_posts()) : the_post(); ?>
        <article class="page-header-card">
            <h1><?php the_title(); ?></h1>
            <div><?php the_content(); ?></div>
        </article>
    <?php endwhile; ?>
</div>
<?php get_footer(); ?>
