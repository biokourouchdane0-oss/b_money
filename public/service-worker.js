const CACHE_NAME = 'b-money-shell-v1';
const SHELL_FILES = [
    '/offline.html',
    '/icons/b-money-192.png',
    '/icons/b-money-512.png',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => cache.addAll(SHELL_FILES))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(keys
                .filter((key) => key.startsWith('b-money-shell-') && key !== CACHE_NAME)
                .map((key) => caches.delete(key))))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const request = event.request;
    if (request.method !== 'GET') return;

    const url = new URL(request.url);
    if (url.origin !== self.location.origin) return;

    // Ne jamais mettre en cache les comptes, les QR codes, les paiements ou les requêtes POST.
    if (/^\/(espace-client|administration|connexion|inscription)(\/|$)/.test(url.pathname)) return;

    if (request.mode === 'navigate' && url.pathname === '/') {
        event.respondWith(
            fetch(request)
                .then((response) => {
                    if (response.ok) {
                        const copy = response.clone();
                        caches.open(CACHE_NAME).then((cache) => cache.put('/', copy));
                    }
                    return response;
                })
                .catch(async () => (await caches.match('/')) || (await caches.match('/offline.html')))
        );
    }
});
