(function () {
    "use strict";

    const form = document.querySelector(".contact-form");

    if (!form) {
        return;
    }

    const note = form.querySelector(".form-note");
    const requiredFields = form.querySelectorAll("[required]");

    requiredFields.forEach(function (field) {
        field.addEventListener("input", function () {
            field.classList.remove("is-invalid");
            if (note) {
                note.textContent = "";
            }
        });
    });

    form.addEventListener("submit", function (event) {
        event.preventDefault();

        let valid = true;

        requiredFields.forEach(function (field) {
            const hasValue = field.value.trim().length > 0;
            const emailLooksValid = field.type !== "email" || field.checkValidity();

            if (hasValue && emailLooksValid) {
                field.classList.remove("is-invalid");
                return;
            }

            valid = false;
            field.classList.add("is-invalid");
        });

        if (!note) {
            return;
        }

        if (!valid) {
            note.textContent = "Please complete the highlighted fields before sending.";
            return;
        }

        note.textContent = "Thank you. Your message is ready to send once the backend is connected.";
        form.reset();
    });
})();
