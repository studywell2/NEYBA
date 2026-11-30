
import './bootstrap';
import 'bootstrap';
import '../css/app.css';

document.addEventListener('DOMContentLoaded', () => {

    /* =================================
       LOCATION SELECTOR
    ================================= */

    // Location selection is now handled by Laravel forms.
    // This keeps the selected location synchronized with the session.


    /* =================================
       NOTIFICATION SYSTEM
    ================================= */

    const notificationCount = document.getElementById(
        'notificationCount'
    );

    const markAllRead = document.getElementById(
        'markAllRead'
    );

    const notificationList = document.getElementById(
        'notificationList'
    );

    function updateNotificationCount() {
        const unreadNotifications = document.querySelectorAll(
            '.notification-item.unread'
        ).length;

        if (notificationCount) {
            notificationCount.textContent = unreadNotifications;

            notificationCount.style.display =
                unreadNotifications > 0 ? 'grid' : 'none';
        }
    }

    if (markAllRead) {
        markAllRead.addEventListener('click', () => {
            document.querySelectorAll(
                '.notification-item.unread'
            ).forEach(notification => {
                notification.classList.remove('unread');
            });

            updateNotificationCount();
        });
    }

    if (notificationList) {
        notificationList.addEventListener('click', event => {
            const notification = event.target.closest(
                '.notification-item'
            );

            if (notification) {
                notification.classList.remove('unread');
                updateNotificationCount();
            }
        });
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
            searchResults.innerHTML = '';
            searchHint.textContent =
                'Discover locations, reports and local information.';

            if (activeSearchController) {
                activeSearchController.abort();
            }

            clearTimeout(searchTimer);
        });
    }

    function showSearchMessage(message, type = 'muted') {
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

                section.appendChild(
                    createSearchResult(result, icon)
                );
            });

            searchResults.appendChild(section);
        });

        if (totalResults === 0) {
            showSearchMessage(
                'No matching results found. Try another search.'
            );
        } else {
            searchHint.textContent =
                `${totalResults} matching result(s) found.`;
        }
    }

    function handleSearchResult(result) {
        // SELECT A NEIGHBOURHOOD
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

        // Other result types will be connected to their
        // destination pages as those features are implemented.
        searchInput.value = result.title;
        searchInput.focus();
    }

    async function performSearch(term) {
        if (activeSearchController) {
            activeSearchController.abort();
        }

        activeSearchController = new AbortController();

        showSearchMessage('Searching NEYBA...');

        searchHint.textContent = 'Looking through local information...';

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
                signal: activeSearchController.signal
            });

            if (!response.ok) {
                throw new Error('Search request failed.');
            }

            const data = await response.json();

            renderSearchResults(data);

        } catch (error) {
            if (error.name === 'AbortError') return;

            showSearchMessage(
                'We could not complete your search. Please try again.',
                'danger'
            );

            searchHint.textContent = 'Search temporarily unavailable.';
        }
    }

    if (searchInput && searchResults) {
        searchInput.addEventListener('input', () => {
            const term = searchInput.value.trim();

            clearTimeout(searchTimer);

            if (activeSearchController) {
                activeSearchController.abort();
            }

            if (term.length < 2) {
                searchResults.innerHTML = '';

                searchHint.textContent =
                    'Enter at least 2 characters to search.';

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

            const term = searchInput.value.trim();

            if (term.length >= 2) {
                clearTimeout(searchTimer);
                performSearch(term);
            }
        });
    }


    /* =================================
       ASK NEYBA INTERFACE
    ================================= */

    const askForm = document.getElementById('askNeybaForm');
    const askInput = document.getElementById('askNeybaInput');
    const askResponse = document.getElementById('askNeybaResponse');

    if (askForm) {
        askForm.addEventListener('submit', event => {
            event.preventDefault();

            const question = askInput.value.trim();

            if (!question) return;

            console.log('NEYBA question:', question);

            askResponse.classList.remove('d-none');

            askInput.value = '';

            // AI API integration will be implemented separately.
        });
    }


    /* =================================
       HEADER INITIALIZATION
    ================================= */

    updateNotificationCount();

});
