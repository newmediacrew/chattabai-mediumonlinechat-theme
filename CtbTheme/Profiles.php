<?php

namespace CtbTheme;

use Ctb\Users\Profiles as PluginProfiles;
use Throwable;

/**
 * Class Profiles
 * @package CtbTheme
 */
class Profiles
{
    const CALL_NUMBER = '+3197010207593';
    const STATUSES = ['online', 'inConversation', 'pause', 'offline'];
    const WHATSAPP_FEED = 'https://chattabai.nme.mobi/wp-content/plugins/chattabai/Ctb/Updates/userdata.json';

    /**
     * Profiles constructor.
     */
    public function __construct()
    {
        add_shortcode('profiles', [$this, 'profiles']);
        add_shortcode('profilesWithWhatsAppMessenger', [$this, 'profilesWithWhatsAppMessenger']);
    }

    /**
     * @return string
     */
    public function profiles(): string
    {
        $theProfiles = [];
        if (defined('CTB_VERSION')) {
            $profiles = new PluginProfiles();
            $profiles->setPageSize(999);
            // the plugin asks the chat server for the live status and throws when that server is down
            try {
                $theProfiles = (array)$profiles->getProfiles();
            } catch (Throwable $e) {
                error_log($e->getMessage());
            }
        }
        $theProfiles = array_filter($theProfiles, function ($profile) {
            return in_array('true', [$profile->_ctbChatEnabled, $profile->_ctbEndpointEnabled, $profile->_ctbMessengerEnabled], true);
        });
        return $this->cards($theProfiles, '_ctbStatus');
    }

    /**
     * @param $attr
     * @return string
     */
    public function profilesWithWhatsAppMessenger($attr): string
    {
        $args = shortcode_atts(['website' => 'https://chattabai.nme.mobi'], $attr);
        $theProfiles = get_transient('ctbThemeWhatsAppProfiles');
        if ($theProfiles === false) {
            $theProfiles = json_decode(wp_remote_retrieve_body(wp_remote_get(self::WHATSAPP_FEED)));
            $theProfiles = is_array($theProfiles) ? $theProfiles : [];
            set_transient('ctbThemeWhatsAppProfiles', $theProfiles, MINUTE_IN_SECONDS);
        }
        $theProfiles = array_filter($theProfiles, function ($profile) {
            return $profile->_ctbWhatsAppMessengerEnabled === 'true';
        });
        foreach ($theProfiles as $profile) {
            $profile->_ctbProfileLink = preg_replace('#^https://chattabai\.nme\.mobi#', $args['website'], $profile->_ctbProfileLink);
        }
        return $this->cards($theProfiles, '_ctbWhatsAppStatus');
    }

    /**
     * @param array $theProfiles
     * @param string $statusField
     * @return string
     */
    private function cards(array $theProfiles, string $statusField): string
    {
        usort($theProfiles, function ($a, $b) use ($statusField) {
            return self::statusOrder($a->$statusField) <=> self::statusOrder($b->$statusField);
        });
        ob_start();
        echo '<section class="profileList" id="consulenten"><h2 class="siteTitle text-center mb-4">Onze consulenten</h2>';
        if ($theProfiles === []) {
            echo '<p class="text-center">Er zijn op dit moment geen consulenten beschikbaar. Probeer het later nog eens.</p>';
        }
        echo '<div class="row g-4 justify-content-center">';
        foreach ($theProfiles as $profile) {
            get_template_part('template-parts/profile-card', null, ['profile' => $profile, 'statusField' => $statusField]);
        }
        echo '</div></section>';
        return ob_get_clean();
    }

    /**
     * @param string|null $status
     * @return int
     */
    public static function statusOrder(?string $status): int
    {
        $order = array_search($status, self::STATUSES, true);
        return $order === false ? count(self::STATUSES) - 1 : $order;
    }

    /**
     * @param string|null $status
     * @return void
     */
    public static function status(?string $status): void
    {
        $status = self::STATUSES[self::statusOrder($status)];
        echo '<span class="profileStatus" data-status="' . esc_attr($status) . '">' . esc_html(ucfirst(get_option('_ctbStatus' . ucfirst($status) . 'Visual'))) . '</span>';
    }

    /**
     * @param $tokens
     * @return string
     */
    public static function price($tokens): string
    {
        return '€ ' . number_format((float)$tokens / 100, 2, ',', '.');
    }

    /**
     * The chat and call buttons. The script switches them on as soon as the medium is available.
     *
     * @param object $profile
     * @return void
     */
    public static function liveButtons(object $profile): void
    {
        if ($profile->_ctbChatEnabled === 'true') {
            echo '<button class="btn btn-dark rounded-pill toggleStartChat" type="button" disabled><i class="bi bi-chat-dots" aria-hidden="true"></i> Chatten <small>' . esc_html(self::price($profile->_ctbChatSessionTpm)) . ' p/m</small></button>';
        }
        if ($profile->_ctbEndpointEnabled === 'true') {
            $online = $profile->_ctbStatus === 'online';
            echo '<a class="btn btn-outline-dark rounded-pill callLink' . ($online ? '' : ' disabled') . '" data-href="tel:' . esc_attr(self::CALL_NUMBER) . '"' . ($online ? ' href="tel:' . esc_attr(self::CALL_NUMBER) . '"' : ' aria-disabled="true"') . '><i class="bi bi-telephone" aria-hidden="true"></i> Bellen <small>' . esc_html(self::price($profile->_ctbCallSessionTpm)) . ' p/m</small></a>';
        }
    }
}
