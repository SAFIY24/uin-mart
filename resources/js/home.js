
let lifecycle = null;
let bannerTimer = null;

export function destroyHome() {

    if (lifecycle) {
        lifecycle.abort();
        lifecycle = null;
    }

    clearInterval(bannerTimer);
    bannerTimer = null;
}

export function initHome() {

    destroyHome();

    if (!document.querySelector('.mart-home-sidebar')) {
        return;
    }

    lifecycle = new AbortController();

    const signal = lifecycle.signal;

    const slider = document.getElementById('umBannerSlider');

    if (!slider) return;

    const track = slider.querySelector('.um-banner-track');
    const slides = slider.querySelectorAll('.um-banner-slide');
    const prev = slider.querySelector('.um-banner-prev');
    const next = slider.querySelector('.um-banner-next');

    if (!track || slides.length < 2) return;

    let current = 0;
    let startX = null;

    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    function showSlide(index) {

        current = (
            index + slides.length
        ) % slides.length;

        track.style.transform =
            'translateX(-' + (current * 100) + '%)';
    }

    function stopAuto() {

        clearInterval(bannerTimer);
        bannerTimer = null;
    }

    function startAuto() {

        stopAuto();

        if (reducedMotion || document.hidden) {
            return;
        }

        bannerTimer = setInterval(function () {

            if (!slider.isConnected) {
                stopAuto();
                return;
            }

            showSlide(current + 1);

        }, 5000);
    }

    prev?.addEventListener('click', function () {

        showSlide(current - 1);
        startAuto();

    }, { signal });

    next?.addEventListener('click', function () {

        showSlide(current + 1);
        startAuto();

    }, { signal });

    slider.addEventListener('pointerdown', function (event) {

        if (event.target.closest('button')) return;

        startX = event.clientX;
        stopAuto();

    }, { signal });

    slider.addEventListener('pointerup', function (event) {

        if (startX === null) return;

        const distance = event.clientX - startX;

        startX = null;

        if (Math.abs(distance) > 50) {

            showSlide(
                distance < 0
                    ? current + 1
                    : current - 1
            );
        }

        startAuto();

    }, { signal });

    slider.addEventListener('pointercancel', function () {

        startX = null;
        startAuto();

    }, { signal });

    slider.addEventListener(
        'mouseenter',
        stopAuto,
        { signal }
    );

    slider.addEventListener('mouseleave', function () {

        if (startX === null) startAuto();

    }, { signal });

    document.addEventListener(
        'visibilitychange',
        function () {

            if (document.hidden) {
                stopAuto();
            } else {
                startAuto();
            }
        },
        { signal }
    );

    showSlide(0);
    startAuto();
}
