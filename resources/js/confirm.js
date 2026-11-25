// Borang dengan class "js-confirm-form" akan tanya pengesahan sebelum dihantar.
// Mesej diambil dari atribut data-confirm="...".
document.querySelectorAll('.js-confirm-form').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});