<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<?php $isChannel = !empty($args['channel']); ?>
<body <?php body_class($isChannel ? 'channelPage' : ''); ?>>
<?php wp_body_open(); ?>
<svg class="d-none" aria-hidden="true">
    <symbol id="lotus" viewBox="0 0 120 80">
        <g fill="none" stroke="currentColor" stroke-width="2.4" stroke-linejoin="round">
            <path d="M60 10 C48 26 48 46 60 64 C72 46 72 26 60 10Z"/>
            <path d="M60 64 C46 52 36 38 36 22 C48 28 56 42 60 64"/>
            <path d="M60 64 C74 52 84 38 84 22 C72 28 64 42 60 64"/>
            <path d="M60 64 C42 62 26 52 18 36 C34 36 50 48 60 64"/>
            <path d="M60 64 C78 62 94 52 102 36 C86 36 70 48 60 64"/>
            <path d="M60 66 C40 72 20 68 8 56 C26 52 46 58 60 66"/>
            <path d="M60 66 C80 72 100 68 112 56 C94 52 74 58 60 66"/>
        </g>
    </symbol>
</svg>
<?php if ($isChannel) : ?>
<header class="channelHeader"><?php get_template_part('template-parts/logo'); ?></header>
<?php else : ?>
<header class="siteHeader sticky-top">
    <div class="navbar navbar-expand-xl py-2">
        <div class="container-xxl flex-nowrap">
            <?php get_template_part('template-parts/logo'); ?>
            <nav class="offcanvas offcanvas-end" tabindex="-1" id="siteNavigation" aria-label="<?php esc_attr_e('Navigation', 'ctb'); ?>">
                <div class="offcanvas-header">
                    <span class="offcanvas-title siteTitle"><?php esc_html_e('Menu', 'ctb'); ?></span>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="<?php esc_attr_e('Close', 'ctb'); ?>"></button>
                </div>
                <div class="offcanvas-body align-items-xl-center justify-content-xl-center">
                    <?php CtbTheme\Navigation::mainMenu(); ?>
                </div>
            </nav>
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <a class="btn btn-dark rounded-pill px-4 py-2 d-none d-lg-inline-flex align-items-center gap-2" href="<?php echo esc_url(home_url('/#consulenten')); ?>">Start een chat <i class="bi bi-chat-dots" aria-hidden="true"></i></a>
                <?php if (defined('CTB_VERSION')) { get_template_part('template-parts/account-menu'); } ?>
                <button class="roundButton d-xl-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#siteNavigation" aria-controls="siteNavigation" aria-label="<?php esc_attr_e('Menu', 'ctb'); ?>"><i class="bi bi-list" aria-hidden="true"></i></button>
            </div>
        </div>
    </div>
</header>
<?php endif; ?>
<main>
