<?php

namespace CtbTheme;

class ThemeUpdater
{
    private const REPOSITORY = 'newmediacrew/chattabai-mediumonlinechat-theme';

    private const ASSET = 'chattabai-mediumonlinechat-theme.zip';

    public function __construct()
    {
        add_filter('update_themes_github.com', [$this, 'check'], 10, 3);
    }

    public function check($update, array $themeData, string $stylesheet)
    {
        if (($themeData['UpdateURI'] ?? '') !== 'https://github.com/' . self::REPOSITORY || is_dir(get_template_directory() . '/.git')) {
            return $update;
        }

        $response = wp_remote_get('https://api.github.com/repos/' . self::REPOSITORY . '/releases/latest', [
            'timeout'    => 10,
            'user-agent' => 'WordPress',
            'headers'    => ['Accept' => 'application/vnd.github+json'],
        ]);
        if (wp_remote_retrieve_response_code($response) !== 200) {
            return $update;
        }

        $release = json_decode(wp_remote_retrieve_body($response), true);
        $version = ltrim((string) ($release['tag_name'] ?? ''), 'v');
        if (preg_match('/^\d+(\.\d+){0,3}$/', $version) !== 1) {
            return $update;
        }

        $package = 'https://github.com/' . self::REPOSITORY . '/releases/download/v' . $version . '/' . self::ASSET;
        if (! in_array($package, array_column((array) ($release['assets'] ?? []), 'browser_download_url'), true)) {
            return $update;
        }

        $notes = (string) ($release['body'] ?? '');
        preg_match('/^Tested up to:\s*([\d.]+)\s*$/m', $notes, $tested);
        preg_match('/^Requires PHP:\s*([\d.]+)\s*$/m', $notes, $requiresPhp);

        return [
            'theme'        => $stylesheet,
            'version'      => $version,
            'url'          => 'https://github.com/' . self::REPOSITORY . '/releases/tag/v' . $version,
            'package'      => $package,
            'tested'       => $tested[1] ?? '',
            'requires_php' => $requiresPhp[1] ?? '',
        ];
    }
}
