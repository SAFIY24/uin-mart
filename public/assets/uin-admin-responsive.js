(function () {
    'use strict';

    const toggle = document.getElementById(
        'uaMobileMenuToggle'
    );

    const sidebar = document.getElementById(
        'uaAdminSidebar'
    );

    if (!toggle || !sidebar) return;

    const mobile = window.matchMedia(
        '(max-width: 767px)'
    );


    // Membuka dan menutup menu admin

    function setMenu(open) {

        const isOpen = mobile.matches && open;

        sidebar.classList.toggle(
            'is-mobile-open',
            isOpen
        );

        toggle.setAttribute(
            'aria-expanded',
            String(isOpen)
        );
    }


    // Klik tombol menu

    toggle.addEventListener('click', function () {

        const isOpen = sidebar.classList.contains(
            'is-mobile-open'
        );

        setMenu(!isOpen);

    });


    // Menutup menu saat memilih halaman

    sidebar.querySelectorAll('.ua-nav-item')
        .forEach(function (link) {

            link.addEventListener('click', function () {

                if (mobile.matches) {
                    setMenu(false);
                }

            });
        });


    // Menutup menu saat klik di luar

    document.addEventListener('click', function (event) {

        if (!mobile.matches) return;

        if (
            !sidebar.contains(event.target) &&
            !toggle.contains(event.target)
        ) {

            setMenu(false);
        }

    });


    // Menutup menu dengan tombol Escape

    document.addEventListener('keydown', function (event) {

        if (
            event.key === 'Escape' &&
            mobile.matches &&
            sidebar.classList.contains('is-mobile-open')
        ) {

            setMenu(false);

            toggle.focus();
        }

    });


    // Reset saat ukuran layar berubah

    mobile.addEventListener('change', function () {

        setMenu(false);

    });


    // Reset saat kembali ke halaman

    window.addEventListener('pageshow', function () {

        setMenu(false);

    });


    // Menu tertutup secara default

    setMenu(false);

})();