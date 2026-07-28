const CACHE = 'bca-hub-v2';

const ASSETS = [
    './',
    'index.php',
    'notes.php',
    'labsheets.php',
    'past-questions.php',
    'trending.php',
    'assets/css/style.css',
    'assets/js/main.js'
];

self.addEventListener('install', event => {
    event.waitUntil(
        caches
            .open(CACHE)
            .then(cache => cache.addAll(ASSETS))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(cacheNames => {
            return Promise.all(
                cacheNames.map(cacheName => {
                    if (cacheName !== CACHE) {
                        return caches.delete(cacheName);
                    }
                })
            );
        }).then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', event => {
    const request = event.request;
    const requestUrl = new URL(request.url);

    // Do not process Chrome extensions or unsupported URL schemes
    if (
        requestUrl.protocol !== 'http:' &&
        requestUrl.protocol !== 'https:'
    ) {
        return;
    }

    // Only process GET requests
    if (request.method !== 'GET') {
        return;
    }

    event.respondWith(
        fetch(request)
            .then(response => {
                // Do not cache failed responses
                if (
                    !response ||
                    response.status !== 200 ||
                    response.type === 'error'
                ) {
                    return response;
                }

                const responseCopy = response.clone();

                caches.open(CACHE).then(cache => {
                    cache.put(request, responseCopy).catch(error => {
                        console.error('Cache put error:', error);
                    });
                });

                return response;
            })
            .catch(() => {
                return caches.match(request).then(cachedResponse => {
                    if (cachedResponse) {
                        return cachedResponse;
                    }

                    return new Response(
                        'You are offline and this page is not cached.',
                        {
                            status: 503,
                            headers: {
                                'Content-Type': 'text/plain'
                            }
                        }
                    );
                });
            })
    );
});