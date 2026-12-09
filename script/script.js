
document.addEventListener("DOMContentLoaded", function () {

    // =================================
    // 1. DARK MODE / LIGHT MODE
    // =================================

    const themeToggle = document.querySelector("[data-theme-toggle]");
    const body = document.body;

    // Load saved theme
    const savedTheme = localStorage.getItem("coffeeShopTheme");

    if (savedTheme === "dark" || savedTheme === "light") {
        body.setAttribute("data-theme", savedTheme);
    } else {
        body.setAttribute("data-theme", "light");
    }

    // Update theme button icon
    function updateThemeIcon() {

        if (!themeToggle) return;

        const currentTheme = body.getAttribute("data-theme");

        themeToggle.textContent =
            currentTheme === "dark" ? "☀" : "☾";

    }

    updateThemeIcon();

    // Toggle theme
    if (themeToggle) {

        themeToggle.addEventListener("click", function () {

            const currentTheme = body.getAttribute("data-theme");

            const newTheme =
                currentTheme === "dark" ? "light" : "dark";

            body.setAttribute("data-theme", newTheme);

            localStorage.setItem("coffeeShopTheme", newTheme);

            updateThemeIcon();

        });

    }


    // =================================
    // 2. MOBILE NAVIGATION
    // =================================

    const menuToggle = document.querySelector("[data-menu-toggle]");
    const mainNav = document.querySelector("[data-main-nav]");

    if (menuToggle && mainNav) {

        menuToggle.addEventListener("click", function () {

            mainNav.classList.toggle("is-open");

            const isOpen = mainNav.classList.contains("is-open");

            menuToggle.textContent = isOpen ? "✕" : "☰";

            menuToggle.setAttribute("aria-expanded", isOpen);

        });

        // Close menu after clicking a navigation link
        const navLinks = mainNav.querySelectorAll("a");

        navLinks.forEach(function (link) {

            link.addEventListener("click", function () {

                mainNav.classList.remove("is-open");

                menuToggle.textContent = "☰";

                menuToggle.setAttribute("aria-expanded", "false");

            });

        });

    }


    // =================================
    // 3. ACTIVE NAVIGATION
    // =================================

    const currentPage =
        window.location.pathname.split("/").pop() || "index.html";

    const allNavLinks = document.querySelectorAll(".main-nav a");

    allNavLinks.forEach(function (link) {

        const linkPage = link.getAttribute("href");

        if (linkPage === currentPage) {

            link.classList.add("active");

        } else {

            link.classList.remove("active");

        }

    });


    // =================================
    // 4. PRODUCT CAROUSEL
    // =================================

    const carouselTrack = document.querySelector(".carousel-track");

    const prevButton = document.querySelector("[data-carousel-prev]");

    const nextButton = document.querySelector("[data-carousel-next]");

    if (carouselTrack && prevButton && nextButton) {

        const scrollAmount = function () {

            return carouselTrack.clientWidth * 0.8;

        };

        nextButton.addEventListener("click", function () {

            carouselTrack.scrollBy({
                left: scrollAmount(),
                behavior: "smooth"
            });

        });

        prevButton.addEventListener("click", function () {

            carouselTrack.scrollBy({
                left: -scrollAmount(),
                behavior: "smooth"
            });

        });

    }


    // =================================
    // 5. BACK TO TOP
    // =================================

    const backToTop = document.querySelector("[data-back-to-top]");

    if (backToTop) {

        window.addEventListener("scroll", function () {

            if (window.scrollY > 400) {

                backToTop.classList.add("show");

            } else {

                backToTop.classList.remove("show");

            }

        });

        backToTop.addEventListener("click", function () {

            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });

        });

    }


    // =================================
    // 6. SMOOTH SCROLL
    // =================================

    document.querySelectorAll('a[href^="#"]').forEach(function (link) {

        link.addEventListener("click", function (event) {

            const targetId = link.getAttribute("href");

            if (targetId === "#") return;

            const targetElement = document.querySelector(targetId);

            if (targetElement) {

                event.preventDefault();

                targetElement.scrollIntoView({
                    behavior: "smooth",
                    block: "start"
                });

            }

        });

    });


    // =================================
    // 7. FOOTER YEAR
    // =================================

    const footerYear = document.querySelector("[data-footer-year]");

    if (footerYear) {

        footerYear.textContent = new Date().getFullYear();

    }


    // =================================
    // 8. CONSOLE MESSAGE
    // =================================

    console.log("☕ Welcome to My Coffee Shop!");

});
