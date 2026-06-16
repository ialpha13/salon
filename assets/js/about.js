(function () {
    "use strict";

    const book = document.querySelector("[data-about-book]");
    const panels = Array.from(document.querySelectorAll("[data-chapter-panel]"));
    const tabs = Array.from(document.querySelectorAll("[data-chapter-tab]"));
    const prevButton = document.querySelector("[data-book-prev]");
    const nextButton = document.querySelector("[data-book-next]");
    const counters = Array.from(document.querySelectorAll("[data-count-to]"));
    let activeIndex = 0;
    let wheelLocked = false;
    let turnTimer = null;
    const turnSwapDelay = 360;
    const turnLockDelay = 840;

    function renderChapter(index) {
        panels.forEach(function (panel, panelIndex) {
            panel.classList.toggle("is-active", panelIndex === index);
        });

        tabs.forEach(function (tab, tabIndex) {
            const isActive = tabIndex === index;
            tab.classList.toggle("is-active", isActive);
            tab.setAttribute("aria-selected", isActive ? "true" : "false");
        });
    }

    function setChapter(index) {
        if (!book || !panels.length || !tabs.length) {
            return;
        }

        const nextIndex = (index + panels.length) % panels.length;

        if (nextIndex === activeIndex) {
            return;
        }

        const direction = nextIndex > activeIndex ? "forward" : "backward";
        activeIndex = nextIndex;
        book.dataset.turnDirection = direction;
        book.classList.remove("is-turning");
        void book.offsetWidth;
        book.classList.add("is-turning");

        window.clearTimeout(turnTimer);
        turnTimer = window.setTimeout(function () {
            renderChapter(activeIndex);
        }, turnSwapDelay);

        window.setTimeout(function () {
            if (book) {
                book.classList.remove("is-turning");
                book.removeAttribute("data-turn-direction");
            }
        }, turnLockDelay);
    }

    tabs.forEach(function (tab) {
        tab.addEventListener("click", function () {
            setChapter(Number(tab.dataset.chapterTab));
        });
    });

    if (prevButton) {
        prevButton.addEventListener("click", function () {
            setChapter(activeIndex - 1);
        });
    }

    if (nextButton) {
        nextButton.addEventListener("click", function () {
            setChapter(activeIndex + 1);
        });
    }

    document.addEventListener("keydown", function (event) {
        if (event.key === "ArrowRight") {
            setChapter(activeIndex + 1);
        }

        if (event.key === "ArrowLeft") {
            setChapter(activeIndex - 1);
        }
    });

    if (book) {
        book.addEventListener("wheel", function (event) {
            if (window.matchMedia("(max-width: 991px)").matches || Math.abs(event.deltaY) < 18 || wheelLocked) {
                return;
            }

            event.preventDefault();
            wheelLocked = true;
            setChapter(activeIndex + (event.deltaY > 0 ? 1 : -1));

            window.setTimeout(function () {
                wheelLocked = false;
            }, turnLockDelay);
        }, { passive: false });

        book.addEventListener("animationend", function () {
            book.classList.remove("is-turning");
            book.removeAttribute("data-turn-direction");
        });
    }

    function animateCounter(counter) {
        const target = Number(counter.dataset.countTo || "0");
        const original = counter.textContent.trim();

        if (!target || counter.dataset.counted === "true") {
            return;
        }

        counter.dataset.counted = "true";

        const suffix = original.replace(/[0-9]/g, "");
        const duration = 1100;
        const start = performance.now();

        function frame(now) {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const value = Math.round(target * eased);

            counter.textContent = value + suffix;

            if (progress < 1) {
                requestAnimationFrame(frame);
            } else {
                counter.textContent = original;
            }
        }

        requestAnimationFrame(frame);
    }

    if ("IntersectionObserver" in window && counters.length) {
        const counterObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) {
                    return;
                }

                animateCounter(entry.target);
                observer.unobserve(entry.target);
            });
        }, {
            threshold: 0.45
        });

        counters.forEach(function (counter) {
            counterObserver.observe(counter);
        });
    } else {
        counters.forEach(animateCounter);
    }
})();
