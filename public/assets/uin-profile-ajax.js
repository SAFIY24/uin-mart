(function () {
    'use strict';

    const profileForm =
        document.getElementById('uinProfileForm');

    const passwordForm =
        document.getElementById('uinPasswordForm');

    const resetButton =
        document.getElementById('uinProfileReset');

    if (!profileForm || !passwordForm) return;

    let busy = false;
    let toastTimer;


    // ==========================================
    // NOTIFIKASI
    // ==========================================

    function showToast(message, success = true) {

        let toast = document.getElementById(
            'uinProfileToast'
        );

        if (!toast) {

            toast = document.createElement('div');

            toast.id = 'uinProfileToast';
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
            success ? 'Berhasil!' : 'Tidak berhasil';

        toast.querySelector('p').textContent = message;

        clearTimeout(toastTimer);

        toast.classList.add('is-visible');

        toastTimer = setTimeout(function () {

            toast.classList.remove('is-visible');

        }, 3000);
    }


    // ==========================================
    // VALIDASI FORM
    // ==========================================

    function clearErrors(form) {

        form.querySelectorAll('.profile-error')
            .forEach(error => error.remove());

        form.querySelectorAll('.is-invalid')
            .forEach(input => {

                input.classList.remove('is-invalid');

                input.removeAttribute('aria-invalid');

            });
    }


    function showErrors(form, errors) {

        let firstInvalid = null;

        Object.entries(errors || {})
            .forEach(([name, messages]) => {

                const input =
                    form.elements.namedItem(name);

                if (!(input instanceof HTMLInputElement)) {
                    return;
                }

                input.classList.add('is-invalid');

                input.setAttribute('aria-invalid', 'true');

                const field =
                    input.closest('.profile-field');

                if (!field) return;

                const error =
                    document.createElement('div');

                error.className = 'profile-error';

                error.textContent = Array.isArray(messages)
                    ? messages[0]
                    : messages;

                field.appendChild(error);

                if (!firstInvalid) {
                    firstInvalid = input;
                }

            });

        if (firstInvalid) {

            firstInvalid.focus({
                preventScroll: true
            });
        }
    }


    // ==========================================
    // MEMPERBARUI DATA PROFIL
    // ==========================================

    function updateProfile(user) {

        if (!user) return;

        const values = {
            name: user.name,
            email: user.email,
            whatsapp: user.whatsapp || ''
        };

        Object.entries(values)
            .forEach(([name, value]) => {

                const input =
                    profileForm.elements.namedItem(name);

                if (!input) return;

                input.value = value;

                // Menyimpan nilai terakhir untuk tombol Batal.
                input.defaultValue = value;

            });


        const profileName =
            document.querySelector('.profile-side h3');

        const avatar =
            document.querySelector('.profile-avatar');

        if (profileName) {
            profileName.textContent = user.name;
        }

        if (avatar) {
            avatar.textContent = user.initials;
        }
    }


    // ==========================================
    // RESET FORM KATA SANDI
    // ==========================================

    function resetPasswordForm() {

        passwordForm.reset();

        passwordForm.querySelectorAll(
            '.uin-profile-password input'
        ).forEach(input => {

            input.type = 'password';

        });

        passwordForm.querySelectorAll(
            '.uin-profile-password-toggle'
        ).forEach(button => {

            button.setAttribute(
                'aria-pressed',
                'false'
            );

            button.setAttribute(
                'aria-label',
                'Tampilkan kata sandi'
            );

        });
    }


    // ==========================================
    // AJAX SUBMIT
    // ==========================================

    async function submitForm(event) {

        if (event.defaultPrevented) return;

        event.preventDefault();

        if (busy) return;

        const form = event.currentTarget;

        const isPassword = form === passwordForm;

        clearErrors(form);

        // Validasi konfirmasi kata sandi.
        if (isPassword) {

            const password =
                form.elements.namedItem('password');

            const confirmation =
                form.elements.namedItem(
                    'password_confirmation'
                );

            if (
                confirmation &&
                password.value !== confirmation.value
            ) {

                const message =
                    'Konfirmasi kata sandi tidak cocok.';

                showErrors(form, {
                    password_confirmation: [message]
                });

                showToast(message, false);

                return;
            }
        }

        busy = true;

        const formData = new FormData(form);

        const button =
            event.submitter ||
            form.querySelector('button[type="submit"]');

        const originalLabel =
            button ? button.innerHTML : '';

        const controls = [];

        form.querySelectorAll('input, button')
            .forEach(control => {

                if (!control.disabled) {

                    control.disabled = true;

                    controls.push(control);
                }

            });

        if (button) {

            button.textContent = 'Menyimpan...';

            button.classList.add('is-cart-loading');
        }

        form.setAttribute('aria-busy', 'true');


        try {

            const response = await fetch(form.action, {

                method: 'POST',

                headers: {
                    'Accept': 'application/json',

                    'X-Requested-With':
                        'XMLHttpRequest'
                },

                body: formData,

                credentials: 'same-origin',

                cache: 'no-store'
            });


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
                    'Respons server tidak valid.'
                );
            }


            const data = await response.json();


            if (response.status === 422) {

                showErrors(form, data.errors);

                showToast(
                    'Periksa kembali data yang Anda masukkan.',
                    false
                );

                return;
            }


            if (!response.ok || data.success !== true) {

                throw new Error(
                    data.message || 'Gagal menyimpan data.'
                );
            }


            if (isPassword) {

                resetPasswordForm();

            } else {

                updateProfile(data.user);
            }


            showToast(
                data.message || 'Data berhasil disimpan.'
            );


        } catch (error) {

            showToast(
                error.message || 'Terjadi kesalahan.',
                false
            );

        } finally {

            busy = false;

            controls.forEach(control => {

                control.disabled = false;

            });

            form.removeAttribute('aria-busy');

            if (button) {

                button.innerHTML = originalLabel;

                button.classList.remove(
                    'is-cart-loading'
                );
            }
        }
    }


    profileForm.addEventListener(
        'submit',
        submitForm
    );

    passwordForm.addEventListener(
        'submit',
        submitForm
    );


    // ==========================================
    // TOMBOL BATAL TANPA RELOAD
    // ==========================================

    if (resetButton) {

        resetButton.addEventListener('click', function () {

            if (busy) return;

            profileForm.reset();

            clearErrors(profileForm);

            showToast(
                'Perubahan profil dibatalkan.'
            );

        });
    }

})();