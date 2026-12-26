import {
    initAdminDiscountAjax
} from './admin-discount-ajax.js';
import {
    initFinanceLive
} from './admin-finance-live.js';
import Swup from 'swup';
import SwupHeadPlugin from '@swup/head-plugin';
import {
    initAdminLiveSearch
} from './admin-live-search.js';
function initAdminNavigation() {

    if (window.uinAdminSwup) return;

    if (!document.getElementById('uinAdminMain')) {
        return;
    }

    // Seluruh halaman utama administrator.
    const allowedPaths = new Set([
        '/admin',
        '/admin/produk',
        '/admin/pesanan',
        '/admin/penjual',
        '/admin/persetujuan-produk',
        '/admin/mahasiswa',
        '/admin/promosi',
        '/admin/promosi/voucher',
        '/admin/keuangan',
        '/admin/rekening-seller',
        '/admin/pencairan-dana',
        '/admin/laporan'
    ]);

    const linkSelector = [
        '.ua-nav-item',
        '.ua-side-heading',
        '#uinAdminMain a[href]'
    ].join(', ');

    let navigating = false;

    function setNavigating(value) {
        navigating = Boolean(value);
    }

    function normalizePath(path) {
        return path.replace(/\/+$/, '') || '/';
    }

  function isAllowed(path) {

    const normalized = normalizePath(path);

    return (
        allowedPaths.has(normalized) ||

        /^\/admin\/pesanan\/\d+\/detail$/.test(normalized) ||

        /^\/admin\/mahasiswa\/\d+$/.test(normalized)
    );
}

    // ==========================================
    // STATUS PROSES
    // ==========================================

 function isBusy() {

    return (
        document.body.dataset.discountBusy === 'true' ||

        document.body.dataset.bankAccountBusy === 'true' ||

        document.body.dataset.withdrawalBusy === 'true' ||

        Boolean(
            document.querySelector(
                '#uinAdminMain [aria-busy="true"]'
            )
        )
    );
}
    // ==========================================
    // MENYIAPKAN TAUTAN
    // ==========================================

    function prepareLinks() {

        document.querySelectorAll(linkSelector)
            .forEach(function (link) {

                link.removeAttribute('data-admin-swup');
if (
    link.closest('#uinFinanceHistory .af-filter') ||
    link.closest('#uinFinanceResults .ua-pagination') ||
    link.closest('#uinFinanceResults .order-pagination')
) {
    return;
}
                if (
                    !link.hasAttribute('href') ||
                    link.hasAttribute('download') ||
                    link.hasAttribute('onclick') ||
                    link.closest('[data-no-swup]') ||
                    (link.target && link.target !== '_self')
                ) {
                    return;
                }

                const url = new URL(
                    link.href,
                    location.href
                );

                if (
                    url.origin === location.origin &&
                    isAllowed(location.pathname) &&
                    isAllowed(url.pathname)
                ) {

                    link.setAttribute(
                        'data-admin-swup',
                        'true'
                    );
                }
            });
    }

    // ==========================================
    // MENU AKTIF
    // ==========================================

    function updateActiveMenu() {

        const currentPath = normalizePath(
            location.pathname
        );

        document.querySelectorAll('.ua-nav-item')
            .forEach(function (link) {

                const url = new URL(
                    link.href,
                    location.href
                );

                const path = normalizePath(
                    url.pathname
                );

                const active =
                    path === '/admin'
                        ? currentPath === '/admin'
                        : currentPath === path ||
                          currentPath.startsWith(path + '/');

                link.classList.toggle(
                    'active',
                    active
                );

                if (active) {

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

    // ==========================================
    // MENU MOBILE
    // ==========================================

    function closeMobileMenu() {

        const sidebar = document.getElementById(
            'uaAdminSidebar'
        );

        const toggle = document.getElementById(
            'uaMobileMenuToggle'
        );

        sidebar?.classList.remove(
            'is-mobile-open'
        );

        toggle?.setAttribute(
            'aria-expanded',
            'false'
        );
    }

    // ==========================================
    // PERLINDUNGAN SAAT TRANSAKSI
    // ==========================================

    document.addEventListener('click', function (event) {

        const link = event.target.closest(
            linkSelector
        );

        if (!link) return;

        if (!isBusy() && !navigating) return;

        event.preventDefault();
        event.stopImmediatePropagation();

    }, true);

    document.addEventListener('submit', function (event) {

        if (!navigating && !isBusy()) return;

        event.preventDefault();
        event.stopImmediatePropagation();

    }, true);

    // Jika browser berpindah ketika transaksi berlangsung,
    // muat ulang halaman tujuan tanpa mengulang POST.

    window.addEventListener('popstate', function (event) {

        if (!isBusy()) return;

        event.stopImmediatePropagation();

        location.reload();

    }, true);

    prepareLinks();

    // ==========================================
    // INISIALISASI SWUP
    // ==========================================

    const swup = new Swup({

        containers: ['#uinAdminMain'],

        linkSelector: 'a[data-admin-swup="true"]',

        cache: false,

        native: false,

        animationSelector: '#uinAdminMain',

        animateHistoryBrowsing: false,

        timeout: 10000,

        ignoreVisit: (url, { el } = {}) => {

            const target = new URL(
                url,
                location.href
            );

            return Boolean(
                el?.closest('[data-no-swup]') ||
                target.origin !== location.origin ||
                !isAllowed(location.pathname) ||
                !isAllowed(target.pathname)
            );
        },

        plugins: [

            new SwupHeadPlugin({

                awaitAssets: true,
                persistAssets: false

            })
        ]
    });

    window.uinAdminSwup = swup;

    // ==========================================
    // FILTER DAN PENCARIAN GET
    // ==========================================

    document.addEventListener('submit', function (event) {

        if (event.defaultPrevented) return;

        const form = event.target;

        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        if (!form.closest('#uinAdminMain')) {
            return;
        }
if (form.closest('#uinFinanceHistory')) {
    return;
}
        if (
            form.method.toLowerCase() !== 'get' ||
            form.hasAttribute('onsubmit') ||
            form.closest('[data-no-swup]') ||
            (form.target && form.target !== '_self')
        ) {
            return;
        }

        const url = new URL(
            form.action,
            location.href
        );

        if (
            url.origin !== location.origin ||
            !isAllowed(location.pathname) ||
            !isAllowed(url.pathname)
        ) {
            return;
        }

        const submitter = event.submitter;

        if (
            submitter?.hasAttribute('formaction') ||
            submitter?.hasAttribute('formmethod') ||
            submitter?.hasAttribute('formtarget')
        ) {
            return;
        }

        event.preventDefault();

        if (navigating || isBusy()) return;

        const formData = submitter
            ? new FormData(form, submitter)
            : new FormData(form);

        url.search = new URLSearchParams(
            formData
        ).toString();

      if (url.href === location.href) {
    return;
}

swup.navigate(url.href, {
    meta: {
        preserveScroll: true
    }
});

    }, true);

    // ==========================================
    // SCROLL DAN SIKLUS NAVIGASI
    // ==========================================

    let savedScroll = null;

    swup.hooks.on('visit:start', function (visit) {

        setNavigating(true);

        closeMobileMenu();

        savedScroll = null;

        const link = visit.trigger?.el;
        if (visit.meta?.preserveScroll) {

    savedScroll = {
        left: window.scrollX,
        top: window.scrollY
    };

    visit.scroll.reset = false;
}

        if (
            !visit.history.popstate &&
            link?.closest(
                '.ua-pagination, ' +
                '.order-pagination, ' +
                '.ab-filter, ' +
                '.aw-filter'
            )
        ) {

            savedScroll = {
                left: window.scrollX,
                top: window.scrollY
            };

            visit.scroll.reset = false;
        }
    });

    swup.hooks.on('page:view', function () {

        prepareLinks();

        updateActiveMenu();

        closeMobileMenu();

        setNavigating(true);
    });

    swup.hooks.on('visit:end', function () {

        setNavigating(false);

        if (savedScroll) {

            window.scrollTo({
                ...savedScroll,
                behavior: 'instant'
            });

            savedScroll = null;
        }
    });

    swup.hooks.on('visit:abort', function () {

        setNavigating(false);

        savedScroll = null;
    });

    // Tautan baru setelah refresh AJAX transaksi
    // juga harus mendukung navigasi Swup.

    const main = document.getElementById(
        'uinAdminMain'
    );

    const observer = new MutationObserver(function () {
        prepareLinks();
    });

    // Mengamati workspace karena main dapat diganti Swup.
 observer.observe(main.parentElement, {
    childList: true,
    subtree: true
});

initAdminLiveSearch(swup);
initFinanceLive(swup);
updateActiveMenu();
initAdminDiscountAjax();
    updateActiveMenu();
}

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        initAdminNavigation,
        { once: true }
    );

} else {

    initAdminNavigation();
}
