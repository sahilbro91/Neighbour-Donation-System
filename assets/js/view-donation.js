document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".js-confirm-delete").forEach(function (button) {
        button.addEventListener("click", function (event) {
            var message = button.getAttribute("data-confirm-message") || "Are you sure?";
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });
});