document.addEventListener('DOMContentLoaded', () => {
    // the header is see-through at the top of the homepage
    const header = document.querySelector('.home .siteHeader');
    if (header !== null) {
        const updateHeader = () => header.classList.toggle('scrolled', window.scrollY > 10);
        window.addEventListener('scroll', updateHeader, {passive: true});
        updateHeader();
    }

    // open a pop-up of the plugin when the link asks for it
    const parameters = new URLSearchParams(window.location.search);
    ['toggleMessengerSendModal', 'toggleReviewSendModal', 'toggleSendWhatsAppMessengerMessageModal'].forEach((name) => {
        if (parameters.get(name) === 'true') {
            document.querySelector('.' + name)?.click();
        }
    });

    // the chat: own messages on the right, no double names, and the colour of the status
    const channel = document.querySelector('.myChannelContainer, .chatChannelContainer');
    if (channel !== null) {
        const channelStatuses = [ctbMethod.sessionStatusOnline, ctbMethod.sessionStatusInConversation, ctbMethod.sessionStatusPause, ctbMethod.sessionStatusOffline];
        const updateChannel = () => {
            channel.querySelectorAll('.channelMessages .message:not([data-ready])').forEach((message) => {
                message.dataset.ready = 'true';
                const container = message.closest('.channelMessageContainer');
                const name = container === null ? 'System' : container.querySelector('.nickname').textContent;
                const text = message.firstChild;
                if (text !== null && text.nodeType === Node.TEXT_NODE && text.data.startsWith(name + ': ')) {
                    text.data = text.data.slice(name.length + 2);
                }
                container?.classList.toggle('ownMessage', name === ctbMethod.username);
            });
            const label = channel.querySelector('.employeeMenuGroup .channelStatus');
            if (label !== null) {
                const current = channelStatuses.find((item) => item.statusVisual.toLowerCase() === label.textContent.trim().toLowerCase());
                label.dataset.status = current === undefined ? 'offline' : current.status;
            }
        };
        new MutationObserver(updateChannel).observe(channel, {childList: true, subtree: true});
        updateChannel();
    }

    // the live status, only with the plugin and its websockets
    if (window.myPeer === undefined || document.querySelector('[data-profile]') === null) {
        return;
    }
    const statuses = ['online', 'inConversation', 'pause', 'offline'];

    const updateProfile = (data) => {
        const profile = document.querySelector('[data-profile="' + data.userId + '"]');
        if (profile === null) {
            return;
        }
        // online without an open chat and without a phone means nobody can reach the medium
        const reachable = data.status !== 'online' || data.endPointEnabled !== false || data.resourceIdOwner !== false;
        const status = reachable ? data.status : 'offline';
        const visual = reachable ? data.statusVisual : ctbMethod.sessionStatusOffline.statusVisual;
        const label = profile.querySelector('.profileStatus');
        label.dataset.status = status;
        label.textContent = visual.charAt(0).toUpperCase() + visual.slice(1);
        // only the list is sorted, on the profile page the photo stays in place
        if (profile.closest('.profileList') !== null) {
            profile.style.order = statuses.indexOf(status);
        }

        const chatButton = profile.querySelector('.toggleStartChat');
        if (chatButton !== null) {
            chatButton.dataset.chatLink = ctbMethod.chatChannelPageLink + '?guid=' + data.guid;
            chatButton.disabled = status !== 'online' || data.resourceIdOwner === false;
        }

        const callLink = profile.querySelector('.callLink');
        if (callLink !== null) {
            const canCall = status === 'online';
            callLink.classList.toggle('disabled', !canCall);
            callLink.toggleAttribute('href', canCall);
            if (canCall) {
                callLink.href = callLink.dataset.href;
                callLink.removeAttribute('aria-disabled');
            } else {
                callLink.setAttribute('aria-disabled', 'true');
            }
        }
    };

    myPeer.on('open', () => {
        socket.addEventListener('message', (event) => {
            const payload = JSON.parse(event.data);
            if (payload.event === 'getChannels') {
                Object.values(payload.data).forEach(updateProfile);
            }
            if (payload.event === 'updateChannelStatus') {
                updateProfile(payload.data);
            }
        });
    });
});
