<?php

use CtbTheme\Profiles;

$profile = $args['profile'];
$isWhatsApp = $args['statusField'] === '_ctbWhatsAppStatus';
$status = $profile->{$args['statusField']};
$name = ucfirst($profile->_ctbNickname);
$image = $profile->_ctbThumbnailLarge ?: $profile->_ctbThumbnailFull;
?>
<div class="col-12 col-sm-6 col-lg-4 col-xl-3"<?php echo $isWhatsApp ? '' : ' data-profile="' . (int)$profile->_ctbUserId . '"'; ?> style="order: <?php echo Profiles::statusOrder($status); ?>">
    <article class="profileItem h-100 d-flex flex-column">
        <a class="profilePhoto" href="<?php echo esc_url($profile->_ctbProfileLink); ?>">
            <?php if ($image) : ?>
                <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($name); ?>" loading="lazy">
            <?php else : ?>
                <svg role="img" aria-label="<?php echo esc_attr($name); ?>"><use href="#lotus"/></svg>
            <?php endif; ?>
            <?php Profiles::status($status); ?>
        </a>
        <div class="p-3 d-flex flex-column flex-grow-1">
            <div class="d-flex justify-content-between align-items-center gap-2">
                <h3 class="siteTitle text-truncate mb-0"><a href="<?php echo esc_url($profile->_ctbProfileLink); ?>"><?php echo esc_html($name); ?></a></h3>
                <span class="profileLanguages flex-shrink-0"><?php echo wp_kses_post($profile->_ctbLanguages); ?></span>
            </div>
            <small class="profileRef">Referentie <?php echo esc_html($profile->_ctbRef); ?></small>
            <p class="my-3"><?php echo esc_html($profile->_ctbShortText); ?></p>
            <div class="d-grid gap-2 mt-auto">
                <?php if ($isWhatsApp) : ?>
                    <a class="btn btn-dark rounded-pill" href="<?php echo esc_url($profile->_ctbProfileLink . '/?toggleSendWhatsAppMessengerMessageModal=true'); ?>"><i class="bi bi-whatsapp" aria-hidden="true"></i> WhatsApp <small><?php echo esc_html(Profiles::price($profile->_ctbWhatsAppMessengerTokensPerMessage)); ?> per bericht</small></a>
                <?php else : ?>
                    <?php Profiles::liveButtons($profile); ?>
                    <?php if ($profile->_ctbMessengerEnabled === 'true') : ?>
                        <a class="btn btn-outline-dark rounded-pill" href="<?php echo esc_url($profile->_ctbProfileLink . '/?toggleMessengerSendModal=true'); ?>"><i class="bi bi-envelope" aria-hidden="true"></i> Bericht <small><?php echo esc_html(Profiles::price($profile->_ctbMessengerTokensPerMessage)); ?></small></a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </article>
</div>
