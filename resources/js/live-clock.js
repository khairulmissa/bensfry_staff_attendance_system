// Jam yang bergerak setiap saat (paparan sahaja; masa sebenar direkod oleh server).
const clock = document.querySelector('.js-live-clock');

if (clock) {
    const update = () => {
        clock.textContent = new Date().toLocaleTimeString('en-US', {
            hour: 'numeric',
            minute: '2-digit',
        });
    };

    update();
    setInterval(update, 1000);
}