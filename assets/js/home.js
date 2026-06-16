(function () {
    "use strict";

    const hero = document.querySelector(".hero-section");
    const petals = document.querySelectorAll(".hero-section .petal");
    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    let pointerX = 0;
    let pointerY = 0;
    let scrollY = 0;
    let ticking = false;

    if (!hero || reduceMotion) {
        return;
    }

    function updateHeroMotion() {
        ticking = false;

        const scrollOffset = scrollY * 0.035;
        const shiftX = pointerX * 10;
        const shiftY = (pointerY * 8) + Math.min(scrollY * 0.018, 14);

        hero.style.setProperty("--hero-shift-x", shiftX.toFixed(2) + "px");
        hero.style.setProperty("--hero-shift-y", shiftY.toFixed(2) + "px");

        petals.forEach(function (petal, index) {
            const direction = index % 2 === 0 ? 1 : -1;
            const y = scrollOffset * direction;
            const rotate = 20 + (index * 13);
            petal.style.transform = "translateY(" + y + "px) rotate(" + rotate + "deg)";
        });
    }

    function requestMotionUpdate() {
        if (!ticking) {
            ticking = true;
            window.requestAnimationFrame(updateHeroMotion);
        }
    }

    function trackPointer(event) {
        const bounds = hero.getBoundingClientRect();
        pointerX = ((event.clientX - bounds.left) / bounds.width) - 0.5;
        pointerY = ((event.clientY - bounds.top) / bounds.height) - 0.5;
        requestMotionUpdate();
    }

    function trackScroll() {
        scrollY = window.scrollY;
        requestMotionUpdate();
    }

    updateHeroMotion();
    hero.addEventListener("pointermove", trackPointer, { passive: true });
    hero.addEventListener("pointerleave", function () {
        pointerX = 0;
        pointerY = 0;
        requestMotionUpdate();
    });
    window.addEventListener("scroll", trackScroll, { passive: true });
})();
