const CACHE_NAME = 'moneo-v4';
const APP_SHELL = [
    '/offline.html',
    '/manifest.webmanifest',
    '/favicon.svg',
    '/favicon.ico',
    '/apple-touch-icon.png',
    '/icon-192.png',
    '/icon-512.png',
    '/icon-maskable-512.png',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => cache.addAll(APP_SHELL)),
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches
            .keys()
            .then((keys) =>
                Promise.all(
                    keys
                        .filter(
                            (key) =>
                                key.startsWith('moneo-') && key !== CACHE_NAME,
                        )
                        .map((key) => caches.delete(key)),
                ),
            ),
    );
    self.clients.claim();
});

self.addEventListener('fetch', (event) => {
    if (
        event.request.method !== 'GET' ||
        new URL(event.request.url).origin !== self.location.origin
    ) {
        return;
    }

    event.respondWith(
        fetch(event.request).catch(() =>
            caches
                .match(event.request)
                .then(
                    (response) =>
                        response ||
                        (event.request.mode === 'navigate'
                            ? caches.match('/offline.html')
                            : Response.error()),
                )
                .then((response) => response || Response.error()),
        ),
    );
});
