// Ambil lokasi GPS sebelum borang Clock In / Clock Out dihantar.
document.querySelectorAll('.js-location-form').forEach((form) => {
    form.addEventListener('submit', (event) => {
        event.preventDefault();

        // Semak internet dahulu: Clock In / Clock Out mesti dihantar ke server
        if (!navigator.onLine) {
            alert('Tiada sambungan internet. Sila semak Wi-Fi atau data telefon anda, kemudian cuba lagi.');
            return;
        }

        // Tanya pengesahan dahulu (kalau borang ada data-confirm)
        if (form.dataset.confirm && !confirm(form.dataset.confirm)) {
            return;
        }

        const button = form.querySelector('button[type="submit"]');
        const originalHtml = button.innerHTML;

        if (!navigator.geolocation) {
            alert('Browser anda tidak menyokong GPS.');
            return;
        }

        button.disabled = true;
        button.innerHTML = '<i class="bi bi-geo-alt"></i><span>Mendapatkan lokasi...</span>';

        navigator.geolocation.getCurrentPosition(
            (position) => {
                form.querySelector('[name="latitude"]').value = position.coords.latitude;
                form.querySelector('[name="longitude"]').value = position.coords.longitude;
                form.querySelector('[name="accuracy"]').value = position.coords.accuracy;
                form.submit();
            },
            () => {
                button.disabled = false;
                button.innerHTML = originalHtml;
                alert('Tidak dapat mendapatkan lokasi. Sila benarkan akses lokasi dan cuba lagi.');
            },
            { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
        );
    });
});