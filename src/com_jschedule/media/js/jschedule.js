document.addEventListener('DOMContentLoaded', () => {
    // Joomla-Options auslesen statt URL selbst bauen
    const options = Joomla.getOptions('jschedule');
    if (!options?.ajaxUrl) {
        console.error('JSchedule: ajaxUrl nicht gefunden');
        return;
    }

    const form = document.querySelector('[data-jschedule-date-form]');
    const dateInput = document.querySelector('[data-jschedule-date-input]');
    if (!form || !dateInput) {
        return;
    }

    let abortController = null;

    const loadDate = async () => {
        if (abortController) {
            abortController.abort();
        }
        abortController = new AbortController();

        const formData = new FormData(form);

        // SEF-kompatible URL aus Joomla verwenden
        const params = new URLSearchParams();
        params.set('layout', 'fragment');
        params.set('format', 'raw');
        params.set('date', formData.get('date'));
        params.set(options.token, '1'); // CSRF-Token

        const content = document.querySelector('.com-jschedule__content');
        if (!content) return;

        content.classList.add('is-loading');

        try {
            const response = await fetch(
                `${options.ajaxUrl}&${params.toString()}`,
                {
                    method: 'GET',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    signal: abortController.signal,
                }
            );

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const html = await response.text();

            const parser = new DOMParser();

            const documentFragment = parser.parseFromString(
                html,
                'text/html'
            );

            const newContent = documentFragment.querySelector(
                '.com-jschedule__content'
            );

            if (!newContent) {
                throw new Error('Missing content fragment');
            }

            content.replaceWith(newContent);

            // Browser-URL sauber aktualisieren
            const sefUrl = new URL(options.ajaxUrl, window.location.origin);
            sefUrl.searchParams.set('date', formData.get('date'));
            window.history.pushState({}, '', sefUrl);

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            console.error('JSchedule Ajax Error:', error);

        } finally {

            const currentContent = document.querySelector(
                '.com-jschedule__content'
            );

            if (currentContent) {
                currentContent.classList.remove('is-loading');
            }
        }
    };

    // Automatisch bei Datumsänderung laden
    dateInput.addEventListener('change', () => {
        loadDate();
    });

    // Fallback falls Button verwendet wird
    form.addEventListener('submit', (event) => {

        event.preventDefault();

        loadDate();
    });

    // Browser-Zurück/Vorwärts unterstützen
    window.addEventListener('popstate', () => {

        const url = new URL(window.location.href);

        const date = url.searchParams.get('date');

        if (!date) {
            return;
        }

        dateInput.value = date;

        loadDate();
    });
});

document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-sort]');

    if (!button) {
        return;
    }

    const sortKey = button.dataset.sort;

    const container = document.querySelector('.jschedule-lessons');

    if (!container) {
        return;
    }

    const items = [...container.querySelectorAll('.jschedule-lesson')];

    items.sort((a, b) => {
        const aValue = a.dataset[`sort${capitalize(sortKey)}`];
        const bValue = b.dataset[`sort${capitalize(sortKey)}`];

        return aValue.localeCompare(bValue, undefined, {
            numeric: true,
            sensitivity: 'base',
        });
    });

    container.replaceChildren(...items);
});

function capitalize(value) {
    return value.charAt(0).toUpperCase() + value.slice(1);
}