
export function initFinanceLive(swup) {

    if (window.uinFinanceLiveReady) return;
    window.uinFinanceLiveReady = true;

    let timer = null;
    let activeRequest = null;
    let navigating = false;

    const financePath = '/admin/keuangan';

    function getForm() {
        return document.querySelector(
            '#uinFinanceHistory .af-filter'
        );
    }

    function cancelRequest() {

        clearTimeout(timer);
        timer = null;

        if (activeRequest) {
            activeRequest.abort();
            activeRequest = null;
        }

        document.getElementById('uinFinanceResults')
            ?.removeAttribute('aria-busy');
    }

    function isFinanceUrl(url) {

        const target = new URL(url, location.href);

        return (
            target.origin === location.origin &&
            target.pathname.replace(/\/+$/, '') === financePath
        );
    }

    function showMessage(message) {

        const history = document.getElementById(
            'uinFinanceHistory'
        );

        if (!history) return;

        let notice = history.querySelector(
            '.uin-finance-message'
        );

        if (!notice) {

            notice = document.createElement('p');
            notice.className = 'uin-finance-message';
            notice.setAttribute('role', 'status');

            getForm()?.insertAdjacentElement(
                'afterend',
                notice
            );
        }

        notice.textContent = message;
        notice.hidden = !message;
    }

    // ==========================================
    // MEMUAT HASIL TRANSAKSI
    // ==========================================

    async function loadResults(url, syncForm = false) {

        if (navigating || !isFinanceUrl(url)) return;

        const results = document.getElementById(
            'uinFinanceResults'
        );

        const form = getForm();

        if (!results || !form) return;

        cancelRequest();

        const controller = new AbortController();
        activeRequest = controller;

        const originalUrl = location.href;

        results.setAttribute('aria-busy', 'true');

        showMessage('');

        try {

            const response = await fetch(url, {

                method: 'GET',
                credentials: 'same-origin',
                cache: 'no-store',
                signal: controller.signal,

                headers: {
                    'Accept': 'text/html',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (response.redirected) {

                location.assign(response.url);
                return;
            }

            if (!response.ok) {

                throw new Error(
                    'Gagal memuat transaksi.'
                );
            }

            const html = await response.text();

            const doc = new DOMParser()
                .parseFromString(html, 'text/html');

            const newResults = doc.getElementById(
                'uinFinanceResults'
            );

            if (
                controller.signal.aborted ||
                activeRequest !== controller ||
                !results.isConnected ||
                navigating ||
                location.href !== originalUrl
            ) {
                return;
            }

            if (!newResults) {

                throw new Error(
                    'Data transaksi tidak ditemukan.'
                );
            }

            // Mengganti tabel tanpa mengganti formulir.

            results.replaceChildren(
                ...Array.from(newResults.childNodes)
            );

            // Sinkronisasi filter saat Reset atau pagination.

            if (syncForm) {

                const newForm = doc.querySelector(
                    '#uinFinanceHistory .af-filter'
                );

                if (newForm) {

                    Array.from(form.elements).forEach(
                        function (field) {

                            if (!field.name) return;

                            const source =
                                newForm.elements.namedItem(
                                    field.name
                                );

                            if (
                                source instanceof HTMLInputElement ||
                                source instanceof HTMLSelectElement
                            ) {

                                field.value = source.value;
                            }
                        }
                    );
                }
            }

            // Memperbarui URL tanpa menambah konflik history.

            window.history.replaceState(
                window.history.state,
                '',
                response.url
            );

        } catch (error) {

            if (error.name === 'AbortError') return;

            console.error(error);

            if (results.isConnected && !navigating) {

                showMessage(
                    'Gagal memuat transaksi. Silakan coba lagi.'
                );
            }

        } finally {

            if (activeRequest === controller) {

                activeRequest = null;

                results.removeAttribute('aria-busy');
            }
        }
    }

    // ==========================================
    // MEMBACA FORM FILTER
    // ==========================================

    function applyFilters() {

        const form = getForm();

        if (!form || navigating) return;

        if (!form.checkValidity()) return;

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

            cancelRequest();

            showMessage(
                'Tanggal awal tidak boleh melebihi tanggal akhir.'
            );

            return;
        }

        const url = new URL(
            form.action,
            location.href
        );

        const params = new URLSearchParams(
            new FormData(form)
        );

        params.delete('page');

        url.search = params.toString();

        loadResults(url.href);
    }

    function scheduleFilter(delay = 450) {

        cancelRequest();

        timer = setTimeout(function () {

            timer = null;

            applyFilters();

        }, delay);
    }

    // ==========================================
    // LIVE SEARCH
    // ==========================================

    document.addEventListener('input', function (event) {

        if (!event.target.matches?.(
            '#uinFinanceHistory input[type="search"]'
        )) {
            return;
        }

        if (event.isComposing || navigating) return;

        scheduleFilter(450);

    });

    document.addEventListener(
        'compositionend',
        function (event) {

            if (event.target.matches?.(
                '#uinFinanceHistory input[type="search"]'
            )) {

                scheduleFilter(450);
            }
        }
    );

    // ==========================================
    // METODE, STATUS DAN TANGGAL
    // ==========================================

    document.addEventListener('change', function (event) {

        if (!event.target.matches?.(
            '#uinFinanceHistory select, ' +
            '#uinFinanceHistory input[type="date"]'
        )) {
            return;
        }

        scheduleFilter(300);

    });

    // ==========================================
    // TOMBOL TERAPKAN
    // ==========================================

    document.addEventListener('submit', function (event) {

        if (event.target !== getForm()) return;

        event.preventDefault();
        event.stopImmediatePropagation();

        cancelRequest();

        applyFilters();

    }, true);

    // ==========================================
    // RESET DAN PAGINATION
    // ==========================================

    document.addEventListener('click', function (event) {

        const link = event.target.closest?.(
            '#uinFinanceHistory .af-filter a[href], ' +
            '#uinFinanceResults .ua-pagination a[href], ' +
            '#uinFinanceResults .order-pagination a[href]'
        );

        if (!link) return;

        if (
            event.button !== 0 ||
            event.ctrlKey ||
            event.metaKey ||
            event.shiftKey ||
            event.altKey ||
            link.hasAttribute('download') ||
            (link.target && link.target !== '_self')
        ) {
            return;
        }

        if (!isFinanceUrl(link.href)) return;

        event.preventDefault();
        event.stopImmediatePropagation();

        cancelRequest();

        loadResults(link.href, true);

    }, true);

    // ==========================================
    // SIKLUS NAVIGASI SWUP
    // ==========================================

    swup.hooks.on('visit:start', function () {

        navigating = true;

        cancelRequest();

    });

    swup.hooks.on('visit:end', function () {

        navigating = false;

    });

    swup.hooks.on('visit:abort', function () {

        navigating = false;

        cancelRequest();

    });

    window.addEventListener(
        'pagehide',
        cancelRequest
    );
}
