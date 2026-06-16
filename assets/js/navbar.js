(function () {
    "use strict";

    const header = document.querySelector(".site-header");
    const navbarCollapse = document.getElementById("mainNavbar");
    const navLinks = document.querySelectorAll(".navbar-nav .nav-link, .btn-header");
    let lastScrollY = window.scrollY;

    function updateHeaderState() {
        if (!header) {
            return;
        }

        const currentScrollY = window.scrollY;
        const isMenuOpen = navbarCollapse && navbarCollapse.classList.contains("show");
        const isScrollingDown = currentScrollY > lastScrollY;
        const hasMovedEnough = Math.abs(currentScrollY - lastScrollY) > 4;

        header.classList.toggle("is-scrolled", currentScrollY > 12);

        if (currentScrollY <= 24 || isMenuOpen) {
            header.classList.remove("is-hidden");
        } else if (hasMovedEnough && isScrollingDown) {
            header.classList.add("is-hidden");
        } else if (hasMovedEnough) {
            header.classList.remove("is-hidden");
        }

        lastScrollY = Math.max(currentScrollY, 0);
    }

    updateHeaderState();
    window.addEventListener("scroll", updateHeaderState, { passive: true });

    if (!navbarCollapse) {
        return;
    }

    navbarCollapse.addEventListener("show.bs.collapse", function () {
        document.body.classList.add("menu-open");
        header.classList.remove("is-hidden");
    });

    navbarCollapse.addEventListener("hidden.bs.collapse", function () {
        document.body.classList.remove("menu-open");
    });

    navLinks.forEach(function (link) {
        link.addEventListener("click", function () {
            if (!navbarCollapse.classList.contains("show")) {
                return;
            }

            const collapse = bootstrap.Collapse.getOrCreateInstance(navbarCollapse);
            collapse.hide();
        });
    });
})();
