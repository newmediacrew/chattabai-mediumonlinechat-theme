<?php

namespace CtbTheme;

/**
 * Title, description and share image of a medium on the profile page.
 *
 * Class Seo
 * @package CtbTheme
 */
class Seo
{
    /**
     * Seo constructor.
     */
    public function __construct()
    {
        add_filter('document_title_parts', [$this, 'titleParts']);
        add_filter('wpseo_title', [$this, 'title']);
        add_filter('wpseo_opengraph_title', [$this, 'title']);
        add_filter('wpseo_metadesc', [$this, 'description']);
        add_filter('wpseo_opengraph_desc', [$this, 'description']);
        add_filter('wpseo_canonical', [$this, 'url']);
        add_filter('wpseo_opengraph_url', [$this, 'url']);
        add_filter('wpseo_add_opengraph_images', [$this, 'image']);
    }

    /**
     * The plugin replaces the nickname in $_GET by the user id when the medium exists.
     *
     * @return int
     */
    private function userId(): int
    {
        return get_query_var('_ctbNickname') !== '' && !is_404() ? (int)($_GET['_ctbNickname'] ?? 0) : 0;
    }

    /**
     * @param array $parts
     * @return array
     */
    public function titleParts(array $parts): array
    {
        if ($this->userId() !== 0) {
            $parts['title'] = ucfirst(get_user_meta($this->userId(), '_ctbNickname', true));
        }
        return $parts;
    }

    /**
     * @param $title
     * @return mixed
     */
    public function title($title): mixed
    {
        return $this->userId() === 0 ? $title : esc_attr(ucfirst(get_user_meta($this->userId(), '_ctbNickname', true))) . ' - ' . get_bloginfo('name');
    }

    /**
     * @param $description
     * @return mixed
     */
    public function description($description): mixed
    {
        return $this->userId() === 0 ? $description : wp_strip_all_tags(get_user_meta($this->userId(), '_ctbShortText', true));
    }

    /**
     * @param $url
     * @return mixed
     */
    public function url($url): mixed
    {
        return $this->userId() === 0 ? $url : home_url('/' . get_option('_ctbProfilePageSlug') . '/' . sanitize_title(get_query_var('_ctbNickname')));
    }

    /**
     * @param $images
     * @return mixed
     */
    public function image($images): mixed
    {
        $thumbnail = $this->userId() === 0 ? '' : get_user_meta($this->userId(), '_ctbThumbnailFull', true);
        if ($thumbnail !== '' && !$images->has_images()) {
            $images->add_image(esc_url_raw($thumbnail));
        }
        return $images;
    }
}
