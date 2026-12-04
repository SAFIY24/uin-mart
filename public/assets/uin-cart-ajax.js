
(function () {
    'use strict';

    let cartBusy = false;
    let toastTimer;

    // Menampilkan notifikasi keranjang.
    function showToast(message, success = true) {
        let toast = document.getElementById('uinCartToast');

        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'uinCartToast';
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
                        aria-label="Tutup">&times;</button>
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
            success ? 'Berhasil ditambahkan!' : 'Tidak berhasil';

        toast.querySelector('p').textContent = message;

        clearTimeout(toastTimer);

        toast.classList.add('is-visible');

        toastTimer = setTimeout(function () {
            toast.classList.remove('is-visible');
        }, 3000);
    }

    // Memperbarui jumlah barang.
    function updateCartCount(count) {
        document.querySelectorAll('.mart-cart-count')
            .forEach(function (badge) {
                badge.textContent = count;

                badge.classList.remove('cart-count-pop');
                void badge.offsetWidth;
                badge.classList.add('cart-count-pop');
            });
    }

    // Menambahkan produk tanpa memuat ulang halaman.
    document.addEventListener('submit', async function (event) {
        const form = event.target;

        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        const button = event.submitter;

        const action =
            button?.getAttribute('formaction') ||
            form.getAttribute('action');

        const cartUrl = document.body.dataset.cartAddUrl;

        if (!action || !cartUrl) {
            return;
        }

        const targetUrl = new URL(action, window.location.href);

        if (targetUrl.href !==
            new URL(cartUrl, window.location.href).href) {
            return;
        }

        // Permintaan harus menggunakan metode POST.
        if (form.method.toLowerCase() !== 'post') {
            return;
        }

        event.preventDefault();

        if (cartBusy) {
            return;
        }

        cartBusy = true;

        const formData = new FormData(form);

        const originalContent = button ? button.innerHTML : '';

        if (button) {
            button.disabled = true;
            button.classList.add('is-cart-loading');
        }

        try {
            const response = await fetch(targetUrl.href, {
                method: 'POST',

                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },

                body: formData,
                credentials: 'same-origin'
            });

            if (response.status === 401) {
                showToast('Silakan login terlebih dahulu.', false);
                return;
            }

            if (response.status === 419) {
                showToast(
                    'Sesi berakhir. Silakan muat ulang halaman.',
                    false
                );
                return;
            }

            const contentType =
                response.headers.get('content-type') || '';

            if (!contentType.includes('application/json')) {
                throw new Error(
                    'Periksa keranjang sebelum mencoba lagi.'
                );
            }

            const data = await response.json();

            if (!response.ok || data.success !== true) {
                const errors = Object.values(data.errors || {}).flat();

                throw new Error(
                    errors[0] ||
                    data.message ||
                    'Produk gagal ditambahkan.'
                );
            }

            updateCartCount(data.cart_count);

            showToast(
                data.message ||
                'Produk berhasil ditambahkan ke keranjang.'
            );

        } catch (error) {
            showToast(
                error.message || 'Terjadi kesalahan.',
                false
            );

        } finally {
            cartBusy = false;

            if (button) {
                button.disabled = false;
                button.classList.remove('is-cart-loading');
                button.innerHTML = originalContent;
            }
        }

    }, true);

})();
