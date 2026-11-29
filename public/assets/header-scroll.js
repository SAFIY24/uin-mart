document.addEventListener("DOMContentLoaded", function () {
    const header = document.querySelector(".mart-header");

    if (!header) return;

    let lastScrollY = window.scrollY;
    let scrollStopTimer = null;

    const scrollThreshold = 5;
    const scrollStopDelay = 200;

    function showHeader() {
        header.classList.remove("header-hidden");
    }

    function hideHeader() {
        header.classList.add("header-hidden");
    }

    window.addEventListener(
        "scroll",
        function () {
            const currentScrollY = window.scrollY;

            // Header selalu muncul ketika berada di bagian paling atas.
            if (currentScrollY <= 0) {
                showHeader();
            }
            // Munculkan header ketika pengguna scroll ke atas.
            else if (currentScrollY < lastScrollY - scrollThreshold) {
                showHeader();
            }
            // Sembunyikan header ketika pengguna scroll ke bawah.
            else if (currentScrollY > lastScrollY + scrollThreshold) {
                hideHeader();
            }

            lastScrollY = currentScrollY;

            // Munculkan kembali header setelah aktivitas scroll berhenti.
            clearTimeout(scrollStopTimer);
            scrollStopTimer = setTimeout(showHeader, scrollStopDelay);
        },
        { passive: true },
    );
});
