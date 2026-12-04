
(function () {
    'use strict';

    let activeRequest = null;

    // Memuat produk tanpa reload seluruh halaman.
    async function loadFinance(url, pushHistory = true) {
        const currentPage = document.getElementById(
            'uinAdminFinancePage'
        );

        if (!currentPage) {
            window.location.href = url;
            return;
        }

        // Batalkan permintaan sebelumnya.
        if (activeRequest) {
            activeRequest.abort();
        }

        const controller = new AbortController();
        activeRequest = controller;

        currentPage.setAttribute('aria-busy', 'true');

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

            if (!response.ok) {
                throw new Error('Gagal memuat transaksi.');
            }

            const html = await response.text();

            const parser = new DOMParser();

            const newDocument = parser.parseFromString(
                html,
                'text/html'
            );

            const newPage = newDocument.getElementById(
                'uinAdminFinancePage'
            );

            if (!newPage || response.redirected) {
                window.location.href = response.url;
                return;
            }

            // Abaikan hasil permintaan yang sudah dibatalkan.
            if (
                controller.signal.aborted ||
                activeRequest !== controller
            ) {
                return;
            }

            // Simpan posisi scroll.
            const scrollX = window.scrollX;
            const scrollY = window.scrollY;

            // Ganti hanya bagian konten produk.
            currentPage.replaceWith(newPage);

            // Perbarui judul browser.
            document.title = newDocument.title;

            // Perbarui URL tanpa reload.
            if (
                pushHistory &&
                window.location.href !== url
            ) {
                history.pushState(
                    { adminFinance: true },
                    '',
                    url
                );
            }

            window.scrollTo({
                top: scrollY,
                left: scrollX,
                behavior: 'instant'
            });

        } catch (error) {

            if (
                error.name === 'AbortError' ||
                activeRequest !== controller
            ) {
                return;
            }

            console.error(error);

            alert(
                'Gagal memuat transaksi. Silakan coba lagi.'
            );

        } finally {

            if (activeRequest === controller) {
                activeRequest = null;

                document
                    .getElementById('uinAdminFinancePage')
                    ?.removeAttribute('aria-busy');
            }
        }
    }

    // Navigasi kategori produk dan pagination.
    document.addEventListener('click', function (event) {

        const link = event.target.closest(
            '#uinAdminFinancePage a[data-finance-ajax="true"], ' +
            '#uinAdminFinancePage .ua-pagination a'
        );

        if (!link) return;

        if (
            event.button !== 0 ||
            event.ctrlKey ||
            event.shiftKey ||
            event.altKey ||
            event.metaKey ||
            link.origin !== window.location.origin
        ) {
            return;
        }

        event.preventDefault();
        event.stopImmediatePropagation();

        if (link.href === window.location.href) {
            return;
        }

        loadFinance(link.href);

    }, true);

    // Pencarian produk tanpa reload.
    document.addEventListener('submit', function (event) {

        const form = event.target.closest(
            '#uinAdminFinancePage .ua-search-form'
        );

        if (!form) return;

        event.preventDefault();
        event.stopImmediatePropagation();

        const url = new URL(
            form.action,
            window.location.origin
        );

        const params = new URLSearchParams(
            new FormData(form)
        );

        url.search = params.toString();

        loadFinance(url.href);

    }, true);

    // Mendukung tombol Back dan Forward browser.
    window.addEventListener('popstate', function () {

        if (
            document.getElementById('uinAdminFinancePage')
        ) {
            loadFinance(window.location.href, false);
        }

    });

})();

