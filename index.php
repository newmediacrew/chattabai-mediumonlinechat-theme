<?php get_header(); ?>
<div class="container-xl py-5">
    <?php while (have_posts()) : the_post(); ?>
        <h1 class="siteTitle pageTitle mb-4"><?php the_title(); ?></h1>
        <div class="entry-content"><?php the_content(); ?></div>
    <?php endwhile; ?>
</div>
<?php get_footer(); ?>
