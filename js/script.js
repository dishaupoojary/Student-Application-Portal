
document.addEventListener("DOMContentLoaded", function () {

    // ==================================
    // 1. GET FORM ELEMENTS
    // ==================================

    const applicationForm =
        document.getElementById("applicationForm");

    const messageField =
        document.getElementById("message");

    const charCount =
        document.getElementById("charCount");

    const formStatus =
        document.getElementById("formStatus");

    const interestError =
        document.getElementById("interestError");

    const dobField =
        document.getElementById("dob");

    const interestBoxes = document.querySelectorAll(
        'input[name="interests[]"]'
    );


    // ==================================
    // 2. SET MAXIMUM DATE OF BIRTH
    // ==================================

    if (dobField) {

        const today = new Date();

        const year = today.getFullYear();
        const month = String(today.getMonth() + 1).padStart(2, "0");
        const day = String(today.getDate()).padStart(2, "0");

        dobField.max = `${year}-${month}-${day}`;

    }


    // ==================================
    // 3. FORM SUBMISSION VALIDATION
    // ==================================

    if (applicationForm) {

        applicationForm.addEventListener("submit", function (event) {

            formStatus.textContent = "";
            formStatus.classList.remove("success");

            // Check text fields for empty spaces

            const requiredFields = [
                document.getElementById("fullName"),
                document.getElementById("email"),
                document.getElementById("college")
            ];

            for (const field of requiredFields) {

                if (!field.value.trim()) {

                    event.preventDefault();

                    field.classList.add("field-invalid");

                    formStatus.textContent =
                        "Please complete all required information.";

                    field.focus();

                    return;

                }

                field.classList.remove("field-invalid");

            }

            // Validate at least one interest

            const selectedInterests = Array.from(
                interestBoxes
            ).some(function (checkbox) {
                return checkbox.checked;
            });

            if (!selectedInterests) {

                event.preventDefault();

                interestError.textContent =
                    "Please select at least one area of interest.";

                interestBoxes[0].focus();

                return;

            }

            interestError.textContent = "";

            // If all custom checks pass, allow the normal
            // POST submission to process.php.

            formStatus.textContent =
                "Your details look good. Submitting application...";

            formStatus.classList.add("success");

        });

    }


    // ==================================
    // 4. CLEAR VALIDATION ERRORS
    // ==================================

    document.querySelectorAll(
        "#applicationForm input, #applicationForm select, #applicationForm textarea"
    ).forEach(function (field) {

        field.addEventListener("input", function () {
            field.classList.remove("field-invalid");
        });

        field.addEventListener("change", function () {
            field.classList.remove("field-invalid");
        });

    });

    interestBoxes.forEach(function (checkbox) {

        checkbox.addEventListener("change", function () {

            if (Array.from(interestBoxes).some(function (item) {
                return item.checked;
            })) {

                interestError.textContent = "";

            }

        });

    });


    // ==================================
    // 5. JQUERY INTERACTIONS
    // ==================================

    if (window.jQuery) {

        $(function () {

            // Animate form section headings

            $(".form-section-title").each(function (index) {

                $(this)
                    .css("opacity", 0)
                    .delay(index * 100)
                    .animate({
                        opacity: 1
                    }, 350);

            });


            // Live character counter

            $("#message").on("input", function () {

                const currentLength = $(this).val().length;

                $("#charCount").text(currentLength);

                if (currentLength >= 450) {

                    $(".character-count").addClass("limit-warning");

                } else {

                    $(".character-count").removeClass("limit-warning");

                }

            });


            // Update selected interests count

            $('input[name="interests[]"]').on("change", function () {

                const selectedCount =
                    $('input[name="interests[]"]:checked').length;

                const label = selectedCount === 1
                    ? " interest selected"
                    : " interests selected";

                $("#interestCount").text(
                    selectedCount + label
                );

            });


            // Animate selected interest cards

            $(".interest-option").on("change", "input", function () {

                $(this).closest(".interest-option")
                    .stop(true)
                    .animate({
                        opacity: 0.7
                    }, 80)
                    .animate({
                        opacity: 1
                    }, 180);

            });


            // Reset form feedback

            $("#applicationForm").on("reset", function () {

                setTimeout(function () {

                    $("#charCount").text("0");

                    $("#interestCount").text(
                        "0 interests selected"
                    );

                    $("#interestError").text("");

                    $("#formStatus")
                        .text("")
                        .removeClass("success");

                    $(".character-count").removeClass(
                        "limit-warning"
                    );

                    $(".field-invalid").removeClass(
                        "field-invalid"
                    );

                }, 0);

            });

        });

    }

});
