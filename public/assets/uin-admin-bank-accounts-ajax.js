
(function () {
    'use strict';

    if (window.uinBankAccountsAjaxReady) return;

    window.uinBankAccountsAjaxReady = true;

    const PAGE = '.admin-bank-page';

    let busy = false;
    let stale = false;
    let toastTimer;

    function getPage() {
        return document.querySelector(PAGE);
    }

    function sameOrigin(url) {
        return new URL(url, location.href).origin
            === location.origin;
    }

    // =====================================
    // NOTIFIKASI TOAST
    // =====================================

    function showToast(message, type = 'success') {
        let toast = document.getElementById('abAjaxToast');

        if (!toast) {
            toast = document.createElement('div');

            toast.id = 'abAjaxToast';
            toast.setAttribute('role', 'status');
            toast.setAttribute('aria-live', 'polite');

            document.body.appendChild(toast);
        }

        clearTimeout(toastTimer);

        toast.className = 'ab-ajax-toast ' + type;
        toast.textContent = message;

        requestAnimationFrame(() => {
            toast.classList.add('show');
        });

        toastTimer = setTimeout(() => {
            toast.classList.remove('show');
        }, 5000);
    }

    // =====================================
    // LOADING DAN PENCEGAHAN KLIK GANDA
    // =====================================

  function setBusy(value) {
    busy = value;

    document.body.dataset.bankAccountBusy =
        String(value);

        const page = getPage();

        if (!page) return;

        page.classList.toggle('ab-loading', value);
        page.setAttribute('aria-busy', String(value));
    }

    // =====================================
    // MEMUAT KONTEN TANPA RELOAD
    // =====================================

    async function refreshPage(url, pushHistory = false) {
        if (!sameOrigin(url)) {
            throw new Error('URL tidak valid.');
        }

        const oldPage = getPage();

        if (!oldPage) {
            throw new Error('Konten tidak ditemukan.');
        }

        const scrollX = window.scrollX;
        const scrollY = window.scrollY;

        const response = await fetch(url, {
            method: 'GET',
            credentials: 'same-origin',
            cache: 'no-store',
            headers: {
                'Accept': 'text/html',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        if (!response.ok) {
            throw new Error('Gagal memuat rekening seller.');
        }

        const html = await response.text();

        const doc = new DOMParser().parseFromString(
            html,
            'text/html'
        );

        const newPage = doc.querySelector(PAGE);

        if (!newPage || response.redirected) {
            throw new Error(
                'Sesi mungkin berakhir. Muat ulang halaman.'
            );
        }

        oldPage.replaceWith(newPage);

        document.title = doc.title;

        if (
            pushHistory &&
            location.href !== response.url
        ) {
            history.pushState(
                { bankAccountsAjax: true },
                '',
                response.url
            );
        }

        window.scrollTo({
            left: scrollX,
            top: scrollY,
            behavior: 'instant'
        });
    }

    // =====================================
    // FILTER DAN PAGINATION
    // =====================================

   

    // =====================================
    // BLOKIR KLIK GANDA
    // =====================================

    document.addEventListener('click', function (event) {

        const button = event.target.closest(
            '.admin-bank-page button[type="submit"]'
        );

        if (button && (busy || stale)) {
            event.preventDefault();
            event.stopImmediatePropagation();
        }

    }, true);

    // =====================================
    // VERIFIKASI DAN PENOLAKAN REKENING
    // =====================================

    document.addEventListener('submit', async function (event) {

        const form = event.target;

        if (!(form instanceof HTMLFormElement)) return;

        if (!form.closest(PAGE)) return;

        if (form.method.toUpperCase() !== 'POST') return;

        if (!sameOrigin(form.action)) return;

        if (event.defaultPrevented) return;

        event.preventDefault();
        event.stopImmediatePropagation();

        if (busy || stale) return;

        const formData = new FormData(form);

        const buttons = Array.from(
            form.querySelectorAll('button[type="submit"]')
        );

        const buttonStates = buttons.map(button => ({
            button,
            disabled: button.disabled,
            html: button.innerHTML
        }));

        const submitter = event.submitter || buttons[0];

        setBusy(true);

        buttons.forEach(button => {
            button.disabled = true;
        });

        if (submitter) {
            submitter.textContent = 'Memproses...';
        }

        let committed = false;
        let uncertain = true;
        const requestPageUrl = location.href;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            let data = null;

            try {
                data = await response.json();
            } catch (_) {}

            if (
                [401, 403, 404, 419, 422]
                    .includes(response.status)
                && !response.redirected
            ) {
                uncertain = false;
            }

            if (!response.ok || data?.success !== true) {

                let message = 'Rekening gagal diproses.';

                if (data?.errors) {
                    message = Object.values(data.errors)
                        .flat()
                        .join(' ');

                } else if (response.status >= 500) {
                    message = 'Terjadi kesalahan server.';

                } else if (data?.message) {
                    message = data.message;
                }

                if (response.status === 419) {
                    message =
                        'Sesi berakhir. Muat ulang halaman.';
                }

                if (response.status === 403) {
                    message =
                        'Anda tidak memiliki izin untuk aksi ini.';
                }

                throw new Error(message);
            }

            committed = true;
            uncertain = false;

            if (location.href !== requestPageUrl) {
    throw new Error(
        'Halaman telah berubah. Periksa status rekening.'
    );
}

await refreshPage(requestPageUrl);

            showToast(
                data.message ||
                'Rekening berhasil diproses.'
            );

        } catch (error) {

            if (committed || uncertain) {
                stale = true;

                showToast(
                    committed
                        ? 'Rekening berhasil diproses, tetapi tampilan gagal diperbarui. Muat ulang halaman.'
                        : 'Status rekening belum dapat dipastikan. Muat ulang halaman sebelum mencoba lagi.',
                    'error'
                );

            } else {
                showToast(error.message, 'error');
            }

        } finally {

            buttonStates.forEach(state => {
                state.button.disabled =
                    stale || state.disabled;

                state.button.innerHTML = state.html;
            });

            setBusy(false);

            if (stale) {
                getPage()?.querySelectorAll(
                    'button[type="submit"]'
                ).forEach(button => {
                    button.disabled = true;
                });
            }
        }

    }, true);

    // =====================================
    // BACK DAN FORWARD BROWSER
    // =====================================



})();
