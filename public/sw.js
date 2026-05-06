const CACHE_NAME = 'nozata-sounds-v1';
const SOUND_ROUTE_KEY = '/soundscape/stream/';

self.addEventListener('fetch', (event) => {
    const { request } = event;
    if (!request.url.includes(SOUND_ROUTE_KEY)) return;

    event.respondWith(
        caches.open(CACHE_NAME).then(async (cache) => {
            const cached = await cache.match(request);
            if (cached) return cached;

            const response = await fetch(request);
            if (response && response.status === 200) {
                cache.put(request, response.clone());
            }

            return response;
        })
    );
});
