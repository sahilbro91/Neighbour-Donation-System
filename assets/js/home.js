document.addEventListener("DOMContentLoaded", function () {
    var faqItems = document.querySelectorAll(".faq-item");

    faqItems.forEach(function (item) {
        var button = item.querySelector(".faq-question");
        var answer = item.querySelector(".faq-answer");

        if (!button || !answer) {
            return;
        }

        if (item.classList.contains("is-open")) {
            answer.style.maxHeight = answer.scrollHeight + "px";
        }

        button.addEventListener("click", function () {
            var isOpen = item.classList.contains("is-open");

            faqItems.forEach(function (currentItem) {
                var currentButton = currentItem.querySelector(".faq-question");
                var currentAnswer = currentItem.querySelector(".faq-answer");

                currentItem.classList.remove("is-open");
                if (currentButton) {
                    currentButton.setAttribute("aria-expanded", "false");
                }
                if (currentAnswer) {
                    currentAnswer.style.maxHeight = "0px";
                }
            });

            if (!isOpen) {
                item.classList.add("is-open");
                button.setAttribute("aria-expanded", "true");
                answer.style.maxHeight = answer.scrollHeight + "px";
            }
        });
    });

    window.addEventListener("resize", function () {
        document.querySelectorAll(".faq-item.is-open .faq-answer").forEach(function (answer) {
            answer.style.maxHeight = answer.scrollHeight + "px";
        });
    });
});