
import Swup from 'swup';
import SwupHeadPlugin from '@swup/head-plugin';

import {
    initSellerCreate,
    destroySellerCreate
} from './seller-create.js';

import {
    initHome,
    destroyHome
} from './home.js';

let menuLifecycle = null;

function normalizePath(path) {

    return path.replace(/\/+$/, '') || '/';
}

function destroyMobileMenu() {

    if (menuLifecycle) {

        menuLifecycle.abort();
        menuLifecycle = null;
    }
}

function initMobileMenu() {

    destroyMobileMenu();

    const toggle =
        document.getElementById('martSidebarToggle') ||
        document.getElementById('uinMobileMenuToggle');

    const menu =
        document.getElementById('martGlobalSidebar') ||
        document.getElementById('uinHomeMenu');

    if (!toggle || !menu) return;

    menuLifecycle = new AbortController();

    const signal = menuLifecycle.signal;

    const mobile = window.matchMedia(
        '(max-width: 767px)'
    );

    function setMenu(open) {

        menu.classList.toggle(
            'is-mobile-open',
            open
        );

        toggle.setAttribute(
            'aria-expanded',
            String(open)
        );
    }

    toggle.addEventListener('click', function () {

        setMenu(
            toggle.getAttribute('aria-expanded') !== 'true'
        );

    }, { signal });

    menu.addEventListener('click', function (event) {

        if (
            mobile.matches &&
            event.target.closest('a')
        ) {
            setMenu(false);
        }

    }, { signal });

    document.addEventListener('click', function (event) {

        if (!mobile.matches) return;

        if (!event.target.closest(
            '.mart-global-sidebar-wrapper, .mart-home-sidebar'
        )) {

            setMenu(false);
        }

    }, { signal });

    document.addEventListener('keydown', function (event) {

        if (
            mobile.matches &&
            event.key === 'Escape'
        ) {

            const wasOpen =
                toggle.getAttribute('aria-expanded') === 'true';

            setMenu(false);

            if (wasOpen) toggle.focus();
        }

    }, { signal });

    mobile.addEventListener('change', function () {

        setMenu(false);

    }, { signal });
}

function initNavigation() {

    if (window.uinSwup) return;

    if (!document.getElementById('main-content')) {
        return;
    }

    const allowedPaths = new Set([
        '/',
        '/toko-saya/pesanan',
        '/seller/keuangan',
        '/pesanan-saya',
        '/toko-saya',
        '/daftar-penjual',
        '/keranjang',
        '/toko-saya/produk/tambah'
    ]);

    const navigationSelector = [
        '.mart-side-item',
        '.mart-category',
        '.mart-products-heading a',
        '.mart-empty a',
        '.mart-pagination a',
        '.order-pagination a',
        '.finance-pagination a'
    ].join(', ');

    function prepareLinks() {

        const currentPath = normalizePath(
            location.pathname
        );

        document.querySelectorAll(navigationSelector)
            .forEach(function (link) {

                link.removeAttribute('data-uin-swup');

                if (!link.hasAttribute('href')) return;

                const url = new URL(
                    link.href,
                    location.href
                );

                if (
                    url.origin === location.origin &&
                    allowedPaths.has(currentPath) &&
                    allowedPaths.has(
                        normalizePath(url.pathname)
                    )
                ) {

                    link.setAttribute(
                        'data-uin-swup',
                        'true'
                    );
                }
            });
    }

    function isBusy() {

        return (
            document.body.dataset.cartBusy === 'true' ||
            document.body.dataset.productSubmitting === 'true'
        );
    }

    document.addEventListener('click', function (event) {

        const link = event.target.closest(
            navigationSelector
        );

        if (!link || !isBusy()) return;

        event.preventDefault();
        event.stopImmediatePropagation();

    }, true);

    const swup = new Swup({

        containers: ['#main-content'],

        linkSelector: 'a[data-uin-swup="true"]',

        ignoreVisit: (url, { el } = {}) => {

            const target = new URL(
                url,
                location.href
            );

            return Boolean(
                el?.closest('[data-no-swup]') ||
                isBusy() ||
                target.origin !== location.origin ||
                !allowedPaths.has(
                    normalizePath(target.pathname)
                )
            );
        },

        cache: false,

        native: false,

        animationSelector: '.uin-navigation-content',

        animateHistoryBrowsing: false,

        timeout: 10000,

        plugins: [

            new SwupHeadPlugin({

                awaitAssets: true,
                persistAssets: false
            })
        ]
    });

    window.uinSwup = swup;

    function initPage() {

        prepareLinks();

        initMobileMenu();

        initHome();

        initSellerCreate();

        const header = document.querySelector(
            '.mart-header'
        );

        if (header) {

            header.classList.remove('header-hidden');
        }

        const search = document.querySelector(
            '.mart-search input[name="q"]'
        );

        if (search) {

            search.value = new URLSearchParams(
                location.search
            ).get('q') || '';
        }

        document.querySelectorAll('.mart-side-item')
            .forEach(function (link) {

                if (link.classList.contains('active')) {

                    link.setAttribute(
                        'aria-current',
                        'page'
                    );

                } else {

                    link.removeAttribute(
                        'aria-current'
                    );
                }
            });
    }

    let savedScroll = null;

    swup.hooks.on('visit:start', function (visit) {

        savedScroll = null;

        const link = visit.trigger?.el;

        if (
            !visit.history.popstate &&
            link?.closest(
                '.order-pagination, ' +
                '.finance-pagination, ' +
                '.mart-pagination, ' +
                '.mart-category'
            )
        ) {

            savedScroll = {
                left: window.scrollX,
                top: window.scrollY
            };

            visit.scroll.reset = false;
        }
    });

    swup.hooks.before('content:replace', function () {

        destroyMobileMenu();

        destroyHome();

        destroySellerCreate();
    });

    swup.hooks.on('page:view', function () {

        initPage();
    });

    swup.hooks.on('visit:end', function () {

        if (savedScroll) {

            window.scrollTo({
                ...savedScroll,
                behavior: 'instant'
            });

            savedScroll = null;
        }
    });

    initPage();
}

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        initNavigation,
        { once: true }
    );

} else {

    initNavigation();
}
