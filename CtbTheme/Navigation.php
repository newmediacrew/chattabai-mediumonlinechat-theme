<?php

namespace CtbTheme;

/**
 * Class Navigation
 * @package CtbTheme
 */
class Navigation
{
    /**
     * Navigation constructor.
     */
    public function __construct()
    {
        add_action('init', [$this, 'registerMenu']);
    }

    /**
     * @return void
     */
    public function registerMenu(): void
    {
        register_nav_menus(['navigation' => esc_html__('Navigation', 'ctb')]);
    }

    /**
     * The menu from the dashboard, or the standard links when no menu is linked to this theme.
     *
     * @return void
     */
    public static function mainMenu(): void
    {
        if (has_nav_menu('navigation')) {
            wp_nav_menu([
                'theme_location' => 'navigation',
                'container' => false,
                'menu_class' => 'siteNav list-unstyled',
                'depth' => 1,
            ]);
            return;
        }
        echo '<ul class="siteNav list-unstyled">';
        echo '<li' . (is_front_page() ? ' class="current-menu-item"' : '') . '><a href="' . esc_url(home_url('/')) . '">Home</a></li>';
        echo '<li><a href="' . esc_url(home_url('/#consulenten')) . '">Onze consulenten</a></li>';
        self::pageLinks([
            'hoe-werkt-het' => 'Hoe werkt het?',
            'veelgestelde-vragen' => 'Veelgestelde vragen',
            'nieuws' => 'Blog',
            'contact' => 'Contact',
        ]);
        echo '</ul>';
    }

    /**
     * Shows a link for every page that is published, and skips the ones that do not exist.
     *
     * @param array $pages
     * @return void
     */
    public static function pageLinks(array $pages): void
    {
        foreach ($pages as $slug => $label) {
            $page = get_page_by_path($slug);
            if ($page === null || $page->post_status !== 'publish') {
                continue;
            }
            echo '<li' . (is_page($page->ID) ? ' class="current-menu-item"' : '') . '><a href="' . esc_url(get_permalink($page)) . '">' . esc_html($label) . '</a></li>';
        }
    }
}
