import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Bevestigingsvraag voor knoppen met data-confirm="..." (bv. verwijderen).
// Vervangt inline onclick-handlers, die door de Content-Security-Policy geblokkeerd worden.
document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-confirm]');
    if (trigger && !window.confirm(trigger.dataset.confirm)) {
        event.preventDefault();
    }
});

// Formulier automatisch versturen bij wijzigen van een <select data-autosubmit>.
document.addEventListener('change', (event) => {
    if (event.target.matches('[data-autosubmit]')) {
        event.target.form?.submit();
    }
});
