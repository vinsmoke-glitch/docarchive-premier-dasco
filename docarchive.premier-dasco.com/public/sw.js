const CACHE_NAME = 'docarchive-v1';
const OFFLINE_URL = '/offline';

// ── Install: cache halaman utama ──────────────────────────────────────
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) =>
            cache.addAll(['/', '/pipeline', '/offline'])
                 .catch(() => { /* skip jika offline saat install */ })
        )
    );
    self.skipWaiting();
});

// ── Activate: hapus cache lama ────────────────────────────────────────
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(
                keys.filter((k) => k !== CACHE_NAME).map((k) => caches.delete(k))
            )
        )
    );
    self.clients.claim();
});

// ── Fetch: network-first, fallback ke cache ───────────────────────────
self.addEventListener('fetch', (event) => {
    if (event.request.method !== 'GET') return;

    event.respondWith(
        fetch(event.request)
            .then((response) => {
                // Simpan ke cache kalau sukses
                if (response.ok) {
                    const clone = response.clone();
                    caches.open(CACHE_NAME).then((c) => c.put(event.request, clone));
                }
                return response;
            })
            .catch(() =>
                caches.match(event.request).then((cached) => cached || caches.match(OFFLINE_URL))
            )
    );
});

// ── Push Notification ─────────────────────────────────────────────────
self.addEventListener('push', (event) => {
    let data = {
        title: 'DocArchive PremierChem',
        body:  'Ada notifikasi baru.',
        url:   '/pipeline',
        icon:  '/icons/icon-192.png',
        badge: '/icons/icon-192.png',
    };

    if (event.data) {
        try {
            data = { ...data, ...event.data.json() };
        } catch (e) {
            data.body = event.data.text();
        }
    }

    event.waitUntil(
        self.registration.showNotification(data.title, {
            body:    data.body,
            icon:    data.icon,
            badge:   data.badge,
            tag:     'pipeline-deadline',   // replace notif lama dengan yang baru
            renotify: true,
            vibrate: [200, 100, 200],
            data:    { url: data.url },
            actions: [
                { action: 'open',    title: 'Buka Pipeline' },
                { action: 'dismiss', title: 'Tutup' },
            ],
        })
    );
});

// ── Klik notifikasi ───────────────────────────────────────────────────
self.addEventListener('notificationclick', (event) => {
    event.notification.close();

    if (event.action === 'dismiss') return;

    const url = event.notification.data?.url || '/pipeline';

    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then((clientList) => {
            // Kalau sudah ada tab yang buka, fokus ke sana
            for (const client of clientList) {
                if (client.url.includes(self.location.origin) && 'focus' in client) {
                    client.navigate(url);
                    return client.focus();
                }
            }
            // Kalau belum, buka tab baru
            if (clients.openWindow) return clients.openWindow(url);
        })
    );
});
