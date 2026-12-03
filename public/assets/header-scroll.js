document.addEventListener("DOMContentLoaded", function () {
    const header = document.querySelector(".mart-header");

    if (!header) return;

    // Menjaga header selalu terlihat
    header.classList.remove("header-hidden");
});