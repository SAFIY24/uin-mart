
export function initAdminDiscountAjax() {

    if (window.uinDiscountAjaxReady) return;

    window.uinDiscountAjaxReady = true;

    let busy = false;
    let toastTimer = null;

    const rupiah = new Intl.NumberFormat('id-ID', {
        maximumFractionDigits: 0
    });

    // ==========================================
    // NOTIFIKASI
    // ==========================================

    function showToast(message, type = 'success') {

        let toast = document.getElementById(
            'uinDiscountToast'
        );

        if (!toast) {

            toast = document.createElement('div');

            toast.id = 'uinDiscountToast';

            toast.setAttribute('role', 'status');

            toast.setAttribute('aria-live', 'polite');

            document.body.appendChild(toast);
        }

        clearTimeout(toastTimer);

        toast.className =
            'uin-discount-toast ' + type;

        toast.textContent = message;

        toast.classList.add('show');

        toastTimer = setTimeout(function () {

            toast.classList.remove('show');

        }, 5000);
    }

    function createText(tag, className, value) {

        const element = document.createElement(tag);

        element.className = className;

        element.textContent = value;

        return element;
    }

    // ==========================================
    // MEMPERBARUI HARGA PRODUK
    // ==========================================

    function renderPrice(row, data, preview = false) {

        const cell = row.querySelector(
            '[data-discount-price]'
        );

        if (!cell) return;

        cell.replaceChildren();

        if (data.is_currently_active) {

            cell.append(
                createText(
                    'small',
                    'ua-promo-old',
                    data.normal_price_text
                ),

                createText(
                    'strong',
                    'ua-promo-new',
                    data.final_price_text
                ),

                createText(
                    'span',
                    'ua-promo-badge',
                    '-' + data.percentage + '%'
                )
            );

        } else {

            cell.append(
                createText(
                    'strong',
                    '',
                    data.normal_price_text
                )
            );
        }

        if (preview) {

            cell.append(
                createText(
                    'small',
                    'uin-discount-preview',
                    'Pratinjau harga'
                )
            );
        }
    }

    // ==========================================
    // PREVIEW SEBELUM DISIMPAN
    // ==========================================

    function previewDiscount(row) {

        const percentageInput = row.querySelector(
            '[name="percentage"]'
        );

        const activeInput = row.querySelector(
            '[name="is_active"]'
        );

        const startInput = row.querySelector(
            '[name="starts_at"]'
        );

        const endInput = row.querySelector(
            '[name="ends_at"]'
        );

        if (!percentageInput || !activeInput) return;

        if (!percentageInput.checkValidity()) return;

        const percentage = Number(
            percentageInput.value
        );

        const normalPrice = Number(
            row.dataset.normalPrice
        );

        if (
            !Number.isFinite(normalPrice) ||
            !Number.isInteger(percentage) ||
            percentage < 0 ||
            percentage > 90
        ) {
            return;
        }

        const start = startInput?.value || '';
        const end = endInput?.value || '';

        if (start && end && end < start) return;

        const now = Date.now();

        const startTime = start
            ? new Date(start).getTime()
            : null;

        const endTime = end
            ? new Date(end).getTime()
            : null;

        const active = (
            activeInput.value === '1' &&
            percentage > 0 &&
            (startTime === null || now >= startTime) &&
            (endTime === null || now <= endTime)
        );

        const finalPrice = active
            ? Math.round(
                normalPrice * (100 - percentage)
            ) / 100
            : normalPrice;

        renderPrice(row, {
            percentage,
            is_currently_active: active,
            normal_price_text:
                'Rp ' + rupiah.format(normalPrice),
            final_price_text:
                'Rp ' + rupiah.format(finalPrice)
        }, true);
    }

    function handlePreview(event) {

        const field = event.target;

        if (!field.matches?.(
            '[name="percentage"], ' +
            '[name="is_active"], ' +
            '[name="starts_at"], ' +
            '[name="ends_at"]'
        )) {
            return;
        }

        const row = field.closest(
            '[data-discount-row]'
        );

        if (!row || busy) return;

        previewDiscount(row);
    }

    document.addEventListener(
        'input',
        handlePreview
    );

    document.addEventListener(
        'change',
        handlePreview
    );

    // ==========================================
    // SIMPAN DISKON TANPA RELOAD
    // ==========================================

    document.addEventListener(
        'submit',
        async function (event) {

            const form = event.target;

            if (!form.matches?.(
                'form[data-discount-form]'
            )) {
                return;
            }

            if (event.defaultPrevented) return;

            event.preventDefault();
            event.stopImmediatePropagation();

            if (busy) return;

            if (
                document.body.dataset.bankAccountBusy === 'true' ||
                document.body.dataset.withdrawalBusy === 'true' ||
                document.getElementById('uinAdminMain')?.inert
            ) {
                return;
            }

            const row = form.closest(
                '[data-discount-row]'
            );

            if (!row) return;

            if (!form.reportValidity()) return;

            const url = new URL(
                form.action,
                location.href
            );

            if (
                url.origin !== location.origin ||
                !/^\/admin\/promosi\/produk\/\d+$/
                    .test(url.pathname)
            ) {
                return;
            }

            // FormData menyertakan input dengan atribut form.

            const formData = new FormData(form);

            const start = formData.get('starts_at');
            const end = formData.get('ends_at');

            if (start && end && end < start) {

                showToast(
                    'Tanggal berakhir tidak boleh sebelum tanggal mulai.',
                    'error'
                );

                return;
            }

            const controls = Array.from(
                form.elements
            ).filter(function (element) {

                return (
                    element instanceof HTMLInputElement ||
                    element instanceof HTMLSelectElement ||
                    element instanceof HTMLButtonElement
                );
            });

            const previousStates = controls.map(
                function (element) {

                    return {
                        element,
                        disabled: element.disabled
                    };
                }
            );

            const button = row.querySelector(
                '.ua-promo-save'
            );

            const originalText =
                button?.textContent || 'Simpan';

            let uncertain = true;

            busy = true;

            document.body.dataset.discountBusy =
                'true';

            row.setAttribute(
                'aria-busy',
                'true'
            );

            controls.forEach(function (element) {
                element.disabled = true;
            });

            if (button) {
                button.textContent = 'Menyimpan...';
            }

            try {

                const response = await fetch(
                    url.href,
                    {
                        method: 'POST',
                        body: formData,
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With':
                                'XMLHttpRequest'
                        }
                    }
                );

                const data = await response.json()
                    .catch(() => null);

                if (
                    [401, 403, 404, 419, 422]
                        .includes(response.status) &&
                    !response.redirected
                ) {
                    uncertain = false;
                }

                if (
                    !response.ok ||
                    data?.success !== true ||
                    String(data.product_id) !==
                        row.dataset.discountRow
                ) {

                    const message = data?.errors
                        ? Object.values(data.errors)
                            .flat()
                            .join(' ')
                        : data?.message ||
                          'Diskon gagal disimpan.';

                    throw new Error(message);
                }

                uncertain = false;

                if (!row.isConnected) return;

                // Menggunakan hasil resmi dari server.

                row.querySelector(
                    '[name="percentage"]'
                ).value = data.percentage;

                row.querySelector(
                    '[name="is_active"]'
                ).value = data.is_active ? '1' : '0';

                const status = row.querySelector(
                    '[data-discount-status]'
                );

                if (status) {

                    status.className =
                        'ua-promo-status ' +
                        (
                            data.is_currently_active
                                ? 'on'
                                : 'off'
                        );

                    status.textContent =
                        data.is_currently_active
                            ? 'Sedang Berlaku'
                            : 'Tidak Berlaku';
                }

                renderPrice(row, data);

                showToast(data.message);

                if (button) {

                    button.textContent = 'Tersimpan';
                }

                row.classList.add(
                    'uin-discount-saved'
                );

                setTimeout(function () {

                    row.classList.remove(
                        'uin-discount-saved'
                    );

                }, 1200);

            } catch (error) {

                if (uncertain) {

                    row.dataset.discountStale = 'true';

                    showToast(
                        'Status penyimpanan belum dapat dipastikan. Muat ulang halaman sebelum mencoba lagi.',
                        'error'
                    );

                } else {

                    showToast(
                        error.message,
                        'error'
                    );
                }

            } finally {

                busy = false;

                delete document.body.dataset.discountBusy;

                row.removeAttribute('aria-busy');

                previousStates.forEach(
                    function (state) {

                        state.element.disabled =
                            state.disabled ||
                            row.dataset.discountStale ===
                                'true';
                    }
                );

                if (button) {

                    setTimeout(function () {

                        button.textContent =
                            originalText;

                    }, 800);
                }
            }

        },
        true
    );
}
