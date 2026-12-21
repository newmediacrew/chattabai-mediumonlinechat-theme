<?php

use CtbTheme\ThemeUpdater;

require __DIR__ . '/CtbTheme/ThemeUpdater.php';

add_theme_support('post-thumbnails');
add_theme_support('title-tag');
add_theme_support('menus');

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('ctbThemeCss', get_stylesheet_uri(), [], false);
}, 20);

new ThemeUpdater();
