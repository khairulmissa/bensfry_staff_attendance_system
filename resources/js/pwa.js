// Daftar Service Worker (untuk page "Tiada Sambungan" dan PWA).
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch((error) => {
            console.error('Service Worker gagal didaftarkan:', error);
        });
    });
}