self.addEventListener('install', e => {
    e.waitUntil(
        caches.open('umform-cache-v1').then(cache => {
            return cache.addAll([
                '/',
                '/offline'
            ]);
        })
    );
});

self.addEventListener('fetch', e => {
    e.respondWith(
        fetch(e.request).catch(() => caches.match(e.request))
    );
});
