(function () {
    'use strict';

    const createPage =
        document.querySelector('.sp-create');

    const editPage =
        document.querySelector('.sp-edit');

    const page = createPage || editPage;

    if (!page) return;

    const allowedTypes = [
        'image/jpeg',
        'image/png',
        'image/webp'
    ];

    const maxSize = 2 * 1024 * 1024;


    // ==========================================
    // VALIDASI FOTO
    // ==========================================

    function isValidPhoto(file) {

        return allowedTypes.includes(file.type)
            && file.size <= maxSize;
    }


    // ==========================================
    // NAMA FILE FOTO
    // ==========================================

    function showFileName(input) {

        let label = input.parentElement.querySelector(
            '.uin-product-file-name'
        );

        if (!label) {

            label = document.createElement('small');

            label.className = 'uin-product-file-name';

            input.insertAdjacentElement(
                'afterend',
                label
            );
        }

        label.textContent = input.files[0]
            ? input.files[0].name
            : '';
    }


    // ==========================================
    // LIVE PREVIEW FOTO
    // ==========================================

    function bindPreview(input, existingImage, placeholder) {

        if (!input) return;

        let preview = existingImage;

        const originalSrc = existingImage
            ? existingImage.getAttribute('src')
            : null;

        let objectUrl = null;


        function restoreOriginal() {

            if (objectUrl) {

                URL.revokeObjectURL(objectUrl);

                objectUrl = null;
            }

            if (preview) {

                if (originalSrc) {

                    preview.src = originalSrc;

                    preview.style.display = 'block';

                } else {

                    preview.removeAttribute('src');

                    preview.style.display = 'none';
                }
            }

            if (placeholder) {

                placeholder.style.display =
                    originalSrc ? 'none' : 'flex';
            }
        }


        input.addEventListener('change', function () {

            const file = input.files[0];

            restoreOriginal();

            if (!file) {

                showFileName(input);

                return;
            }

            if (!isValidPhoto(file)) {

                alert(
                    'Gunakan JPG, PNG, atau WebP. Maksimal 2 MB.'
                );

                input.value = '';

                showFileName(input);

                return;
            }

            if (!preview) {

                preview = document.createElement('img');

                preview.className = input.id === 'photo'
                    ? 'uin-product-main-preview'
                    : 'sp-extra-preview';

                preview.alt = 'Pratinjau foto produk';

                input.insertAdjacentElement(
                    'beforebegin',
                    preview
                );
            }

            objectUrl = URL.createObjectURL(file);

            preview.src = objectUrl;

            preview.style.display = 'block';

            if (placeholder) {

                placeholder.style.display = 'none';
            }

            showFileName(input);

        });


        window.addEventListener('pagehide', function (event) {

            if (!event.persisted && objectUrl) {

                URL.revokeObjectURL(objectUrl);
            }

        });
    }


    // ==========================================
    // PREVIEW FOTO UTAMA
    // ==========================================

    const mainInput = page.querySelector('#photo');

    const mainImage = page.querySelector(
        '.sp-edit-main-photo'
    );

    bindPreview(mainInput, mainImage, null);


    // ==========================================
    // TAMBAH PRODUK
    // ==========================================

    if (createPage) {

        // Preview tambahan sudah tersedia
        // pada create.blade.php.

        createPage.querySelectorAll(
            '.sp-create-extra-box input[type="file"]'
        ).forEach(function (input) {

            input.addEventListener('change', function () {

                showFileName(input);

            });
        });
    }


    // ==========================================
    // EDIT PRODUK
    // ==========================================

    if (editPage) {

        editPage.querySelectorAll(
            '.sp-extra-photo-box'
        ).forEach(function (box) {

            const input = box.querySelector(
                'input[type="file"]'
            );

            const image = box.querySelector(
                '.sp-extra-preview'
            );

            const placeholder = box.querySelector(
                '.sp-extra-placeholder'
            );

            bindPreview(
                input,
                image,
                placeholder
            );
        });


        // Mencegah pengiriman formulir berulang.

        const form = editPage.querySelector('form');

        const button = editPage.querySelector(
            '.sp-edit-submit'
        );

        if (form && button) {

            let isSubmitting = false;

            const originalText = button.textContent;

            form.addEventListener('submit', function (event) {

                if (event.defaultPrevented) return;

                if (isSubmitting) {

                    event.preventDefault();

                    return;
                }

                isSubmitting = true;

                button.disabled = true;

                button.textContent =
                    'Menyimpan perubahan...';

                button.style.opacity = '0.7';

                button.style.cursor = 'wait';

            });


            window.addEventListener('pageshow', function () {

                isSubmitting = false;

                button.disabled = false;

                button.textContent = originalText;

                button.style.opacity = '';

                button.style.cursor = '';

            });
        }
    }

})();