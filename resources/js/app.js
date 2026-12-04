import Cropper from 'cropperjs';
import { Modal } from 'bootstrap';
import './bootstrap';
import 'bootstrap';
import '../css/app.css';

import $ from 'jquery';

window.$ = window.jQuery = $;

import select2 from 'select2';

import {
    initializeFirebaseMessaging,
    requestFirebaseNotificationPermission,
    listenForFirebaseMessages
} from './firebase';

select2(window, $);

document.addEventListener('DOMContentLoaded', () => {



    /* =================================
       FIREBASE PUSH NOTIFICATIONS
    ================================= */

    const pushButton = document.getElementById('enablePushNotifications');
    const pushStatus = document.getElementById('pushNotificationStatus');

    let firebaseReady = false;

    function setPushStatus(message, type = 'muted') {
        if (!pushStatus) return;

        pushStatus.textContent = message;
        pushStatus.className = `d-block px-3 py-2 small text-${type}`;
    }

    if (pushButton) {
        // Initialize Firebase as soon as the page loads.
        pushButton.disabled = true;
        setPushStatus('Preparing notifications...', 'muted');

        initializeFirebaseMessaging()
            .then(result => {
                firebaseReady = Boolean(result?.messaging);

                if (firebaseReady) {
                    listenForFirebaseMessages(payload => {
                        console.log('NEYBA foreground message:', payload);

                        const title =
                            payload.notification?.title ||
                            payload.data?.title ||
                            'NEYBA Community Update';

                        const body =
                            payload.notification?.body ||
                            payload.data?.body ||
                            'You have a new community notification.';

                        // Refresh the notification list if available.
                        if (typeof loadNotifications === 'function') {
                            loadNotifications();
                        }

                        if (Notification.permission === 'granted') {
                            const browserNotification = new Notification(title, {
                                body: body,
                                icon: '/images/brand/neyba-logo.png'
                            });

                            browserNotification.onclick = () => {
                                window.focus();
                                browserNotification.close();
                            };
                        }
                    });
                }

                pushButton.disabled = false;

                if (!firebaseReady) {
                    setPushStatus(
                        'Push notifications are unavailable in this browser.',
                        'warning'
                    );
                    return;
                }

                if (!('Notification' in window)) {
                    setPushStatus(
                        'This browser does not support notifications.',
                        'warning'
                    );
                    return;
                }

                if (Notification.permission === 'granted') {
                    setPushStatus(
                        'Notifications are allowed. Click to connect this device.',
                        'success'
                    );
                } else if (Notification.permission === 'denied') {
                    setPushStatus(
                        'Notifications are blocked in your browser settings.',
                        'warning'
                    );
                } else {
                    setPushStatus(
                        'Enable notifications to receive community updates.',
                        'muted'
                    );
                }
            })
            .catch(error => {
                console.error('Firebase initialization failed:', error);

                pushButton.disabled = false;

                setPushStatus(
                    'Could not initialize notifications. Please refresh.',
                    'danger'
                );
            });

        // Register this browser when the user clicks the button.
        pushButton.addEventListener('click', async () => {
            if (!firebaseReady) {
                setPushStatus(
                    'Notifications are still preparing. Please try again.',
                    'warning'
                );
                return;
            }

            const originalContent = pushButton.innerHTML;

            pushButton.disabled = true;
            setPushStatus('Requesting notification permission...', 'muted');

            try {
                // This call starts directly from the user's click.
                const token = await requestFirebaseNotificationPermission();

                if (!token) {
                    setPushStatus(
                        Notification.permission === 'denied'
                            ? 'Permission denied. Allow notifications in your browser settings.'
                            : 'Notification permission was not granted.',
                        'warning'
                    );
                    return;
                }

                const endpoint = pushButton.dataset.url;

                if (!endpoint) {
                    throw new Error('Firebase registration URL is missing.');
                }

                const csrfToken = document.querySelector(
                    'meta[name="csrf-token"]'
                )?.content || '';

                const response = await fetch(endpoint, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        token: token,
                        platform: 'web'
                    })
                });

                const data = await response.json().catch(() => ({}));

                if (!response.ok) {
                    throw new Error(
                        data.message || 'Could not register this device.'
                    );
                }

                setPushStatus(
                    'Notifications enabled successfully on this device!',
                    'success'
                );

                console.log('NEYBA device registered for Firebase notifications.');

            } catch (error) {
                console.error('Push notification setup failed:', error);

                setPushStatus(
                    error.message || 'Unable to enable notifications.',
                    'danger'
                );
            } finally {
                pushButton.disabled = false;
                pushButton.innerHTML = originalContent;
            }
        });
    }



    /* =================================
       SELECT2 INITIALIZATION
    ================================= */

    const neighbourhoodSelect = $('#neighbourhood_id');

    if (neighbourhoodSelect.length && $.fn.select2) {
        neighbourhoodSelect.select2({
            placeholder: 'Search for a neighbourhood...',
            allowClear: true,
            width: '100%',
            minimumResultsForSearch: 0
        });
    }



    /* =================================
       DATABASE-POWERED NOTIFICATIONS
    ================================= */

    const notificationTrigger = document.getElementById(
        'notificationDropdown'
    );

    const notificationCount = document.getElementById(
        'notificationCount'
    );

    const markAllRead = document.getElementById(
        'markAllRead'
    );

    const notificationList = document.getElementById(
        'notificationList'
    );

    const notificationConfig = notificationTrigger ? {
        latestUrl: notificationTrigger.dataset.latestUrl,
        countUrl: notificationTrigger.dataset.countUrl,
        readAllUrl: notificationTrigger.dataset.readAllUrl,
        readUrl: notificationTrigger.dataset.readUrl,
    } : null;

    let notificationRequestController = null;
    let notificationTimer = null;

    function notificationHeaders() {
        return {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector(
                'meta[name="csrf-token"]'
            )?.content || ''
        };
    }


    /* ---------------------------------
       UNREAD COUNTER
    --------------------------------- */

    function updateNotificationCount(count) {
        if (!notificationCount) return;

        const unread = Math.max(0, Number(count) || 0);

        notificationCount.textContent =
            unread > 99 ? '99+' : unread;

        notificationCount.style.display =
            unread > 0 ? 'grid' : 'none';

        notificationTrigger?.setAttribute(
            'aria-label',
            unread > 0
                ? `Notifications, ${unread} unread`
                : 'Notifications'
        );
    }


    /* ---------------------------------
       LOADING AND EMPTY STATES
    --------------------------------- */

    function showNotificationLoading() {
        if (!notificationList) return;

        notificationList.innerHTML = '';

        const wrapper = document.createElement('div');
        wrapper.className = 'notification-loading';

        const spinner = document.createElement('span');
        spinner.className = 'spinner-border spinner-border-sm';

        const text = document.createElement('span');
        text.textContent = 'Loading notifications...';

        wrapper.append(spinner, text);
        notificationList.appendChild(wrapper);
    }


    function showNotificationMessage(message) {
        if (!notificationList) return;

        notificationList.innerHTML = '';

        const empty = document.createElement('div');
        empty.className = 'notification-empty';

        const icon = document.createElement('i');
        icon.className = 'bi bi-bell-slash';

        const text = document.createElement('p');
        text.textContent = message;

        empty.append(icon, text);
        notificationList.appendChild(empty);
    }


    /* ---------------------------------
       CREATE NOTIFICATION ITEM
    --------------------------------- */

    function createNotificationItem(notification) {
        const item = document.createElement('a');

        item.href = notification.url || '#';

        item.className = 'notification-item';

        if (!notification.is_read) {
            item.classList.add('unread');
        }

        item.dataset.notificationId = notification.id;

        const symbol = document.createElement('span');

        const allowedIcons = [
            'lightning-charge',
            'exclamation-triangle',
            'patch-check-fill',
            'geo-alt',
            'bell',
            'people',
            'broadcast'
        ];

        const iconName = allowedIcons.includes(notification.icon)
            ? notification.icon
            : 'bell';

        const allowedColours = [
            'success',
            'warning',
            'primary',
            'danger',
            'info'
        ];

        const colour = allowedColours.includes(notification.colour)
            ? notification.colour
            : 'primary';

        symbol.className =
            `notification-symbol ${colour}`;

        const icon = document.createElement('i');
        icon.className = `bi bi-${iconName}`;

        symbol.appendChild(icon);

        const content = document.createElement('div');
        content.className = 'notification-content';

        const title = document.createElement('strong');
        title.textContent = notification.title || 'Notification';

        const message = document.createElement('p');
        message.textContent = notification.message || '';

        const time = document.createElement('small');
        time.textContent = notification.time_ago || '';

        content.append(title, message, time);

        item.append(symbol, content);

        return item;
    }


    /* ---------------------------------
       LOAD NOTIFICATIONS
    --------------------------------- */

    async function loadNotifications() {
        if (!notificationConfig || !notificationList) return;

        if (notificationRequestController) {
            notificationRequestController.abort();
        }

        notificationRequestController = new AbortController();

        const controller = notificationRequestController;

        showNotificationLoading();

        notificationList.setAttribute('aria-busy', 'true');

        try {
            const response = await fetch(
                notificationConfig.latestUrl,
                {
                    method: 'GET',
                    headers: notificationHeaders(),
                    credentials: 'same-origin',
                    signal: controller.signal
                }
            );

            if (!response.ok) {
                throw new Error('Unable to load notifications.');
            }

            const data = await response.json();

            if (notificationRequestController !== controller) return;

            updateNotificationCount(data.unread_count);

            notificationList.innerHTML = '';

            const notifications = data.notifications || [];

            if (!notifications.length) {
                showNotificationMessage(
                    'You are all caught up. No notifications yet.'
                );

                return;
            }

            notifications.forEach(notification => {
                notificationList.appendChild(
                    createNotificationItem(notification)
                );
            });

        } catch (error) {
            if (error.name === 'AbortError') return;

            showNotificationMessage(
                'Could not load notifications. Please try again.'
            );
        } finally {
            if (notificationRequestController === controller) {
                notificationList.setAttribute('aria-busy', 'false');
                notificationRequestController = null;
            }
        }
    }


    /* ---------------------------------
       REFRESH UNREAD COUNT
    --------------------------------- */

    async function refreshNotificationCount() {
        if (!notificationConfig) return;

        try {
            const response = await fetch(
                notificationConfig.countUrl,
                {
                    method: 'GET',
                    headers: notificationHeaders(),
                    credentials: 'same-origin'
                }
            );

            if (!response.ok) return;

            const data = await response.json();

            updateNotificationCount(data.unread_count);

        } catch (error) {
            console.error(
                'Notification count refresh failed:',
                error
            );
        }
    }


    /* ---------------------------------
       MARK ONE NOTIFICATION AS READ
    --------------------------------- */

    async function markNotificationAsRead(id) {
        const response = await fetch(
            `${notificationConfig.readUrl}/${encodeURIComponent(id)}/read`,
            {
                method: 'PATCH',
                headers: notificationHeaders(),
                credentials: 'same-origin'
            }
        );

        if (!response.ok) {
            throw new Error('Unable to mark notification as read.');
        }

        const data = await response.json();

        updateNotificationCount(data.unread_count);

        return data;
    }


    /* ---------------------------------
       MARK ALL AS READ
    --------------------------------- */

    async function markAllNotificationsAsRead() {
        if (!notificationConfig || !markAllRead) return;

        markAllRead.disabled = true;

        try {
            const response = await fetch(
                notificationConfig.readAllUrl,
                {
                    method: 'PATCH',
                    headers: notificationHeaders(),
                    credentials: 'same-origin'
                }
            );

            if (!response.ok) {
                throw new Error('Unable to update notifications.');
            }

            const data = await response.json();

            updateNotificationCount(data.unread_count);

            await loadNotifications();

        } catch (error) {
            alert('We could not mark notifications as read. Please try again.');
        } finally {
            markAllRead.disabled = false;
        }
    }


    /* ---------------------------------
       EVENT LISTENERS
    --------------------------------- */

    if (notificationConfig) {

        // Load notifications when dropdown opens.
        notificationTrigger.addEventListener(
            'shown.bs.dropdown',
            loadNotifications
        );

        // Mark all notifications as read.
        markAllRead?.addEventListener(
            'click',
            markAllNotificationsAsRead
        );

        // Mark individual notifications as read before navigation.
        notificationList?.addEventListener('click', async event => {
            const item = event.target.closest('.notification-item');

            if (!item) return;

            const notificationId = item.dataset.notificationId;
            const destination = item.getAttribute('href');

            if (!notificationId) return;

            event.preventDefault();

            try {
                await markNotificationAsRead(notificationId);

                if (destination && destination !== '#') {
                    window.location.href = destination;
                } else {
                    await loadNotifications();
                }

            } catch (error) {
                console.error(
                    'Could not mark notification as read:',
                    error
                );

                alert('Unable to open this notification. Please try again.');
            }
        });

        // Initial unread count.
        refreshNotificationCount();

        // Refresh the unread count periodically.
        notificationTimer = window.setInterval(
            refreshNotificationCount,
            60000
        );
    }


    /* =================================
       SEARCH INTERFACE
    ================================= */

    const searchModal = document.getElementById('searchModal');
    const searchInput = document.getElementById('globalSearch');
    const searchForm = document.getElementById('searchForm');
    const searchResults = document.getElementById('searchResults');
    const searchHint = document.getElementById('searchHint');

    let searchTimer = null;
    let activeSearchController = null;

    const searchGroups = [
        {
            key: 'neighbourhoods',
            title: 'Neighbourhoods',
            icon: 'geo-alt'
        },
        {
            key: 'lgas',
            title: 'Local Government Areas',
            icon: 'map'
        },
        {
            key: 'categories',
            title: 'Categories',
            icon: 'grid'
        },
        {
            key: 'reports',
            title: 'Community Reports',
            icon: 'broadcast'
        }
    ];

    if (searchModal && searchInput) {
        searchModal.addEventListener('shown.bs.modal', () => {
            searchInput.focus();
        });

        searchModal.addEventListener('hidden.bs.modal', () => {
            searchInput.value = '';

            if (searchResults) {
                searchResults.innerHTML = '';
            }

            if (searchHint) {
                searchHint.textContent =
                    'Discover locations, reports and local information.';
            }

            if (activeSearchController) {
                activeSearchController.abort();
                activeSearchController = null;
            }

            clearTimeout(searchTimer);
        });
    }

    function showSearchMessage(message, type = 'muted') {
        if (!searchResults) return;

        searchResults.innerHTML = '';

        const paragraph = document.createElement('p');
        paragraph.className = `small text-${type} mb-0`;
        paragraph.textContent = message;

        searchResults.appendChild(paragraph);
    }

    function createSearchResult(result, icon) {
        const button = document.createElement('button');

        button.type = 'button';
        button.className =
            'search-result-item w-100 text-start border-0 bg-transparent';

        const iconElement = document.createElement('i');
        iconElement.className = `bi bi-${icon}`;

        const details = document.createElement('span');
        details.className = 'search-result-details';

        const title = document.createElement('strong');
        title.textContent = result.title;

        const subtitle = document.createElement('small');
        subtitle.textContent = result.subtitle || '';

        details.appendChild(title);
        details.appendChild(subtitle);

        button.appendChild(iconElement);
        button.appendChild(details);

        button.addEventListener('click', () => {
            handleSearchResult(result);
        });

        return button;
    }

    function renderSearchResults(data) {
        if (!searchResults) return;

        searchResults.innerHTML = '';

        let totalResults = 0;

        searchGroups.forEach(group => {
            const results = data.results?.[group.key] || [];

            if (!results.length) return;

            totalResults += results.length;

            const section = document.createElement('div');
            section.className = 'search-result-group mb-3';

            const heading = document.createElement('h6');
            heading.className =
                'search-result-heading text-muted small fw-bold mb-2';

            heading.textContent = group.title;

            section.appendChild(heading);

            results.forEach(result => {
                const icon = result.type === 'category'
                    ? (result.icon || group.icon)
                    : group.icon;

                section.appendChild(createSearchResult(result, icon));
            });

            searchResults.appendChild(section);
        });

        if (totalResults === 0) {
            showSearchMessage(
                'No matching results found. Try another search.'
            );
        } else if (searchHint) {
            searchHint.textContent =
                `${totalResults} matching result(s) found.`;
        }
    }

    function handleSearchResult(result) {

        if (result.type === 'neighbourhood') {
            const form = document.createElement('form');

            form.method = 'POST';
            form.action = searchInput.dataset.locationUrl;

            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.content;

            if (!csrfToken) {
                showSearchMessage(
                    'Unable to update your location. Please refresh and try again.',
                    'danger'
                );
                return;
            }

            const tokenInput = document.createElement('input');
            tokenInput.type = 'hidden';
            tokenInput.name = '_token';
            tokenInput.value = csrfToken;

            const locationInput = document.createElement('input');
            locationInput.type = 'hidden';
            locationInput.name = 'neighbourhood_id';
            locationInput.value = result.id;

            form.appendChild(tokenInput);
            form.appendChild(locationInput);

            document.body.appendChild(form);
            form.submit();

            return;
        }

        if (result.url) {
            window.location.href = result.url;
        }
    }

    async function performSearch(term) {
        if (!searchInput) return;

        if (activeSearchController) {
            activeSearchController.abort();
        }

        activeSearchController = new AbortController();

        const controller = activeSearchController;

        showSearchMessage('Searching NEYBA...');

        if (searchHint) {
            searchHint.textContent =
                'Looking through local information...';
        }

        try {
            const searchUrl = new URL(
                searchInput.dataset.searchUrl,
                window.location.origin
            );

            searchUrl.searchParams.set('q', term);

            const response = await fetch(searchUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin',
                signal: controller.signal
            });

            if (!response.ok) {
                throw new Error('Search request failed.');
            }

            const data = await response.json();

            if (activeSearchController !== controller) return;

            renderSearchResults(data);

        } catch (error) {
            if (error.name === 'AbortError') return;

            showSearchMessage(
                'We could not complete your search. Please try again.',
                'danger'
            );

            if (searchHint) {
                searchHint.textContent =
                    'Search temporarily unavailable.';
            }
        }
    }

    if (searchInput && searchResults) {
        searchInput.addEventListener('input', () => {
            const term = searchInput.value.trim();

            clearTimeout(searchTimer);

            if (activeSearchController) {
                activeSearchController.abort();
                activeSearchController = null;
            }

            if (term.length < 2) {
                searchResults.innerHTML = '';

                if (searchHint) {
                    searchHint.textContent =
                        'Enter at least 2 characters to search.';
                }

                return;
            }

            searchTimer = setTimeout(() => {
                performSearch(term);
            }, 350);
        });
    }

    if (searchForm) {
        searchForm.addEventListener('submit', event => {
            event.preventDefault();

            const term = searchInput?.value.trim();

            if (term && term.length >= 2) {
                clearTimeout(searchTimer);
                performSearch(term);
            }
        });
    }


    /* =================================
       ASK NEYBA CHAT INTERFACE
    ================================= */

    const askModal = document.getElementById('askNeybaModal');
    const askForm = document.getElementById('askNeybaForm');
    const askInput = document.getElementById('askNeybaInput');
    const askMessages = document.getElementById('askNeybaMessages');
    const askHistory = document.getElementById('askNeybaHistory');
    const askNewChat = document.getElementById('askNeybaNewChat');
    const askSendButton = document.getElementById('askNeybaSend');
    const askStatus = document.getElementById('askNeybaStatus');

    let activeConversationId = null;
    let isSendingAsk = false;
    let historyRequestController = null;
    let conversationRequestController = null;

    const askConfig = askForm ? {
        askUrl: askForm.dataset.askUrl,
        historyUrl: askForm.dataset.historyUrl,
        showUrl: askForm.dataset.showUrl,
        deleteUrl: askForm.dataset.deleteUrl
    } : null;


    /* ---------------------------------
       REQUEST HELPERS
    --------------------------------- */

    function askHeaders() {
        return {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector(
                'meta[name="csrf-token"]'
            )?.content || ''
        };
    }

    function showAskStatus(message, type = 'muted') {
        if (!askStatus) return;

        askStatus.textContent = message;
        askStatus.className = `small text-${type} mt-2`;
    }

    function scrollAskToBottom() {
        if (!askMessages) return;

        requestAnimationFrame(() => {
            askMessages.scrollTo({
                top: askMessages.scrollHeight,
                behavior: 'smooth'
            });
        });
    }

    function formatAskTime(dateValue = null) {
        const date = dateValue ? new Date(dateValue) : new Date();

        if (Number.isNaN(date.getTime())) return '';

        return date.toLocaleTimeString([], {
            hour: 'numeric',
            minute: '2-digit'
        });
    }


    /* ---------------------------------
       WELCOME SCREEN
    --------------------------------- */

    function showAskWelcome() {
        if (!askMessages) return;

        askMessages.innerHTML = '';

        const welcome = document.createElement('div');
        welcome.className = 'ask-welcome';

        const icon = document.createElement('div');
        icon.className = 'ask-icon';
        icon.innerHTML = '<i class="bi bi-stars"></i>';

        const eyebrow = document.createElement('span');
        eyebrow.className = 'ask-welcome-eyebrow';
        eyebrow.textContent = 'YOUR COMMUNITY, INFORMED';

        const heading = document.createElement('h5');
        heading.textContent = 'How can I help you today?';

        const description = document.createElement('p');
        description.textContent =
            'Ask about your neighbourhood, local reports and what is happening around you.';

        const suggestions = document.createElement('div');
        suggestions.className = 'ask-suggestions';

        const questions = [
            {
                icon: 'broadcast',
                title: 'Local updates',
                question: "What's happening in my area?"
            },
            {
                icon: 'lightning-charge',
                title: 'Electricity',
                question: 'Are there any electricity reports?'
            },
            {
                icon: 'droplet',
                title: 'Water supply',
                question: 'Show me water supply reports.'
            }
        ];

        questions.forEach(item => {
            const button = document.createElement('button');

            button.type = 'button';
            button.className = 'ask-suggestion';
            button.dataset.question = item.question;

            const suggestionIcon = document.createElement('span');
            suggestionIcon.className = 'ask-suggestion-icon';
            suggestionIcon.innerHTML =
                `<i class="bi bi-${item.icon}"></i>`;

            const text = document.createElement('span');
            text.className = 'ask-suggestion-text';

            const title = document.createElement('strong');
            title.textContent = item.title;

            const question = document.createElement('small');
            question.textContent = item.question;

            text.append(title, question);
            button.append(suggestionIcon, text);

            suggestions.appendChild(button);
        });

        welcome.append(
            icon,
            eyebrow,
            heading,
            description,
            suggestions
        );

        askMessages.appendChild(welcome);
    }


    /* ---------------------------------
       MESSAGE RENDERING
    --------------------------------- */

    function createAskMessage(role, content, createdAt = null) {
        const isUser = role === 'user';

        const wrapper = document.createElement('article');
        wrapper.className =
            `ask-message-row ${isUser ? 'user' : 'assistant'}`;

        const avatar = document.createElement('div');
        avatar.className = 'ask-message-avatar';

        avatar.innerHTML = isUser
            ? '<i class="bi bi-person-fill"></i>'
            : '<i class="bi bi-stars"></i>';

        const messageColumn = document.createElement('div');
        messageColumn.className = 'ask-message-column';

        const heading = document.createElement('div');
        heading.className = 'ask-message-heading';

        const sender = document.createElement('strong');
        sender.textContent = isUser ? 'You' : 'NEYBA';

        const time = document.createElement('time');
        time.className = 'ask-message-time';
        time.textContent = formatAskTime(createdAt);

        heading.append(sender, time);

        const bubble = document.createElement('div');
        bubble.className = 'ask-message-bubble';

        const message = document.createElement('div');
        message.className = 'ask-message-content';
        message.textContent = content;

        bubble.appendChild(message);
        messageColumn.append(heading, bubble);
        wrapper.append(avatar, messageColumn);

        return wrapper;
    }

    function appendAskMessage(role, content, createdAt = null) {
        if (!askMessages) return;

        const welcome = askMessages.querySelector('.ask-welcome');

        if (welcome) {
            welcome.remove();
        }

        askMessages.appendChild(
            createAskMessage(role, content, createdAt)
        );

        scrollAskToBottom();
    }


    /* ---------------------------------
       TYPING INDICATOR
    --------------------------------- */

    function showAskTyping() {
        if (!askMessages) return;

        removeAskTyping();

        const typing = document.createElement('div');
        typing.className = 'ask-typing';
        typing.id = 'askNeybaTyping';

        const avatar = document.createElement('div');
        avatar.className = 'ask-message-avatar';
        avatar.innerHTML = '<i class="bi bi-stars"></i>';

        const content = document.createElement('div');
        content.className = 'ask-typing-content';

        const label = document.createElement('span');
        label.textContent = 'NEYBA is thinking';

        const dots = document.createElement('div');
        dots.className = 'ask-typing-dots';
        dots.innerHTML = '<span></span><span></span><span></span>';

        content.append(label, dots);
        typing.append(avatar, content);

        askMessages.appendChild(typing);

        scrollAskToBottom();
    }

    function removeAskTyping() {
        document.getElementById('askNeybaTyping')?.remove();
    }


    /* ---------------------------------
       LOADING STATE
    --------------------------------- */

    function setAskLoading(loading) {
        isSendingAsk = loading;

        if (askSendButton) {
            askSendButton.disabled = loading;

            askSendButton.innerHTML = loading
                ? '<span class="spinner-border spinner-border-sm"></span>'
                : '<i class="bi bi-send-fill"></i>';
        }

        if (askInput) {
            askInput.disabled = loading;
        }

        if (askNewChat) {
            askNewChat.disabled = loading;
        }
    }


    /* ---------------------------------
       CONVERSATION URLS
    --------------------------------- */

    function conversationShowUrl(id) {
        return askConfig.showUrl.replace(
            '__ID__',
            encodeURIComponent(id)
        );
    }

    function conversationDeleteUrl(id) {
        return askConfig.deleteUrl.replace(
            '__ID__',
            encodeURIComponent(id)
        );
    }


    /* ---------------------------------
       LOAD CONVERSATION HISTORY
    --------------------------------- */

    async function loadAskHistory() {
        if (!askHistory || !askConfig) return;

        if (historyRequestController) {
            historyRequestController.abort();
        }

        historyRequestController = new AbortController();

        const controller = historyRequestController;

        askHistory.innerHTML = `
            <div class="ask-history-loading">
                <span class="spinner-border spinner-border-sm"></span>
                <span>Loading conversations...</span>
            </div>
        `;

        try {
            const response = await fetch(askConfig.historyUrl, {
                headers: askHeaders(),
                credentials: 'same-origin',
                signal: controller.signal
            });

            if (!response.ok) {
                throw new Error('Unable to load conversation history.');
            }

            const data = await response.json();

            if (historyRequestController !== controller) return;

            renderAskHistory(data.conversations || []);

        } catch (error) {
            if (error.name === 'AbortError') return;

            askHistory.innerHTML = '';

            const message = document.createElement('p');
            message.className = 'ask-history-error';
            message.textContent =
                'Could not load conversation history.';

            askHistory.appendChild(message);
        }
    }

    function renderAskHistory(conversations) {
        if (!askHistory) return;

        askHistory.innerHTML = '';

        if (!conversations.length) {
            const empty = document.createElement('div');
            empty.className = 'ask-history-empty';

            const icon = document.createElement('i');
            icon.className = 'bi bi-chat-square-text';

            const text = document.createElement('p');
            text.textContent =
                'Your conversations will appear here.';

            empty.append(icon, text);
            askHistory.appendChild(empty);

            return;
        }

        conversations.forEach(conversation => {
            const item = document.createElement('div');
            item.className = 'ask-history-item';

            const openButton = document.createElement('button');

            openButton.type = 'button';
            openButton.className = 'ask-history-open';

            if (
                Number(conversation.id) === Number(activeConversationId)
            ) {
                openButton.classList.add('active');
            }

            const icon = document.createElement('i');
            icon.className = 'bi bi-chat-left-text';

            const details = document.createElement('span');
            details.className = 'ask-history-details';

            const title = document.createElement('strong');
            title.className = 'ask-history-title';
            title.textContent =
                conversation.title || 'New conversation';

            const area = document.createElement('small');
            area.className = 'ask-history-area';
            area.textContent =
                conversation.neighbourhood?.name ||
                'General conversation';

            details.append(title, area);
            openButton.append(icon, details);

            openButton.addEventListener('click', () => {
                loadAskConversation(conversation.id);
            });

            const deleteButton = document.createElement('button');

            deleteButton.type = 'button';
            deleteButton.className = 'ask-history-delete';
            deleteButton.setAttribute(
                'aria-label',
                'Delete conversation'
            );
            deleteButton.title = 'Delete conversation';
            deleteButton.innerHTML =
                '<i class="bi bi-trash3"></i>';

            deleteButton.addEventListener('click', () => {
                deleteAskConversation(conversation.id);
            });

            item.append(openButton, deleteButton);
            askHistory.appendChild(item);
        });
    }


    /* ---------------------------------
       OPEN EXISTING CONVERSATION
    --------------------------------- */

    async function loadAskConversation(id) {
        if (!askConfig || isSendingAsk) return;

        if (conversationRequestController) {
            conversationRequestController.abort();
        }

        conversationRequestController = new AbortController();

        const controller = conversationRequestController;

        try {
            showAskStatus('Opening conversation...');

            const response = await fetch(
                conversationShowUrl(id),
                {
                    headers: askHeaders(),
                    credentials: 'same-origin',
                    signal: controller.signal
                }
            );

            if (!response.ok) {
                throw new Error('Could not open this conversation.');
            }

            const data = await response.json();
            const conversation = data.conversation;

            if (!conversation) {
                throw new Error('Conversation data was not returned.');
            }

            if (conversationRequestController !== controller) return;

            activeConversationId = conversation.id;
            askMessages.innerHTML = '';

            if (!conversation.messages?.length) {
                showAskWelcome();
            } else {
                conversation.messages.forEach(message => {
                    appendAskMessage(
                        message.role,
                        message.content,
                        message.created_at
                    );
                });
            }

            showAskStatus(
                conversation.neighbourhood?.name
                    ? `Conversation area: ${conversation.neighbourhood.name}`
                    : 'Your conversation is open.'
            );

            await loadAskHistory();

        } catch (error) {
            if (error.name === 'AbortError') return;

            showAskStatus(error.message, 'danger');
        }
    }


    /* ---------------------------------
       DELETE CONVERSATION
    --------------------------------- */

    async function deleteAskConversation(id) {
        if (isSendingAsk) return;

        if (!confirm('Delete this conversation permanently?')) {
            return;
        }

        try {
            const response = await fetch(
                conversationDeleteUrl(id),
                {
                    method: 'DELETE',
                    headers: askHeaders(),
                    credentials: 'same-origin'
                }
            );

            if (!response.ok) {
                throw new Error('Unable to delete this conversation.');
            }

            if (Number(activeConversationId) === Number(id)) {
                activeConversationId = null;
                showAskWelcome();
            }

            showAskStatus(
                'Conversation deleted successfully.',
                'success'
            );

            await loadAskHistory();

        } catch (error) {
            showAskStatus(error.message, 'danger');
        }
    }


    /* ---------------------------------
       START NEW CONVERSATION
    --------------------------------- */

    async function startAskNewChat() {
        if (isSendingAsk) return;

        if (conversationRequestController) {
            conversationRequestController.abort();
            conversationRequestController = null;
        }

        activeConversationId = null;

        showAskWelcome();

        if (askInput) {
            askInput.value = '';
            askInput.focus();
        }

        showAskStatus('A fresh conversation is ready.');

        await loadAskHistory();
    }


    /* ---------------------------------
       SEND QUESTION
    --------------------------------- */

    async function sendAskQuestion(question) {
        if (!question || isSendingAsk || !askConfig) return;

        setAskLoading(true);

        showAskStatus(
            'NEYBA is checking local information...'
        );

        appendAskMessage('user', question);

        showAskTyping();

        try {
            const response = await fetch(askConfig.askUrl, {
                method: 'POST',
                headers: askHeaders(),
                credentials: 'same-origin',
                body: JSON.stringify({
                    question,
                    conversation_id: activeConversationId
                })
            });

            const data = await response.json();

            if (!response.ok) {
                const validationMessage = data.errors
                    ? Object.values(data.errors).flat().join(' ')
                    : data.message;

                throw new Error(
                    validationMessage ||
                    'NEYBA could not process your question.'
                );
            }

            activeConversationId = data.conversation_id;

            removeAskTyping();

            appendAskMessage('assistant', data.answer);

            showAskStatus(
                data.data?.neighbourhood
                    ? `Information for ${data.data.neighbourhood}`
                    : 'Response received.'
            );

            await loadAskHistory();

        } catch (error) {
            removeAskTyping();

            const isDailyLimit = error.message?.toLowerCase()
                .includes('daily ai question limit');

            appendAskMessage(
                'assistant',
                `I couldn't complete that request. ${error.message}`
            );

            if (isDailyLimit) {
                showAskStatus(
                    'Daily AI limit reached. Please try again tomorrow.',
                    'warning'
                );
            } else {
                showAskStatus(
                    'Something went wrong. Please try again.',
                    'danger'
                );
            }

        } finally {
            removeAskTyping();
            setAskLoading(false);
            askInput?.focus();
        }
    }


    /* ---------------------------------
       INITIALIZE ASK NEYBA
    --------------------------------- */

    if (askForm && askInput && askMessages && askConfig) {

        askForm.addEventListener('submit', event => {
            event.preventDefault();

            const question = askInput.value.trim();

            if (!question || isSendingAsk) return;

            askInput.value = '';

            sendAskQuestion(question);
        });

        askMessages.addEventListener('click', event => {
            const suggestion = event.target.closest('.ask-suggestion');

            if (!suggestion || isSendingAsk) return;

            const question = suggestion.dataset.question;

            if (question) {
                sendAskQuestion(question);
            }
        });

        askNewChat?.addEventListener(
            'click',
            startAskNewChat
        );

        askModal?.addEventListener('shown.bs.modal', () => {
            if (!activeConversationId) {
                showAskWelcome();
            }

            loadAskHistory();
            askInput?.focus();
        });

        askModal?.addEventListener('hidden.bs.modal', () => {
            if (askInput) {
                askInput.value = '';
            }

            showAskStatus('');
        });
    }


    /* =================================
       HEADER INITIALIZATION
    ================================= */

    updateNotificationCount();


    /* =================================
       PROFILE PHOTO CROPPER
    ================================= */

    const photoInput = document.getElementById('profile_photo');
    const photoForm = document.querySelector('.profile-photo-form');

    const previewContainer = document.getElementById(
        'profilePhotoPreviewContainer'
    );

    const cropperStage = document.getElementById('profileCropperStage');

    const cropModalElement = document.getElementById(
        'profilePhotoCropModal'
    );

    const zoomInButton = document.getElementById('profileCropZoomIn');
    const zoomOutButton = document.getElementById('profileCropZoomOut');
    const resetButton = document.getElementById('profileCropReset');
    const saveButton = document.getElementById('profileCropSave');

    if (
        photoInput &&
        photoForm &&
        previewContainer &&
        cropperStage &&
        cropModalElement
    ) {
        let cropper = null;
        let imageUrl = null;
        let pendingImage = null;
        let isProcessing = false;

        const cropModal = Modal.getOrCreateInstance(cropModalElement);


        function clearCropper() {
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }

            cropperStage.replaceChildren();

            if (imageUrl) {
                URL.revokeObjectURL(imageUrl);
                imageUrl = null;
            }

            pendingImage = null;
        }

        function resetSaveButton() {
            if (!saveButton) return;

            saveButton.disabled = false;
            saveButton.innerHTML = 'Save Photo';
            isProcessing = false;
        }

        // Validate selected image and open the editor.
        photoInput.addEventListener('change', () => {
            const file = photoInput.files?.[0];

            if (!file) return;

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Please select a JPG, PNG or WEBP image.');
                photoInput.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Your image must not exceed 2MB.');
                photoInput.value = '';
                return;
            }

            

            clearCropper();

            imageUrl = URL.createObjectURL(file);

            const image = new Image();
            image.src = imageUrl;
            image.alt = 'Profile photo to crop';

            pendingImage = image;

            previewContainer.classList.remove('d-none');

            cropModal.show();
        });

        // Initialize Cropper only after the Bootstrap modal is visible.
        cropModalElement.addEventListener('shown.bs.modal', async () => {
            if (!pendingImage) return;

            try {
                cropper = new Cropper(pendingImage, {
                    container: cropperStage
                });

                const cropperImage = cropper.getCropperImage();

                if (!cropperImage) {
                    throw new Error('Cropper image could not be initialized.');
                }

                // Wait until the image has loaded.
                await cropperImage.$ready();

                // Allow the visible container to finish rendering.
                await new Promise(resolve => {
                    requestAnimationFrame(() => {
                        requestAnimationFrame(resolve);
                    });
                });

                const selection = cropper.getCropperSelection();

                if (!selection) {
                    throw new Error('Crop selection could not be initialized.');
                }

                // Make the profile photo crop square.
                selection.aspectRatio = 1;
                selection.$reset();

                console.log('Profile photo editor initialized successfully.');

            } catch (error) {
                console.error('Cropper initialization failed:', error);

                alert('Unable to open the photo editor. Please try another image.');

                clearCropper();
                cropModal.hide();
            }
        });

        // Zoom in.
        zoomInButton?.addEventListener('click', () => {
            cropper?.getCropperImage()?.$zoom(0.1);
        });

        // Zoom out.
        zoomOutButton?.addEventListener('click', () => {
            cropper?.getCropperImage()?.$zoom(-0.1);
        });

        // Reset image position and crop selection.
        resetButton?.addEventListener('click', () => {
            const image = cropper?.getCropperImage();
            const selection = cropper?.getCropperSelection();

            image?.$resetTransform();
            selection?.$reset();
        });

        // Export and upload the cropped image.
        saveButton?.addEventListener('click', async () => {
            if (!cropper || isProcessing) {
                if (!cropper) {
                    alert('Please select a photo first.');
                }

                return;
            }

            isProcessing = true;
            saveButton.disabled = true;

            const originalButtonContent = saveButton.innerHTML;

            saveButton.innerHTML = `
            <span class="spinner-border spinner-border-sm me-2"></span>
            Processing...
        `;

            try {
                const selection = cropper.getCropperSelection();

                if (!selection) {
                    throw new Error('No crop selection was found.');
                }

                const canvas = await selection.$toCanvas({
                    width: 512,
                    height: 512
                });

                if (!canvas || canvas.width === 0 || canvas.height === 0) {
                    throw new Error('The cropped image has invalid dimensions.');
                }

                const blob = await new Promise(resolve => {
                    canvas.toBlob(resolve, 'image/jpeg', 0.90);
                });

                if (!blob) {
                    throw new Error('Unable to export the cropped image.');
                }

                const croppedFile = new File(
                    [blob],
                    'profile-photo.jpg',
                    {
                        type: 'image/jpeg',
                        lastModified: Date.now()
                    }
                );

                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(croppedFile);

                photoInput.files = dataTransfer.files;

                clearCropper();

                cropModal.hide();

                // Submit the existing Laravel photo upload form.
                photoForm.requestSubmit();

            } catch (error) {
                console.error('Photo cropping failed:', error);

                alert('Unable to crop this image. Please try again.');

                saveButton.disabled = false;
                saveButton.innerHTML = originalButtonContent;
                isProcessing = false;
            }
        });

        // Clean up when the editor closes.
        cropModalElement.addEventListener('hidden.bs.modal', () => {
            if (isProcessing) return;

            clearCropper();
            resetSaveButton();
        });
    }

});
