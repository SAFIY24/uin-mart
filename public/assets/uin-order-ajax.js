
(function () {
    'use strict';

    let orderBusy = false;
    let toastTimer = null;

    // Menampilkan notifikasi tanpa menggeser halaman.
    function showOrderToast(message, success = true) {
        let toast = document.getElementById('uinOrderToast');

        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'uinOrderToast';
            toast.className = 'uin-cart-toast';
            toast.setAttribute('role', 'status');

            toast.innerHTML = `
                <div class="uin-cart-toast-icon"></div>

                <div class="uin-cart-toast-content">
                    <strong></strong>
                    <p></p>
                </div>

                <button type="button"
                        class="uin-cart-toast-close"
                        aria-label="Tutup notifikasi">
                    &times;
                </button>
            `;

            document.body.appendChild(toast);

            toast.querySelector('button')
                .addEventListener('click', function () {
                    toast.classList.remove('is-visible');
                });
        }

        toast.classList.toggle('is-error', !success);

        toast.querySelector('.uin-cart-toast-icon')
            .textContent = success ? '\u2713' : '!';

        toast.querySelector('strong').textContent =
            success ? 'Berhasil diperbarui!' : 'Tidak berhasil';

        toast.querySelector('p').textContent = message;

        clearTimeout(toastTimer);

        toast.classList.add('is-visible');

        toastTimer = setTimeout(function () {
            toast.classList.remove('is-visible');
        }, 3000);
    }

    // Memperbarui tampilan dari data terbaru server.
    async function refreshOrderPage(url) {
        const target = new URL(url, window.location.href);

        if (target.origin !== window.location.origin) {
            throw new Error('Alamat pesanan tidak valid.');
        }

        const response = await fetch(target.href, {
            method: 'GET',
            headers: {
                'Accept': 'text/html',
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin',
            cache: 'no-store'
        });

        if (!response.ok || response.redirected) {
            throw new Error('Tampilan pesanan gagal diperbarui.');
        }

        const html = await response.text();

        const parser = new DOMParser();

        const newDocument = parser.parseFromString(
            html,
            'text/html'
        );

        const currentPage = document.getElementById(
            'uinSellerOrderPage'
        );

        const newPage = newDocument.getElementById(
            'uinSellerOrderPage'
        );

        if (!currentPage || !newPage) {
            throw new Error('Data pesanan tidak ditemukan.');
        }

        // Menyimpan posisi scroll pengguna.
        const scrollX = window.scrollX;
        const scrollY = window.scrollY;

        const oldCard = currentPage.querySelector(
            '.sod-delivery-card'
        );

        const oldCardTop = oldCard
            ? oldCard.getBoundingClientRect().top
            : null;

        // Menjaga input jadwal yang belum disimpan.
        ['scheduled_at', 'schedule_note'].forEach(function (id) {
            const oldInput = currentPage.querySelector('#' + id);
            const newInput = newPage.querySelector('#' + id);

            if (oldInput && newInput &&
                oldInput.value !== oldInput.defaultValue) {
                newInput.value = oldInput.value;
            }
        });

        // Mengganti konten pesanan tanpa reload halaman.
        currentPage.replaceWith(newPage);

        const newCard = newPage.querySelector(
            '.sod-delivery-card'
        );

        let nextScrollY = scrollY;

        if (newCard && oldCardTop !== null) {
            nextScrollY = window.scrollY +
                newCard.getBoundingClientRect().top -
                oldCardTop;
        }

        window.scrollTo({
            left: scrollX,
            top: nextScrollY,
            behavior: 'instant'
        });
    }

    // Menangani formulir proses pengiriman.
    document.addEventListener('submit', async function (event) {

        const form = event.target;

        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        if (!form.matches('form[data-order-ajax="true"]')) {
            return;
        }

        if (event.defaultPrevented) {
            return;
        }

        event.preventDefault();

        if (orderBusy) {
            return;
        }

        const button = event.submitter ||
            form.querySelector('button[type="submit"]');

        const formData = new FormData(form);

        orderBusy = true;

        let saved = false;
        let needsRefresh = false;

        if (button) {
            button.disabled = true;
            button.classList.add('is-cart-loading');
        }

        try {
            const response = await fetch(form.action, {
                method: 'POST',

                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },

                body: formData,
                credentials: 'same-origin'
            });

            if (response.status === 401) {
                throw new Error(
                    'Silakan login kembali.'
                );
            }

            if (response.status === 403) {
                throw new Error(
                    'Anda tidak memiliki akses ke pesanan ini.'
                );
            }

            if (response.status === 419) {
                throw new Error(
                    'Sesi berakhir. Silakan muat ulang halaman.'
                );
            }

            const contentType =
                response.headers.get('content-type') || '';

            if (!contentType.includes('application/json')) {
                needsRefresh = true;

                throw new Error(
                    'Respons server tidak valid. Periksa status pesanan.'
                );
            }

            const data = await response.json();

            if (!response.ok || data.success !== true) {
                const errors = Object.values(
                    data.errors || {}
                ).flat();

                throw new Error(
                    errors[0] ||
                    data.message ||
                    'Status pesanan gagal diperbarui.'
                );
            }

            saved = true;

            // Mengambil kembali tampilan terbaru dari server.
            await refreshOrderPage(
                data.detail_url || window.location.href
            );

            showOrderToast(
                data.message ||
                'Status pesanan berhasil diperbarui.'
            );

        } catch (error) {

            if (saved || needsRefresh) {
                showOrderToast(
                    'Periksa status terbaru dengan memuat ulang halaman.',
                    false
                );
            } else {
                showOrderToast(
                    error.message || 'Terjadi kesalahan. Periksa status pesanan.',
                    false
                );
            }

        } finally {

            orderBusy = false;

            if (button && button.isConnected) {
                button.disabled = saved || needsRefresh;

                button.classList.remove('is-cart-loading');
            }
        }

 }, false);

})();
