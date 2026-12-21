</main>
<footer class="siteFooter">
    <svg class="footerWave" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true"><path d="M0 26 C100 40 240 46 420 30 C760 0 1100 70 1440 20 V60 H0Z" fill="currentColor"/></svg>
    <div class="footerBody">
        <div class="container-xl">
            <div class="row gy-4 py-4">
                <div class="col-12 col-md-6 col-lg-4">
                    <?php get_template_part('template-parts/logo'); ?>
                    <p class="mt-3">Een veilige haven voor spiritueel inzicht. Chat of bel direct met ervaren mediums, helderzienden, kaartleggers en spirituele coaches – discreet en professioneel.</p>
                    <div class="scriptText">Inzicht · Rust · Verbinding</div>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <h2 class="siteTitle footerTitle">Navigatie</h2>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
                        <li><a href="<?php echo esc_url(home_url('/#consulenten')); ?>">Onze consulenten</a></li>
                        <?php CtbTheme\Navigation::pageLinks([
                            'hoe-werkt-het' => 'Hoe werkt het?',
                            'nieuws' => 'Blog',
                            'over-ons' => 'Over ons',
                            'werken-bij-ons' => 'Werken bij ons',
                        ]); ?>
                    </ul>
                </div>
                <div class="col-6 col-md-3 col-lg-3">
                    <h2 class="siteTitle footerTitle">Service</h2>
                    <ul class="list-unstyled">
                        <?php CtbTheme\Navigation::pageLinks([
                            'veelgestelde-vragen' => 'Veelgestelde vragen',
                            'credits-opwaarderen' => 'Credits opwaarderen',
                            'contact' => 'Contact',
                        ]); ?>
                        <?php if (!is_user_logged_in()) : ?>
                            <li><button class="toggleLoginModal" type="button"><?php esc_html_e('Login', 'ctb'); ?></button></li>
                            <li><button class="toggleVisitorCreationModal" type="button"><?php esc_html_e('Register', 'ctb'); ?></button></li>
                            <li><button class="togglePasswordResetModal" type="button"><?php esc_html_e('Reset my password', 'ctb'); ?></button></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="col-12 col-lg-3">
                    <h2 class="siteTitle footerTitle">Veilig betalen</h2>
                    <p>Geen abonnement: je betaalt vooraf met credits die niet verlopen.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="payBadge">iDEAL | Wero</span>
                        <span class="payBadge">Bancontact</span>
                        <span class="payBadge">PayPal</span>
                        <span class="payBadge">Creditcard</span>
                    </div>
                    <a class="btn btn-light rounded-pill px-4 mt-4" href="<?php echo esc_url(home_url('/#consulenten')); ?>">Start een chat <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
            <div class="footerBottom d-flex flex-wrap justify-content-center justify-content-md-between gap-3 py-3">
                <span>© <?php echo esc_html(wp_date('Y')); ?> MediumOnlineChat.nl · Alle rechten voorbehouden</span>
                <ul class="list-unstyled d-flex flex-wrap gap-3 mb-0">
                    <?php CtbTheme\Navigation::pageLinks([
                        'privacybeleid' => 'Privacybeleid',
                        'algemene-voorwaarden' => 'Algemene voorwaarden',
                    ]); ?>
                </ul>
                <a href="#">Terug naar boven ↑</a>
            </div>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
