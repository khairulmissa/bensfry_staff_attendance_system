// Klik pada tarikh dalam kalendar → isi tarikh dalam borang "Tanda Hari".
const dayOffForm = document.querySelector('.js-day-off-form');

if (dayOffForm) {
    document.querySelectorAll('.js-calendar-day').forEach((cell) => {
        cell.addEventListener('click', (event) => {
            // Abaikan klik pada butang × (buang tanda)
            if (event.target.closest('form')) {
                return;
            }

            dayOffForm.querySelector('[name="date_from"]').value = cell.dataset.date;
            dayOffForm.querySelector('[name="date_to"]').value = cell.dataset.date;

            dayOffForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
            dayOffForm.querySelector('[name="type"]').focus();
        });
    });
}