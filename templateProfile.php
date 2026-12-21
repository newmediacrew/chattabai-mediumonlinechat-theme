<?php
/**
 * Template Name: Profile
 */

use Ctb\Tools\Reviews\Review;
use CtbTheme\Profiles;

$userId = (int)($_GET['_ctbNickname'] ?? 0);
$profile = (object)['_ctbStatus' => get_option('_ctbEnableWebsockets') === 'true' ? 'offline' : get_user_meta($userId, '_ctbStatus', true)];
foreach (['Nickname', 'Ref', 'ShortText', 'LongText', 'Languages', 'ThumbnailFull', 'ChatEnabled', 'ChatSessionTpm', 'EndpointEnabled', 'CallSessionTpm', 'MessengerEnabled', 'MessengerTokensPerMessage', 'WhatsAppMessengerEnabled', 'WhatsAppMessengerTokensPerMessage'] as $field) {
    $profile->{'_ctb' . $field} = get_user_meta($userId, '_ctb' . $field, true);
}
$name = ucfirst($profile->_ctbNickname);
$review = new Review();
$review->setReceiverId($userId);
$reviews = (array)$review->getApprovedReviewsByReceiverId();

get_header(); ?>
<div class="container-xl py-5">
    <div class="row g-4">
        <div class="col-12 col-md-5 col-lg-4" data-profile="<?php echo $userId; ?>">
            <div class="profileItem">
                <div class="profilePhoto">
                    <?php if ($profile->_ctbThumbnailFull) : ?>
                        <img src="<?php echo esc_url($profile->_ctbThumbnailFull); ?>" alt="<?php echo esc_attr($name); ?>">
                    <?php else : ?>
                        <svg role="img" aria-label="<?php echo esc_attr($name); ?>"><use href="#lotus"/></svg>
                    <?php endif; ?>
                    <?php Profiles::status($profile->_ctbStatus); ?>
                </div>
                <div class="p-3 d-grid gap-2">
                    <?php Profiles::liveButtons($profile); ?>
                    <?php if ($profile->_ctbMessengerEnabled === 'true') : ?>
                        <button class="btn btn-outline-dark rounded-pill toggleMessengerSendModal" type="button" data-user-id="<?php echo $userId; ?>"><i class="bi bi-envelope" aria-hidden="true"></i> Bericht <small><?php echo esc_html(Profiles::price($profile->_ctbMessengerTokensPerMessage)); ?></small></button>
                    <?php endif; ?>
                    <?php if ($profile->_ctbWhatsAppMessengerEnabled === 'true') : ?>
                        <button class="btn btn-outline-dark rounded-pill toggleSendWhatsAppMessengerMessageModal" type="button" data-ref="<?php echo esc_attr($profile->_ctbRef); ?>" data-my-message="Hallo <?php echo esc_attr($name); ?>, "><i class="bi bi-whatsapp" aria-hidden="true"></i> WhatsApp <small><?php echo esc_html(Profiles::price($profile->_ctbWhatsAppMessengerTokensPerMessage)); ?></small></button>
                    <?php endif; ?>
                    <button class="btn btn-link toggleEmailAlertSendModal" type="button" data-user-id="<?php echo $userId; ?>"><i class="bi bi-bell" aria-hidden="true"></i> <?php esc_html_e('Email alert', 'ctb'); ?></button>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-7 col-lg-8">
            <h1 class="siteTitle pageTitle mb-1"><?php echo esc_html($name); ?></h1>
            <div class="d-flex align-items-center gap-3 mb-4">
                <small class="profileRef">Referentie <?php echo esc_html($profile->_ctbRef); ?></small>
                <span class="profileLanguages">
                    <?php foreach ((array)json_decode($profile->_ctbLanguages, true) as $key => $language) : ?>
                        <img src="<?php echo esc_url(plugins_url('chattabai/Ctb/Assets/img/flags/' . $key . '.png')); ?>" alt="<?php echo esc_attr($language); ?>">
                    <?php endforeach; ?>
                </span>
            </div>
            <div class="entry-content"><?php echo wpautop(wp_kses_post($profile->_ctbLongText ?: $profile->_ctbShortText)); ?></div>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-5 mb-3">
                <h2 class="siteTitle mb-0"><?php esc_html_e('Reviews', 'ctb'); ?></h2>
                <button class="btn btn-outline-dark rounded-pill toggleReviewSendModal" type="button"><i class="bi bi-star" aria-hidden="true"></i> <?php esc_html_e('Write a review', 'ctb'); ?></button>
            </div>
            <?php if ($reviews === []) : ?>
                <p><?php esc_html_e('No reviews found', 'ctb'); ?></p>
            <?php endif; ?>
            <?php foreach ($reviews as $item) : ?>
                <div class="profileItem p-3 mb-3">
                    <div class="d-flex flex-wrap justify-content-between gap-2">
                        <strong><?php echo esc_html(ucfirst(get_user_meta($item->senderId, '_ctbNickname', true))); ?></strong>
                        <span class="reviewStars" role="img" aria-label="<?php echo (int)$item->score; ?> van 5 sterren"><?php echo str_repeat('<i class="bi bi-star-fill"></i> ', (int)$item->score); ?></span>
                    </div>
                    <div class="mt-2"><?php echo wp_kses_post($item->message); ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php get_footer(); ?>
