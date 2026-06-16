(function () {
    "use strict";

    const petals = document.querySelectorAll(".hero-section .petal");

    if (!petals.length || window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        return;
    }

    function movePetals() {
        const scrollOffset = window.scrollY * 0.035;

        petals.forEach(function (petal, index) {
            const direction = index % 2 === 0 ? 1 : -1;
            const y = scrollOffset * direction;
            const rotate = 20 + (index * 13);
            petal.style.transform = "translateY(" + y + "px) rotate(" + rotate + "deg)";
        });
    }

    movePetals();
    window.addEventListener("scroll", movePetals, { passive: true });
})();
