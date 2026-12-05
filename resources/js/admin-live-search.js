
export function initAdminLiveSearch(swup) {

    if (window.uinAdminLiveSearchReady) return;

    window.uinAdminLiveSearchReady = true;

    let searchTimer = null;

    const allowedPaths = new Set([
        '/admin',
        '/admin/produk',
        '/admin/pesanan',
        '/admin/mahasiswa',
        '/admin/promosi',
        '/admin/laporan'
    ]);

    function getForm(element) {

        const form = element.closest('form');

        if (!form) return null;

        if (!form.closest('#uinAdminMain')) {
            return null;
        }

        if (form.method.toUpperCase() !== 'GET') {
            return null;
        }

        if (form.closest('[data-no-swup]')) {
            return null;
        }

        const url = new URL(
            form.action,
            location.href
        );

        if (
            url.origin !== location.origin ||
            !allowedPaths.has(
                url.pathname.replace(/\/+$/, '')
            )
        ) {
            return null;
        }

        return form;
    }

    function isBusy() {

        return (
            document.body.dataset.bankAccountBusy === 'true' ||
            document.body.dataset.withdrawalBusy === 'true' ||
            document.querySelector('#uinAdminMain')?.inert
        );
    }

    function cancelSearch() {

        clearTimeout(searchTimer);
        searchTimer = null;
    }

    // ==========================================
    // PENCARIAN OTOMATIS
    // ==========================================

    document.addEventListener('input', function (event) {

        const input = event.target;

        if (!(input instanceof HTMLInputElement)) {
            return;
        }

        if (!input.matches(
            'input[type="search"][name="q"]'
        )) {
            return;
        }

        if (event.isComposing) return;

        const form = getForm(input);

        if (!form) return;

        cancelSearch();

        searchTimer = setTimeout(function () {

            if (!input.isConnected || isBusy()) {
                return;
            }

            form.requestSubmit();

        }, 450);
    });

    // ==========================================
    // FILTER DAN TANGGAL OTOMATIS
    // ==========================================

    document.addEventListener('change', function (event) {

        const field = event.target;

        if (!(field instanceof Element)) {
            return;
        }

        if (!field.matches(
            'select, input[type="date"], input[type="time"]'
        )) {
            return;
        }

        const form = getForm(field);

        if (!form || isBusy()) return;

        if (!field.name || field.disabled) return;

        cancelSearch();

        searchTimer = setTimeout(function () {

            if (!form.isConnected || isBusy()) return;

            const start = form.querySelector(
                '[name="start_date"]'
            );

            const end = form.querySelector(
                '[name="end_date"]'
            );

            if (
                start?.value &&
                end?.value &&
                start.value > end.value
            ) {
                return;
            }

            form.requestSubmit();

        }, 450);
    });

    // Membatalkan timer saat tombol Cari diklik.

    document.addEventListener(
        'submit',
        cancelSearch,
        true
    );

    // ==========================================
    // MENJAGA FOKUS INPUT DAN POSISI SCROLL
    // ==========================================

    swup.hooks.on('visit:start', function (visit) {

        cancelSearch();

        if (!visit.meta?.preserveScroll) return;

        const input = document.activeElement;

        if (
            input instanceof HTMLInputElement &&
            input.matches(
                '#uinAdminMain input[type="search"][name="q"]'
            )
        ) {

            visit.meta.searchFocus = {
                start: input.selectionStart,
                end: input.selectionEnd
            };
        }
    });

    swup.hooks.on('visit:end', function (visit) {

        const focus = visit.meta?.searchFocus;

        if (!focus) return;

        const input = document.querySelector(
            '#uinAdminMain input[type="search"][name="q"]'
        );

        if (!input) return;

        input.focus({
            preventScroll: true
        });

        try {

            input.setSelectionRange(
                focus.start,
                focus.end
            );

        } catch (_) {}
    });

    swup.hooks.on('visit:abort', cancelSearch);
}
