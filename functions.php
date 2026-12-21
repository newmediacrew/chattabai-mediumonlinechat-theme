<?php

use CtbTheme\Navigation;
use CtbTheme\Profiles;
use CtbTheme\Seo;
use CtbTheme\ThemeUpdater;

require __DIR__ . '/CtbTheme/Navigation.php';
require __DIR__ . '/CtbTheme/Profiles.php';
require __DIR__ . '/CtbTheme/Seo.php';
require __DIR__ . '/CtbTheme/ThemeUpdater.php';

add_theme_support('post-thumbnails');
add_theme_support('title-tag');
add_theme_support('menus');

add_action('wp_enqueue_scripts', function () {
    $version = wp_get_theme(get_template())->get('Version');
    wp_enqueue_style('ctbThemeCss', get_stylesheet_uri(), [], $version);
    wp_enqueue_script('ctbThemeJs', get_template_directory_uri() . '/assets/js/theme.js', defined('CTB_VERSION') ? ['publicJs', 'socketReceiveEventJs'] : [], $version, true);
}, 20);

// the chat pages of the plugin in the design of the site, after the filters of the plugin itself
add_filter('page_template', function ($template) {
    $isChannel = defined('CTB_VERSION') && in_array(get_page_template_slug(), ['TemplateMyChannel.php', 'TemplateChatChannel.php'], true);
    return $isChannel ? __DIR__ . '/templateChannel.php' : $template;
}, 20);

new Navigation();
new Profiles();
new Seo();
new ThemeUpdater();
