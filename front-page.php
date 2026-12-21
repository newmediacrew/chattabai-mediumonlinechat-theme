<?php get_header(); ?>
<section class="hero">
    <div class="container-xxl heroInner">
        <div class="heroText">
            <h1 class="siteTitle">Maak tijd voor jezelf</h1>
            <p>Ontdek de kracht van een spiritueel consult via chat of telefoon.</p>
            <div class="d-flex flex-wrap gap-3">
                <a class="btn btn-dark btn-lg rounded-pill" href="#consulenten">Ontdek onze consulenten <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a>
                <a class="btn btn-outline-dark btn-lg rounded-pill" href="#consulenten"><i class="bi bi-telephone me-1" aria-hidden="true"></i> Start een chat</a>
            </div>
        </div>
        <div class="heroImage"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/hero-lotus.webp'); ?>" alt="" fetchpriority="high"></div>
        <div class="heroScript scriptText" aria-hidden="true">Inzicht · Rust · Verbinding
            <svg viewBox="0 0 300 30"><path d="M10 22 C90 8 200 6 290 10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </div>
    </div>
</section>
<div class="container-xxl pb-5">
    <?php while (have_posts()) : the_post(); ?>
        <div class="entry-content"><?php the_content(); ?></div>
    <?php endwhile; ?>
    <ul class="usps list-unstyled row g-4 mt-4 mb-0">
        <li class="col-12 col-md-4"><i class="bi bi-star" aria-hidden="true"></i>Geselecteerde consulenten</li>
        <li class="col-12 col-md-4"><i class="bi bi-lock" aria-hidden="true"></i>Veilig &amp; betrouwbaar</li>
        <li class="col-12 col-md-4"><i class="bi bi-heart" aria-hidden="true"></i>Altijd dichtbij</li>
    </ul>
</div>
<?php get_footer(); ?>
