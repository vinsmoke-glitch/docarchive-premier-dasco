{{--
=============================================================================
INSTRUKSI INTEGRASI — tambahkan bagian-bagian ini ke dashboard.blade.php
=============================================================================
--}}


{{-- ① Tambahkan ini di dalam <head> ─────────────────────────────────────── --}}

<link rel="manifest" href="/manifest.json">
<meta name="theme-color" content="#1a2e4a">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="apple-mobile-web-app-title" content="DocArchive">
<meta name="vapid-public-key" content="{{ config('webpush.vapid.public_key') }}">

{{-- iOS: Apple Touch Icon (taruh file icon-192.png di public/icons/) --}}
<link rel="apple-touch-icon" href="/icons/icon-192.png">


{{-- ② Tambahkan tombol ini di navbar/sidebar (sesuaikan tempatnya) ───────── --}}

<button id="notif-toggle-btn"
        class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1"
        title="Aktifkan notifikasi push">
    <i class="bi bi-bell"></i>
    <span id="notif-toggle-text">Aktifkan Notifikasi</span>
</button>


{{-- ③ Tambahkan ini sebelum </body> ─────────────────────────────────────── --}}

<script src="/pwa.js" defer></script>
