<?php

use Ctb\Users\User;

// the dashboard of the medium or the chat of the customer, the plugin fills the container
$isDashboard = get_page_template_slug() === 'TemplateMyChannel.php';
$roles = is_user_logged_in() ? (new User())->getUserRoleById(get_current_user_id()) : [];

if (in_array($isDashboard ? CTB_EMPLOYEE : CTB_VISITOR, $roles, true)) :
    get_header(null, ['channel' => true]);
    ?>
    <h1 class="visually-hidden"><?php echo $isDashboard ? 'Mijn dashboard' : 'Mijn chat'; ?></h1>
    <div class="<?php echo $isDashboard ? 'myChannelContainer' : 'chatChannelContainer'; ?>"></div>
    </main>
    <?php wp_footer(); ?>
    </body>
    </html>
    <?php
    return;
endif;

get_header();
?>
<section class="pageHero<?php echo has_post_thumbnail() ? ' hasPhoto' : ''; ?>">
    <?php the_post_thumbnail('full', ['class' => 'pageHeroPhoto', 'alt' => '', 'sizes' => '100vw', 'loading' => 'eager', 'fetchpriority' => 'high']); ?>
    <div class="container-xl">
        <span class="scriptText" aria-hidden="true">Inzicht · Rust · Verbinding</span>
        <h1 class="siteTitle"><?php echo $isDashboard ? 'Welkom, consulent' : 'Start je chat'; ?></h1>
        <?php if (is_user_logged_in()) : ?>
            <p class="fs-5 mt-3"><?php echo $isDashboard ? 'Deze pagina is alleen voor consulenten.' : 'Chatten kan alleen met een klantaccount.'; ?></p>
            <a class="btn btn-light btn-lg rounded-pill px-4" href="<?php echo esc_url(home_url('/')); ?>">Naar de homepage</a>
        <?php elseif ($isDashboard) : ?>
            <p class="fs-5 mt-3">Log in om je dashboard te openen en klanten te ontvangen.</p>
            <button class="btn btn-light btn-lg rounded-pill px-4 me-2 toggleLoginModal" type="button">Inloggen</button>
            <button class="btn btn-link channelReset togglePasswordResetModal" type="button">Wachtwoord vergeten?</button>
        <?php else : ?>
            <p class="fs-5 mt-3">Je hebt een gratis account nodig om te chatten. In drie stappen ben je klaar.</p>
        <?php endif; ?>
    </div>
    <svg class="pageHeroWave" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true"><path d="M0 26 C100 40 240 46 420 30 C760 0 1100 70 1440 20 V60 H0Z" fill="currentColor"/></svg>
</section>
<?php if (!$isDashboard && !is_user_logged_in()) : ?>
    <div class="container-xl pb-4">
        <ol class="channelSteps list-unstyled">
            <li>
                <h2 class="siteTitle">Maak een account aan</h2>
                <p>Registreren is gratis. Je kiest een schermnaam, je e-mailadres en een wachtwoord.</p>
                <button class="btn btn-dark rounded-pill px-4 toggleVisitorCreationModal" type="button">Registreren</button>
            </li>
            <li>
                <h2 class="siteTitle">Log in</h2>
                <p>Heb je al een account? Dan kun je hier direct beginnen.</p>
                <button class="btn btn-outline-dark rounded-pill px-4 toggleLoginModal" type="button">Inloggen</button>
            </li>
            <li>
                <h2 class="siteTitle">Koop credits en chat</h2>
                <p>Na het inloggen koop je credits en kies je een consulent die online is.</p>
                <a class="btn btn-outline-dark rounded-pill px-4" href="<?php echo esc_url(home_url('/#consulenten')); ?>">Bekijk onze consulenten</a>
            </li>
        </ol>
    </div>
<?php endif; ?>
<?php get_footer(); ?>
