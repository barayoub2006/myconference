"use strict";

/* =========================================================
   AI SECURITY CONFERENCE
   Central JavaScript File
========================================================= */

document.addEventListener("DOMContentLoaded", () => {

    initTheme();
    initMobileMenu();
    initBackToTop();
    initSmoothScroll();
    initFAQ();
    initGallery();
    initCountdown();

});


/* =========================================================
   THEME
========================================================= */

function initTheme() {

    const html = document.documentElement;
    const themeBtn = document.getElementById("themeBtn");
    const themeIcon = document.getElementById("themeIcon");

    if (!themeBtn) {
        return;
    }

    const savedTheme = localStorage.getItem("conference-theme");

    if (savedTheme === "dark" || savedTheme === "light") {

        html.setAttribute("data-theme", savedTheme);

    } else {

        const prefersDark =
            window.matchMedia &&
            window.matchMedia("(prefers-color-scheme: dark)").matches;

        html.setAttribute("data-theme", prefersDark ? "dark" : "light");

    }


    updateThemeIcon();


    themeBtn.addEventListener("click", () => {

        const currentTheme = html.getAttribute("data-theme");

        const newTheme = currentTheme === "dark" ? "light" : "dark";

        html.setAttribute("data-theme", newTheme);

        localStorage.setItem("conference-theme", newTheme);

        updateThemeIcon();

    });


    function updateThemeIcon() {

        if (!themeIcon) {
            return;
        }

        const theme = html.getAttribute("data-theme");

        themeIcon.textContent = theme === "dark" ? "☀" : "☾";
    }
}


/* =========================================================
   MOBILE MENU
========================================================= */

function initMobileMenu() {

    const mobileBtn = document.getElementById("mobileBtn");
    const mobileMenu = document.getElementById("mobileMenu");

    if (!mobileBtn || !mobileMenu) {
        return;
    }


    mobileBtn.addEventListener("click", () => {

        const isOpen = mobileMenu.classList.toggle("open");

        mobileBtn.classList.toggle("open", isOpen);

        mobileBtn.setAttribute("aria-expanded", isOpen);

    });


    const mobileLinks = mobileMenu.querySelectorAll("a");

    mobileLinks.forEach(link => {

        link.addEventListener("click", () => {

            mobileMenu.classList.remove("open");

            mobileBtn.classList.remove("open");

            mobileBtn.setAttribute("aria-expanded", "false");

        });

    });

}


/* =========================================================
   BACK TO TOP
========================================================= */

function initBackToTop() {

    const button = document.getElementById("backTop");

    if (!button) {
        return;
    }


    function toggleButton() {

        if (window.scrollY > 500) {

            button.classList.add("show");

        } else {

            button.classList.remove("show");

        }

    }


    window.addEventListener("scroll", toggleButton, { passive: true });


    button.addEventListener("click", () => {

        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });

    });


    toggleButton();
}


/* =========================================================
   SMOOTH SCROLL
========================================================= */

function initSmoothScroll() {

    const links = document.querySelectorAll('a[href^="#"]');

    links.forEach(link => {

        link.addEventListener("click", event => {

            const targetId = link.getAttribute("href");

            if (!targetId || targetId === "#") {
                return;
            }


            const target = document.querySelector(targetId);

            if (!target) {
                return;
            }


            event.preventDefault();


            target.scrollIntoView({
                behavior: "smooth",
                block: "start"
            });

        });

    });

}


/* =========================================================
   FAQ
========================================================= */

function initFAQ() {

    const questions = document.querySelectorAll(".faq-question");


    questions.forEach(question => {

        question.addEventListener("click", () => {

            const item = question.closest(".faq-item");

            if (!item) {
                return;
            }


            const answer = item.querySelector(".faq-answer");

            if (!answer) {
                return;
            }


            const isOpen = item.classList.contains("open");


            document.querySelectorAll(".faq-item.open").forEach(openItem => {

                if (openItem !== item) {

                    openItem.classList.remove("open");

                    const openAnswer = openItem.querySelector(".faq-answer");

                    if (openAnswer) {

                        openAnswer.style.maxHeight = null;

                    }

                }

            });


            if (isOpen) {

                item.classList.remove("open");

                answer.style.maxHeight = null;

            } else {

                item.classList.add("open");

                answer.style.maxHeight = answer.scrollHeight + "px";

            }

        });

    });

}


/* =========================================================
   GALLERY
========================================================= */

function initGallery() {

    const galleryItems = document.querySelectorAll(".gallery-item");


    if (!galleryItems.length) {
        return;
    }


    galleryItems.forEach(item => {

        item.addEventListener("click", () => {

            const image = item.querySelector("img");

            if (!image) {
                return;
            }

            openLightbox(image.src, image.alt);

        });

    });

}


/* =========================================================
   GALLERY LIGHTBOX
========================================================= */

function openLightbox(src, alt = "") {

    let lightbox = document.getElementById("gallery-lightbox");


    if (!lightbox) {

        lightbox = document.createElement("div");

        lightbox.id = "gallery-lightbox";

        lightbox.className = "gallery-lightbox";

        lightbox.innerHTML = `
            <button
                class="lightbox-close"
                aria-label="Close gallery">
                ×
            </button>

            <img
                class="lightbox-image"
                src=""
                alt="">
        `;

        document.body.appendChild(lightbox);


        lightbox.addEventListener("click", event => {

            if (
                event.target === lightbox ||
                event.target.classList.contains("lightbox-close")
            ) {

                closeLightbox();

            }

        });

    }


    const image = lightbox.querySelector(".lightbox-image");


    image.src = src;
    image.alt = alt;


    lightbox.classList.add("show");

    document.body.style.overflow = "hidden";

}


function closeLightbox() {

    const lightbox = document.getElementById("gallery-lightbox");

    if (!lightbox) {
        return;
    }

    lightbox.classList.remove("show");

    document.body.style.overflow = "";
}


/* =========================================================
   ESC KEY
========================================================= */

document.addEventListener("keydown", event => {

    if (event.key === "Escape") {

        closeLightbox();

    }

});


/* =========================================================
   COUNTDOWN
========================================================= */

function initCountdown() {

    const countdown = document.getElementById("countdown");

    if (!countdown) {
        return;
    }


    const targetDate = countdown.dataset.date;


    if (!targetDate) {
        return;
    }


    const target = new Date(targetDate).getTime();


    if (Number.isNaN(target)) {
        return;
    }


    function updateCountdown() {

        const now = Date.now();

        let difference = target - now;


        if (difference < 0) {

            difference = 0;

        }


        const days = Math.floor(difference / (1000 * 60 * 60 * 24));

        const hours = Math.floor(
            (difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)
        );

        const minutes = Math.floor(
            (difference % (1000 * 60 * 60)) / (1000 * 60)
        );

        const seconds = Math.floor(
            (difference % (1000 * 60)) / 1000
        );


        updateElement("countdown-days", days);
        updateElement("countdown-hours", hours);
        updateElement("countdown-minutes", minutes);
        updateElement("countdown-seconds", seconds);

    }


    function updateElement(id, value) {

        const element = document.getElementById(id);

        if (!element) {
            return;
        }

        element.textContent = String(value).padStart(2, "0");

    }


    updateCountdown();


    setInterval(updateCountdown, 1000);

}


/* =========================================================
   CURRENT YEAR
========================================================= */

function updateCurrentYear() {

    const elements = document.querySelectorAll("[data-current-year]");

    const year = new Date().getFullYear();

    elements.forEach(element => {

        element.textContent = year;

    });

}


updateCurrentYear();

