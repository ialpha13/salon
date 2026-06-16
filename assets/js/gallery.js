document.addEventListener("DOMContentLoaded", function () {
    const movingGallery = document.querySelector(".moving-gallery");

    if (!movingGallery) {
        return;
    }

    movingGallery.classList.add("is-ready");
});
