/**
 * DocArchive PWA — Service Worker & Push Notification
 * Include file ini di layout dashboard.blade.php
 */

const VAPID_PUBLIC_KEY = document.querySelector('meta[name="vapid-public-key"]')?.content;

// ── Register Service Worker ────────────────────────────────────────────
async function registerSW() {
    if (!('serviceWorker' in navigator)) return null;

    try {
        const reg = await navigator.serviceWorker.register('/sw.js', { scope: '/' });
        console.log('[SW] Registered:', reg.scope);
        return reg;
    } catch (err) {
        console.error('[SW] Registration failed:', err);
        return null;
    }
}

// ── Encode VAPID public key ke Uint8Array ──────────────────────────────
function urlBase64ToUint8Array(base64String) {
    const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
    const base64  = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
    const raw     = atob(base64);
    return Uint8Array.from([...raw].map((c) => c.charCodeAt(0)));
}

// ── Subscribe push notification ────────────────────────────────────────
async function subscribePush(registration) {
    if (!VAPID_PUBLIC_KEY) {
        console.warn('[Push] VAPID public key tidak ditemukan di meta tag.');
        return;
    }

    try {
        const permission = await Notification.requestPermission();
        if (permission !== 'granted') {
            console.warn('[Push] Izin notifikasi ditolak.');
            return;
        }

        const subscription = await registration.pushManager.subscribe({
            userVisibleOnly:      true,
            applicationServerKey: urlBase64ToUint8Array(VAPID_PUBLIC_KEY),
        });

        const { endpoint, keys } = subscription.toJSON();

        // Kirim subscription ke server
        await fetch('/push/subscribe', {
            method:  'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
            },
            body: JSON.stringify({
                endpoint:   endpoint,
                public_key: keys.p256dh,
                auth_token: keys.auth,
            }),
        });

        console.log('[Push] Berhasil subscribe.');
        updateToggleUI(true);
    } catch (err) {
        console.error('[Push] Subscribe gagal:', err);
    }
}

// ── Unsubscribe push notification ──────────────────────────────────────
async function unsubscribePush(registration) {
    try {
        const subscription = await registration.pushManager.getSubscription();
        if (!subscription) return;

        // Beritahu server
        await fetch('/push/unsubscribe', {
            method:  'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
            },
            body: JSON.stringify({ endpoint: subscription.endpoint }),
        });

        await subscription.unsubscribe();
        console.log('[Push] Berhasil unsubscribe.');
        updateToggleUI(false);
    } catch (err) {
        console.error('[Push] Unsubscribe gagal:', err);
    }
}

// ── Update UI tombol toggle notifikasi ────────────────────────────────
function updateToggleUI(subscribed) {
    const btn  = document.getElementById('notif-toggle-btn');
    const text = document.getElementById('notif-toggle-text');
    if (!btn || !text) return;

    if (subscribed) {
        btn.classList.remove('btn-outline-secondary');
        btn.classList.add('btn-success');
        text.textContent = 'Notifikasi Aktif';
        btn.title = 'Klik untuk mematikan notifikasi';
    } else {
        btn.classList.remove('btn-success');
        btn.classList.add('btn-outline-secondary');
        text.textContent = 'Aktifkan Notifikasi';
        btn.title = 'Klik untuk mengaktifkan notifikasi push';
    }
}

// ── Init ───────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', async () => {
    const registration = await registerSW();
    if (!registration) return;

    // Cek status subscription saat ini
    const existing = await registration.pushManager.getSubscription();
    updateToggleUI(!!existing);

    // Tombol toggle di navbar/sidebar
    const toggleBtn = document.getElementById('notif-toggle-btn');
    if (toggleBtn) {
        toggleBtn.addEventListener('click', async () => {
            const current = await registration.pushManager.getSubscription();
            if (current) {
                await unsubscribePush(registration);
            } else {
                await subscribePush(registration);
            }
        });
    }
});
