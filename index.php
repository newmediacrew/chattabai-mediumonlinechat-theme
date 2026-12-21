<?php get_header(); ?>
<?php while (have_posts()) : the_post(); ?>
    <?php if (is_singular()) : ?>
        <section class="pageHero<?php echo has_post_thumbnail() ? ' hasPhoto' : ''; ?>">
            <?php the_post_thumbnail('full', ['class' => 'pageHeroPhoto', 'alt' => '', 'sizes' => '100vw', 'loading' => 'eager', 'fetchpriority' => 'high']); ?>
            <div class="container-xl">
                <span class="scriptText" aria-hidden="true">Inzicht · Rust · Verbinding</span>
                <h1 class="siteTitle"><?php the_title(); ?></h1>
            </div>
            <svg class="pageHeroWave" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true"><path d="M0 26 C100 40 240 46 420 30 C760 0 1100 70 1440 20 V60 H0Z" fill="currentColor"/></svg>
        </section>
        <div class="container-xl pb-5">
            <div class="entry-content article"><?php the_content(); ?></div>
        </div>
    <?php else : ?>
        <div class="container-xl pt-5">
            <h2 class="siteTitle pageTitle mb-4"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <?php the_excerpt(); ?>
        </div>
    <?php endif; ?>
<?php endwhile; ?>
<?php get_footer(); ?>
