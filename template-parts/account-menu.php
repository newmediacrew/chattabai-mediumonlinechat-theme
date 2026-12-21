<?php

use Ctb\SocketApp\Tools\Notification\Notification;
use Ctb\Users\User;
use Ctb\Wallet\Wallet;

$roles = is_user_logged_in() ? (new User())->getUserRoleById(get_current_user_id()) : [];
$isEmployee = in_array(CTB_EMPLOYEE, $roles, true);
$isVisitor = in_array(CTB_VISITOR, $roles, true);
$info = [];

if ($isEmployee) {
    $role = 'employee';
    $info = [
        ['person-vcard', 'ref', __('Reference', 'ctb') . ' ' . get_user_meta(get_current_user_id(), '_ctbRef', true)],
    ];
    $links = [
        ['chat-dots', 'toggleMyChannel', __('Open chat', 'ctb')],
        ['person', 'toggleEmployeeProfileModal', __('Edit profile', 'ctb')],
        ['envelope', 'toggleEmployeeMessengerModal', __('Messenger', 'ctb')],
        ['clock-history', 'toggleEmployeeChatSessionModal', __('Chat sessions', 'ctb')],
        ['telephone', 'toggleEmployeeCallSessionModal', __('Call sessions', 'ctb')],
        ['calendar-check', 'toggleEmployeeAvailabilityModal', __('Online time', 'ctb')],
        ['currency-euro', 'toggleEmployeeBillingModal', __('Billing', 'ctb')],
        ['card-list', 'toggleEmployeeDefaultSentencesModal', __('My sentences', 'ctb')],
        ['box-arrow-right', 'toggleLogoutEmployee', __('Logout', 'ctb')],
    ];
} elseif ($isVisitor) {
    $role = 'visitor';
    $wallet = new Wallet();
    $wallet->setUserId(get_current_user_id());
    $myWallet = $wallet->readByUserId();
    $info = [
        ['coin', 'tokens', __('Tokens', 'ctb') . ' ' . round($myWallet->tokens ?? 0)],
        ['key', 'pin', __('Pin', 'ctb') . ' ' . ($myWallet->pin ?? 0)],
    ];
    $links = [
        ['plus-circle', 'toggleBuyTokensModal', __('Buy tokens', 'ctb')],
        ['person', 'toggleVisitorProfileModal', __('Edit profile', 'ctb')],
        ['envelope', 'toggleVisitorMessengerModal', __('Messenger', 'ctb')],
        ['clock-history', 'toggleVisitorChatSessionModal', __('Chat sessions', 'ctb')],
        ['box-arrow-right', 'toggleLogoutVisitor', __('Logout', 'ctb')],
    ];
} else {
    $role = 'login';
    $links = [
        ['box-arrow-in-right', 'toggleLoginModal', __('Login', 'ctb')],
        ['person-plus', 'toggleVisitorCreationModal', __('Register', 'ctb')],
        ['lock', 'togglePasswordResetModal', __('Reset my password', 'ctb')],
    ];
}
?>
<div class="accountMenu d-flex align-items-center gap-2 <?php echo esc_attr($role); ?>MenuGroup">
    <?php if ($isEmployee || $isVisitor) :
        $notification = new Notification();
        $notification->setUserId(get_current_user_id());
        $amount = (int)$notification->getAmountOfHewNotifications()->amountOfNewNotifications;
        ?>
        <div class="dropdown">
            <button class="roundButton <?php echo esc_attr($role); ?>GetNotifications" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="<?php esc_attr_e('Notification', 'ctb'); ?>">
                <i class="bi bi-bell" aria-hidden="true"></i>
                <span class="counter <?php echo esc_attr($role); ?>NotificationCounter" data-amount-of-notifications="<?php echo $amount; ?>"><?php echo $amount; ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end <?php echo esc_attr($role); ?>NotificationDropDownMenu"></ul>
        </div>
    <?php endif; ?>
    <div class="dropdown">
        <button class="roundButton" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="<?php esc_attr_e('My account', 'ctb'); ?>">
            <i class="bi bi-person" aria-hidden="true"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
            <?php foreach ($info as [$icon, $class, $label]) : ?>
                <li class="dropdown-item-text"><i class="bi bi-<?php echo esc_attr($icon); ?>" aria-hidden="true"></i><span class="<?php echo esc_attr($class); ?>"><?php echo esc_html($label); ?></span></li>
            <?php endforeach; ?>
            <?php if ($info !== []) : ?>
                <li><hr class="dropdown-divider"></li>
            <?php endif; ?>
            <?php foreach ($links as [$icon, $class, $label]) : ?>
                <li><button class="dropdown-item <?php echo esc_attr($class); ?>" type="button"><i class="bi bi-<?php echo esc_attr($icon); ?>" aria-hidden="true"></i><?php echo esc_html($label); ?></button></li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
