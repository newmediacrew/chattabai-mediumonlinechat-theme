<?php

use CtbTheme\Navigation;
use CtbTheme\ThemeUpdater;

require __DIR__ . '/CtbTheme/Navigation.php';
require __DIR__ . '/CtbTheme/ThemeUpdater.php';

add_theme_support('post-thumbnails');
add_theme_support('title-tag');
add_theme_support('menus');

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('ctbThemeCss', get_stylesheet_uri(), [], wp_get_theme(get_template())->get('Version'));
}, 20);

new Navigation();
new ThemeUpdater();
