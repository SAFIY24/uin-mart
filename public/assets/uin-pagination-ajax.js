
(function () {
    'use strict';

    if (window.uinPaginationAjaxReady) return;
    window.uinPaginationAjaxReady = true;

    // Halaman yang menggunakan pagination AJAX
    const allowedPaths = new Set([
        '/pesanan-saya',
        '/toko-saya/pesanan',
        '/seller/keuangan'
    ]);

    const paginationSelector =
        '.order-pagination a[href], ' +
        '.finance-pagination a[href]';

    const contentSelector = '.mart-global-content';

    let activeRequest = null;
    let toastTimer;

    function currentPath() {
        return location.pathname.replace(/\/+$/, '');
    }

    function isAllowedPage() {
        return allowedPaths.has(currentPath());
    }

    // Notifikasi jika gagal memuat halaman
    function showError(message) {
        let toast = document.getElementById(
            'uinPaginationToast'
        );

        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'uinPaginationToast';
            toast.setAttribute('role', 'alert');
            document.body.appendChild(toast);
        }

        clearTimeout(toastTimer);

        toast.textContent = message;
        toast.classList.add('show');

        toastTimer = setTimeout(() => {
            toast.classList.remove('show');
        }, 5000);
    }

    // Memuat halaman tanpa reload seluruh website
    async function loadPage(url, pushHistory = true) {
        const target = new URL(url, location.href);

        if (
            target.origin !== location.origin ||
            target.pathname.replace(/\/+$/, '') !== currentPath()
        ) {
            return;
        }

        const currentContent =
            document.querySelector(contentSelector);

        if (!currentContent) {
            showError('Konten halaman tidak ditemukan.');
            return;
        }

        // Batalkan permintaan sebelumnya
        if (activeRequest) {
            activeRequest.abort();
        }

        const controller = new AbortController();
        activeRequest = controller;

        currentContent.setAttribute('aria-busy', 'true');
        currentContent.classList.add('uin-pagination-loading');

        try {
            const response = await fetch(target.href, {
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
                throw new Error(
                    'Gagal memuat halaman. Silakan coba lagi.'
                );
            }

            if (response.redirected) {
                throw new Error(
                    'Sesi mungkin berakhir. Muat ulang halaman.'
                );
            }

            const html = await response.text();

            const newDocument = new DOMParser()
                .parseFromString(html, 'text/html');

            const newContent = newDocument.querySelector(
                contentSelector
            );

            if (!newContent) {
                throw new Error(
                    'Konten baru tidak ditemukan.'
                );
            }

            // Abaikan respons yang sudah dibatalkan
            if (
                controller.signal.aborted ||
                activeRequest !== controller
            ) {
                return;
            }

            // Simpan posisi scroll
            const scrollX = window.scrollX;
            const scrollY = window.scrollY;

            // Ganti konten tanpa mengganti header dan sidebar
            currentContent.replaceWith(newContent);

            document.title = newDocument.title;

            // Perbarui URL tanpa reload
            if (
                pushHistory &&
                location.href !== target.href
            ) {
                history.pushState(
                    { uinPaginationAjax: true },
                    '',
                    target.href
                );
            }

            // Pertahankan posisi scroll
            window.scrollTo({
                left: scrollX,
                top: scrollY,
                behavior: 'instant'
            });

        } catch (error) {
            if (
                error.name === 'AbortError' ||
                activeRequest !== controller
            ) {
                return;
            }

            showError(error.message);

        } finally {
            if (activeRequest === controller) {
                activeRequest = null;

                const content = document.querySelector(
                    contentSelector
                );

                content?.removeAttribute('aria-busy');

                content?.classList.remove(
                    'uin-pagination-loading'
                );
            }
        }
    }

    // Klik nomor halaman
    document.addEventListener('click', function (event) {

        if (!isAllowedPage()) return;

        const link = event.target.closest(
            paginationSelector
        );

        if (!link) return;

        if (!link.closest(contentSelector)) return;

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

        const target = new URL(link.href, location.href);

        if (
            target.origin !== location.origin ||
            target.pathname.replace(/\/+$/, '') !== currentPath()
        ) {
            return;
        }

        if (!target.searchParams.has('page')) return;

        event.preventDefault();
        event.stopImmediatePropagation();

        if (target.href === location.href) {
            activeRequest?.abort();
            activeRequest = null;

            const content = document.querySelector(
                contentSelector
            );

            content?.removeAttribute('aria-busy');
            content?.classList.remove('uin-pagination-loading');
            return;
        }

        loadPage(target.href);

    }, true);

    // Mendukung tombol Back dan Forward browser
    window.addEventListener('popstate', function () {
        if (!isAllowedPage()) return;

        if (!document.querySelector(contentSelector)) {
            return;
        }

        loadPage(location.href, false);
    });

})();
