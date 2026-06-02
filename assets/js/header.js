document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".site-header").forEach(function (header) {
        var toggle = header.querySelector(".site-menu-toggle");
        var panel = header.querySelector(".site-menu-panel");

        if (!toggle || !panel) {
            return;
        }

        toggle.addEventListener("click", function () {
            var isOpen = header.classList.toggle("menu-open");
            toggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
        });

        header.querySelectorAll(".site-nav-links a, .site-nav-actions a").forEach(function (link) {
            link.addEventListener("click", function () {
                header.classList.remove("menu-open");
                toggle.setAttribute("aria-expanded", "false");
            });
        });
    });
});