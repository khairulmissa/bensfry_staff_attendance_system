// Service Worker BEN'S FRY
// Tugas: tunjuk page "Tiada Sambungan" bila internet putus.
// Page lain TIDAK disimpan (sentiasa data terkini + privasi pada telefon kongsi).

const CACHE_NAME = 'bensfry-v1';
const OFFLINE_URL = '/offline.html';

const PRECACHE_URLS = [
    OFFLINE_URL,
    '/icons/icon-192.png',
];

// 1. INSTALL: simpan page offline + ikon dalam cache
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => cache.addAll(PRECACHE_URLS))
    );
    self.skipWaiting();
});

// 2. ACTIVATE: buang cache versi lama
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(
                keys.filter((key) => key !== CACHE_NAME).map((key) => caches.delete(key))
            ))
            .then(() => self.clients.claim())
    );
});

// 3. FETCH: untuk navigasi page, cuba internet dahulu. Gagal? Tunjuk page offline.
self.addEventListener('fetch', (event) => {
    if (event.request.mode !== 'navigate') {
        return; // CSS, JS, gambar dan lain-lain: biar browser urus macam biasa
    }

    event.respondWith(
        fetch(event.request).catch(() => caches.match(OFFLINE_URL))
    );
});