
(function () {
    'use strict';

    if (window.uinWithdrawalsAjaxReady) return;
    window.uinWithdrawalsAjaxReady = true;

    let busy = false;
    let stale = false;
    let toastTimer;

    function getPage() {
        return document.querySelector('.aw-page');
    }

    function showToast(message, type = 'success') {
        let toast = document.getElementById('awAjaxToast');

        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'awAjaxToast';
            toast.setAttribute('role', 'status');
            document.body.appendChild(toast);
        }

        clearTimeout(toastTimer);

        toast.className = 'aw-ajax-toast ' + type;
        toast.textContent = message;

        requestAnimationFrame(() => {
            toast.classList.add('show');
        });

        toastTimer = setTimeout(() => {
            toast.classList.remove('show');
        }, 5000);
    }

 function setBusy(value) {
    busy = value;

    document.body.dataset.withdrawalBusy =
        String(value);

        const page = getPage();

        if (page) {
            page.classList.toggle('aw-loading', value);
            page.setAttribute('aria-busy', String(value));
        }
    }

    function sameOrigin(url) {
        return new URL(url, location.href).origin
            === location.origin;
    }

    async function refreshPage(url, pushHistory = false) {
        if (!sameOrigin(url)) {
            throw new Error('URL tidak valid.');
        }

        const oldPage = getPage();

        if (!oldPage) {
            throw new Error('Konten tidak ditemukan.');
        }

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
            throw new Error('Gagal memuat pengajuan.');
        }

        const html = await response.text();

        const doc = new DOMParser().parseFromString(
            html,
            'text/html'
        );

        const newPage = doc.querySelector('.aw-page');

        if (!newPage) {
            throw new Error(
                'Sesi mungkin berakhir. Muat ulang halaman.'
            );
        }

        oldPage.replaceWith(newPage);

        if (pushHistory) {
            history.pushState(
                { withdrawalAjax: true },
                '',
                response.url
            );
        }

        window.scrollTo({
            top: scrollY,
            behavior: 'instant'
        });
    }

    // FILTER DAN PAGINATION

    

    // MENCEGAH KLIK BERULANG

    document.addEventListener('click', function (e) {
        const button = e.target.closest(
            '.aw-page button[type="submit"]'
        );

        if (button && (busy || stale)) {
            e.preventDefault();
            e.stopImmediatePropagation();
        }
    }, true);

    // SETUJUI, TOLAK DAN PENCAIRAN

    document.addEventListener('submit', async function (e) {
        const form = e.target;

        if (!(form instanceof HTMLFormElement)) return;
        if (!form.closest('.aw-page')) return;
        if (form.method.toUpperCase() !== 'POST') return;
        if (!sameOrigin(form.action)) return;
        if (e.defaultPrevented) return;

        e.preventDefault();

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

        const submitter = e.submitter || buttons[0];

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
                let message = 'Pengajuan gagal diproses.';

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
                    message = 'Sesi berakhir. Muat ulang halaman.';
                }

                throw new Error(message);
            }

            committed = true;
            uncertain = false;

            if (location.href !== requestPageUrl) {
    throw new Error(
        'Halaman telah berubah. Periksa status pengajuan.'
    );
}

await refreshPage(requestPageUrl);

            showToast(
                data.message || 'Pengajuan berhasil diproses.'
            );

        } catch (error) {
            if (committed || uncertain) {
                stale = true;

                showToast(
                    committed
                        ? 'Pengajuan berhasil diproses, tetapi tampilan gagal diperbarui. Muat ulang halaman.'
                        : 'Status pengajuan belum dapat dipastikan. Muat ulang halaman sebelum mencoba lagi.',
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
    });

    // BACK DAN FORWARD BROWSER

    

})();
