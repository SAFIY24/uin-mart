(function () {
    'use strict';

    if (window.uinCartAjaxReady) return;
    window.uinCartAjaxReady = true;

    let cartBusy = false;
    let toastTimer;

    // ==========================================
    // NOTIFIKASI KERANJANG
    // ==========================================

    function showToast(message, success = true, title = null) {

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
                        aria-label="Tutup">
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
            success
                ? (title || 'Berhasil!')
                : 'Tidak berhasil';

        toast.querySelector('p').textContent = message;

        clearTimeout(toastTimer);

        toast.classList.add('is-visible');

        toastTimer = setTimeout(function () {
            toast.classList.remove('is-visible');
        }, 3000);
    }


    // ==========================================
    // JUMLAH BARANG PADA HEADER
    // ==========================================

    function updateCartCount(count) {

        document.querySelectorAll('.mart-cart-count')
            .forEach(function (badge) {

                badge.textContent = count;

                badge.classList.remove('cart-count-pop');

                void badge.offsetWidth;

                badge.classList.add('cart-count-pop');
            });
    }


    // ==========================================
    // MEMPERBARUI TAMPILAN KERANJANG
    // ==========================================

    async function refreshCartPage(cartUrl) {

        const currentPage =
            document.querySelector('.um-cart-page');

        if (!currentPage) return;

        const url = new URL(
            cartUrl,
            window.location.href
        );

        if (url.origin !== window.location.origin) {
            throw new Error('Alamat keranjang tidak valid.');
        }

        const scrollX = window.scrollX;
        const scrollY = window.scrollY;

        const response = await fetch(url.href, {
            method: 'GET',

            headers: {
                'Accept': 'text/html',
                'X-Requested-With': 'XMLHttpRequest'
            },

            credentials: 'same-origin',
            cache: 'no-store'
        });

        if (!response.ok) {
            throw new Error(
                'Tampilan keranjang gagal diperbarui.'
            );
        }

        const html = await response.text();

        const parser = new DOMParser();

        const newDocument = parser.parseFromString(
            html,
            'text/html'
        );

        const newPage =
            newDocument.querySelector('.um-cart-page');

        if (!newPage) {
            throw new Error(
                'Tampilan keranjang tidak ditemukan.'
            );
        }

        // Hanya mengganti isi keranjang.
        currentPage.replaceWith(newPage);

        // Mempertahankan posisi scroll.
        window.scrollTo({
            left: scrollX,
            top: scrollY,
            behavior: 'instant'
        });
    }


    // ==========================================
    // AJAX TAMBAH, UPDATE, DAN HAPUS PRODUK
    // ==========================================

    document.addEventListener('submit', async function (event) {

        if (event.defaultPrevented) return;

        const form = event.target;

        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        const button = event.submitter;

        const action =
            button?.getAttribute('formaction') ||
            form.getAttribute('action');

        const cartUrl =
            document.body.dataset.cartAddUrl;

        if (!action || !cartUrl) {
            return;
        }

        if (form.method.toLowerCase() !== 'post') {
            return;
        }

        const targetUrl = new URL(
            action,
            window.location.href
        );

        const baseCartUrl = new URL(
            cartUrl,
            window.location.href
        );

        if (targetUrl.origin !== window.location.origin) {
            return;
        }

        const methodOverride =
            form.querySelector('input[name="_method"]');

        const method = (
            methodOverride?.value || 'POST'
        ).toUpperCase();


        // Tambah produk.
        const isAdd =
            method === 'POST' &&
            targetUrl.href === baseCartUrl.href;


        // Perbarui jumlah produk.
        const isUpdate =
            method === 'PATCH' &&
            form.id === 'um-cart-update' &&
            targetUrl.href === baseCartUrl.href;


        // Hapus produk.
        const isRemove =
            method === 'DELETE' &&
            /^remove\d+$/.test(form.id) &&
            !!form.closest('.um-cart-page') &&
            targetUrl.pathname.startsWith(
                baseCartUrl.pathname.replace(/\/$/, '') + '/'
            );


        // Form lain tetap berjalan secara normal.
        if (!isAdd && !isUpdate && !isRemove) {
            return;
        }

        event.preventDefault();

        if (cartBusy) {
            return;
        }

        cartBusy = true;
        document.body.dataset.cartBusy = 'true';

        const formData = new FormData(form);

        const originalContent =
            button ? button.innerHTML : '';

        const cartPage =
            document.querySelector('.um-cart-page');

        const lockedControls = [];

        let mutationSucceeded = false;
        let needsReload = false;

        function lockControl(control) {

            if (!control.disabled) {

                control.disabled = true;

                lockedControls.push(control);
            }
        }


        if (button) {

            lockControl(button);

            button.classList.add('is-cart-loading');

            if (isUpdate) {
                button.textContent = 'Memperbarui...';
            }

            if (isRemove) {
                button.textContent = 'Menghapus...';
            }
        }


        // Mencegah perubahan jumlah saat proses berjalan.
        if (cartPage && (isUpdate || isRemove)) {

            cartPage.querySelectorAll(
                '.uin-cart-step, ' +
                '.um-cart-quantity, ' +
                '.um-cart-update, ' +
                '.um-cart-remove'
            ).forEach(lockControl);

            cartPage.setAttribute('aria-busy', 'true');

            const checkout =
                cartPage.querySelector('.um-cart-checkout');

            if (checkout) {
                checkout.setAttribute('aria-disabled', 'true');
                checkout.style.pointerEvents = 'none';
            }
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


            // Sesi pengguna.
            if (response.status === 401) {

                showToast(
                    'Silakan login terlebih dahulu.',
                    false
                );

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
                    'Respons server tidak valid. Periksa keranjang.'
                );
            }

            const data = await response.json();


            if (!response.ok || data.success !== true) {

                const errors =
                    Object.values(data.errors || {}).flat();

                throw new Error(
                    errors[0] ||
                    data.message ||
                    'Operasi keranjang gagal.'
                );
            }

            mutationSucceeded = true;


            // Memperbarui isi keranjang dari server.
            if (isUpdate || isRemove) {

                await refreshCartPage(
                    data.cart_url || cartUrl
                );
            }


            // Memperbarui ikon keranjang.
            updateCartCount(data.cart_count);


            // Menampilkan notifikasi.
            const title = isAdd
                ? 'Berhasil ditambahkan!'
                : isUpdate
                    ? 'Keranjang diperbarui!'
                    : 'Produk dihapus!';

            showToast(
                data.message || 'Operasi berhasil.',
                true,
                title
            );


        } catch (error) {

            if (mutationSucceeded && (isUpdate || isRemove)) {

                needsReload = true;

                showToast(
                    'Perubahan tersimpan. Muat ulang halaman untuk melihat keranjang terbaru.',
                    false
                );

            } else {

                showToast(
                    error.message || 'Terjadi kesalahan.',
                    false
                );
            }

        } finally {

            cartBusy = false;
            delete document.body.dataset.cartBusy;

            lockedControls.forEach(function (control) {
                control.disabled = false;
            });

            if (button) {

                button.classList.remove('is-cart-loading');

                button.innerHTML = originalContent;
            }

            if (cartPage) {

                cartPage.removeAttribute('aria-busy');

                const checkout =
                    cartPage.querySelector('.um-cart-checkout');

                if (checkout && !needsReload) {

                    checkout.removeAttribute('aria-disabled');

                    checkout.style.pointerEvents = '';
                }
            }
        }

    }, true);


    // Mencegah checkout ketika keranjang sedang diproses.
    document.addEventListener('click', function (event) {

        const checkout =
            event.target.closest('.um-cart-checkout');

        if (
            checkout &&
            (
                cartBusy ||
                checkout.getAttribute('aria-disabled') === 'true'
            )
        ) {
            event.preventDefault();
        }

    }, true);

        // Kontrol jumlah produk pada keranjang
    document.addEventListener('click', function (event) {

        const button = event.target.closest(
            '.uin-cart-step'
        );

        if (!button || cartBusy) return;

        const control = button.closest(
            '.uin-cart-quantity-control'
        );

        const input = control?.querySelector(
            '.um-cart-quantity'
        );

        if (!input || input.disabled) return;

        const min = Number(input.min || 0);
        const max = Number(input.max);
        const step = Number(button.dataset.step);

        let quantity = Number(input.value);

        if (!Number.isFinite(quantity)) {
            quantity = min;
        }

        quantity = Math.floor(quantity) + step;

        input.value = Math.max(
            min,
            Math.min(max, quantity)
        );

 
        input.dispatchEvent(
            new Event('change', { bubbles: true })
        );

    });

    // Otomatis memperbarui keranjang
    document.addEventListener('change', function (event) {

        const input = event.target;

        if (!input.matches('.um-cart-quantity')) {
            return;
        }

        if (cartBusy || input.disabled) {
            return;
        }

        const form = input.closest('#um-cart-update');

        if (!form) return;

        const min = Number(input.min || 0);
        const max = Math.min(Number(input.max), 999);
        const quantity = Number(input.value);

        if (
            input.value.trim() === '' ||
            !Number.isInteger(quantity) ||
            quantity < min ||
            quantity > max
        ) {
            input.value = input.defaultValue;

            showToast(
                'Jumlah produk tidak valid atau melebihi stok.',
                false
            );

            return;
        }

        if (input.value === input.defaultValue) {
            return;
        }

        form.requestSubmit();

    });

})();
