document.addEventListener("DOMContentLoaded", function () {
    const serviceCards = document.querySelectorAll(".service-editorial-card");

    serviceCards.forEach(function (card) {
        card.addEventListener("mouseenter", function () {
            this.classList.add("is-hovered");
        });

        card.addEventListener("mouseleave", function () {
            this.classList.remove("is-hovered");
        });
    });
});
