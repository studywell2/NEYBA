
/*
|--------------------------------------------------------------------------
| NEYBA PROGRESSIVE WEB APP + FIREBASE SERVICE WORKER
|--------------------------------------------------------------------------
*/

importScripts(
    'https://www.gstatic.com/firebasejs/13.4.0/firebase-app-compat.js'
);

importScripts(
    'https://www.gstatic.com/firebasejs/13.4.0/firebase-messaging-compat.js'
);


/*
|--------------------------------------------------------------------------
| CACHE CONFIGURATION
|--------------------------------------------------------------------------
*/

const CACHE_VERSION = 'neyba-static-v1';

const OFFLINE_PAGE = '/offline.html';

const PRECACHE_ASSETS = [
    OFFLINE_PAGE,
    '/images/pwa/icon-192.png',
    '/images/pwa/icon-512.png',
    '/images/brand/neyba-logo.png'
];


/*
|--------------------------------------------------------------------------
| FIREBASE CONFIGURATION
|--------------------------------------------------------------------------
*/

firebase.initializeApp({
    apiKey: 'AIzaSyAldm6W6axdAzH8eJSlfRKaS4LW_cJbhSY',
    authDomain: 'neyba-aa98e.firebaseapp.com',
    projectId: 'neyba-aa98e',
    storageBucket: 'neyba-aa98e.firebasestorage.app',
    messagingSenderId: '982903979938',
    appId: '1:982903979938:web:5b6f622d13b996e5f77cfb'
});

const messaging = firebase.messaging();


/*
|--------------------------------------------------------------------------
| INSTALL SERVICE WORKER
|--------------------------------------------------------------------------
*/

self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_VERSION)
            .then(cache => cache.addAll(PRECACHE_ASSETS))
            .then(() => self.skipWaiting())
    );
});


/*
|--------------------------------------------------------------------------
| ACTIVATE SERVICE WORKER
|--------------------------------------------------------------------------
*/

self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys()
            .then(cacheNames => {
                return Promise.all(
                    cacheNames
                        .filter(name =>
                            name.startsWith('neyba-static-') &&
                            name !== CACHE_VERSION
                        )
                        .map(name => caches.delete(name))
                );
            })
            .then(() => self.clients.claim())
    );
});


/*
|--------------------------------------------------------------------------
| STATIC ASSET CACHE STRATEGY
|--------------------------------------------------------------------------
*/

function isSafeStaticAsset(url) {

    if (url.origin !== self.location.origin) {
        return false;
    }

    // Cache versioned Vite production assets.
    if (url.pathname.startsWith('/build/assets/')) {
        return true;
    }

    // Cache only the public NEYBA branding assets listed here.
    const publicAssets = [
        '/images/brand/neyba-logo.png',
        '/images/pwa/icon-192.png',
        '/images/pwa/icon-512.png'
    ];

    return publicAssets.includes(url.pathname);
}


/*
|--------------------------------------------------------------------------
| FETCH HANDLING
|--------------------------------------------------------------------------
*/

self.addEventListener('fetch', event => {

    const request = event.request;

    const url = new URL(request.url);

    // Only handle GET requests.
    if (request.method !== 'GET') {
        return;
    }

    // Never cache cross-origin requests.
    if (url.origin !== self.location.origin) {
        return;
    }

    // Never cache private or authenticated application pages.
    if (request.mode === 'navigate') {

        event.respondWith(
            fetch(request).catch(async () => {

                const cache = await caches.open(CACHE_VERSION);

                const offlinePage = await cache.match(OFFLINE_PAGE);

                return offlinePage || new Response(
                    'You are currently offline.',
                    {
                        status: 503,
                        headers: {
                            'Content-Type': 'text/plain'
                        }
                    }
                );

            })
        );

        return;
    }

    // Only cache approved public static assets.
    if (!isSafeStaticAsset(url)) {
        return;
    }

    event.respondWith(
        caches.open(CACHE_VERSION).then(async cache => {

            const cachedResponse = await cache.match(request);

            if (cachedResponse) {
                // Return cached asset immediately.
                // Refresh the cache in the background.
                event.waitUntil(
                    fetch(request).then(response => {

                        if (
                            response.ok &&
                            response.type === 'basic' &&
                            !response.headers.has('Set-Cookie') &&
                            !/private|no-store/i.test(
                                response.headers.get('Cache-Control') || ''
                            )
                        ) {
                            return cache.put(
                                request,
                                response.clone()
                            );
                        }

                    }).catch(() => {})
                );

                return cachedResponse;
            }

            try {

                const response = await fetch(request);

                if (
                    response.ok &&
                    response.type === 'basic' &&
                    !response.headers.has('Set-Cookie') &&
                    !/private|no-store/i.test(
                        response.headers.get('Cache-Control') || ''
                    )
                ) {
                    await cache.put(
                        request,
                        response.clone()
                    );
                }

                return response;

            } catch (error) {

                return new Response(
                    'This resource is unavailable offline.',
                    {
                        status: 503,
                        headers: {
                            'Content-Type': 'text/plain'
                        }
                    }
                );

            }

        })
    );

});


/*
|--------------------------------------------------------------------------
| FOREGROUND/BACKGROUND FIREBASE NOTIFICATION HANDLING
|--------------------------------------------------------------------------
*/

messaging.onBackgroundMessage(payload => {

    console.log(
        '[NEYBA] Background message received:',
        payload
    );

    const notificationTitle =
        payload.notification?.title || 'NEYBA Update';

    const notificationOptions = {

        body:
            payload.notification?.body ||
            'You have a new community update.',

        icon: '/images/pwa/icon-192.png',

        badge: '/images/pwa/icon-192.png',

        data: {
            url: payload.data?.url || '/'
        }

    };

    self.registration.showNotification(
        notificationTitle,
        notificationOptions
    );

});


/*
|--------------------------------------------------------------------------
| NOTIFICATION CLICK HANDLING
|--------------------------------------------------------------------------
*/

self.addEventListener('notificationclick', event => {

    event.notification.close();

    const requestedUrl = new URL(
        event.notification.data?.url || '/',
        self.location.origin
    );

    // Only allow navigation within NEYBA.
    const targetUrl =
        requestedUrl.origin === self.location.origin
            ? requestedUrl.href
            : self.location.origin + '/';

    event.waitUntil(

        clients.matchAll({
            type: 'window',
            includeUncontrolled: true
        }).then(windowClients => {

            for (const client of windowClients) {

                if (
                    client.url === targetUrl &&
                    'focus' in client
                ) {
                    return client.focus();
                }

            }

            return clients.openWindow(targetUrl);

        })

    );

});
