 (function () {
        const checkbox = document.getElementById('update_today');
        const warning = document.getElementById('update_today_warning');

        if (!checkbox || !warning) {
            return;
        }

        const toggleWarning = function () {
            warning.classList.toggle('d-none', !checkbox.checked);
        };

        checkbox.addEventListener('change', toggleWarning);
        toggleWarning();
    })();