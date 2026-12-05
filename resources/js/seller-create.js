
let lifecycle = null;
const objectUrls = new Map();

export function destroySellerCreate() {

    if (lifecycle) {
        lifecycle.abort();
        lifecycle = null;
    }

    objectUrls.forEach(function (url) {
        URL.revokeObjectURL(url);
    });

    objectUrls.clear();
}

export function initSellerCreate() {

    destroySellerCreate();

    const page = document.querySelector('.sp-create');

    if (!page) return;

    lifecycle = new AbortController();

    const signal = lifecycle.signal;

    const allowedTypes = [
        'image/jpeg',
        'image/png',
        'image/webp'
    ];

    const maxSize = 2 * 1024 * 1024;

    // ==========================================
    // PREVIEW DAN VALIDASI FOTO
    // ==========================================

    function releasePhoto(input) {

        const oldUrl = objectUrls.get(input);

        if (oldUrl) {
            URL.revokeObjectURL(oldUrl);
            objectUrls.delete(input);
        }
    }

    function bindPhoto(input, preview, empty) {

        if (!input) return;

        let fileName = input.parentElement.querySelector(
            '.uin-product-file-name'
        );

        if (!fileName) {

            fileName = document.createElement('small');

            fileName.className =
                'uin-product-file-name';

            input.insertAdjacentElement(
                'afterend',
                fileName
            );
        }

        function resetPreview() {

            releasePhoto(input);

            preview.removeAttribute('src');
            preview.style.display = 'none';

            if (empty) {
                empty.style.display = 'flex';
            }

            fileName.textContent = '';
        }

        input.addEventListener('change', function () {

            resetPreview();

            const file = input.files[0];

            if (!file) return;

            if (
                !allowedTypes.includes(file.type) ||
                file.size > maxSize
            ) {

                input.value = '';

                alert(
                    'Gunakan JPG, PNG, atau WebP. Maksimal 2 MB.'
                );

                return;
            }

            const url = URL.createObjectURL(file);

            objectUrls.set(input, url);

            preview.src = url;
            preview.style.display = 'block';

            if (empty) {
                empty.style.display = 'none';
            }

            fileName.textContent = file.name;

        }, { signal });
    }

    // ==========================================
    // FOTO UTAMA
    // ==========================================

    const mainInput = page.querySelector('#photo');

    if (mainInput) {

        let mainPreview = page.querySelector(
            '.uin-product-main-preview'
        );

        if (!mainPreview) {

            mainPreview = document.createElement('img');

            mainPreview.className =
                'uin-product-main-preview';

            mainPreview.alt = 'Pratinjau foto produk';

            mainPreview.style.display = 'none';

            mainInput.insertAdjacentElement(
                'beforebegin',
                mainPreview
            );
        }

        bindPhoto(mainInput, mainPreview, null);
    }

    // ==========================================
    // FOTO TAMBAHAN
    // ==========================================

    page.querySelectorAll(
        '.sp-create-extra-box input[type="file"]'
    ).forEach(function (input) {

        const preview = document.getElementById(
            input.dataset.preview
        );

        const empty = document.getElementById(
            input.dataset.empty
        );

        if (!preview || !empty) return;

        bindPhoto(input, preview, empty);
    });

    // ==========================================
    // MENCEGAH DOUBLE SUBMIT
    // ==========================================

    const button = page.querySelector(
        '#btnSimpanProduk'
    );

    const form = button?.closest('form');

    if (!form || !button) return;

    let isSubmitting = false;

    const originalText = button.textContent;

    function resetButton() {

        isSubmitting = false;

        button.disabled = false;
        button.textContent = originalText;
        button.style.opacity = '';
        button.style.cursor = '';

        delete document.body.dataset.productSubmitting;
    }

    form.addEventListener('submit', function (event) {

        if (event.defaultPrevented) return;

        if (isSubmitting) {

            event.preventDefault();
            return;
        }

        isSubmitting = true;

        document.body.dataset.productSubmitting = 'true';

        button.disabled = true;

        button.textContent = 'Menyimpan produk...';

        button.style.opacity = '0.7';

        button.style.cursor = 'wait';

    }, { signal });

    window.addEventListener('pageshow', function () {

        resetButton();

    }, { signal });

    window.addEventListener('pagehide', function (event) {

        if (!event.persisted) {
            destroySellerCreate();
        }

    }, { signal });
}
