// ===== VALIDATION RULES =====
const validationRules = {
    name: {
        required: true,
        minLength: 2,
        message: "Name must be at least 2 characters",
    },
    email: {
        required: true,
        pattern: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
        message: "Please enter a valid email",
    },
    phone: {
        required: true,
        minLength: 10,
        message: "Please enter a valid phone number",
    },
    subject: {
        required: true,
        minLength: 3,
        message: "Subject must be at least 3 characters",
    },
    message: {
        required: true,
        minLength: 10,
        message: "Message must be at least 10 characters",
    },
};

// ===== JQUERY VALIDATION =====
$(document).ready(function () {
    // Add blur validation to all inputs
    $("#name, #email, #phone, #subject, #message").on("blur", function () {
        validateFieldAjax($(this));
    });
});

// Validate field with AJAX
function validateFieldAjax($input) {
    const fieldId = $input.attr("id");
    const value = $input.val().trim();
    const rule = validationRules[fieldId];

    // Clear previous states
    $input.removeClass("valid has-error");
    $("#" + fieldId + "-err").removeClass("show");

    // Skip if empty
    if (!value) {
        return;
    }

    // Client-side validation first
    if (rule) {
        // Required check
        if (rule.required && !value) {
            showFieldError($input, rule.message);
            return;
        }

        // Min length
        if (rule.minLength && value.length < rule.minLength) {
            showFieldError($input, rule.message);
            return;
        }

        // Pattern check
        if (rule.pattern && !rule.pattern.test(value)) {
            showFieldError($input, rule.message);
            return;
        }
    }

    // AJAX validation
    $.ajax({
        url: "{{ route('contact.validate-field') }}",
        method: "POST",
        data: {
            field: fieldId,
            value: value,
            _token: $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (response) {
            if (response.valid) {
                showFieldSuccess($input);
            } else {
                showFieldError($input, response.message || "Invalid value");
            }
        },
        error: function (xhr) {
            // On AJAX error, just mark as valid to not block user
            showFieldSuccess($input);
        },
    });
}

// Show error on field
function showFieldError($input, message) {
    $input.removeClass("valid").addClass("has-error");
    const errorId = "#" + $input.attr("id") + "-err";
    $(errorId).text(message).addClass("show");
}

// Show success on field
function showFieldSuccess($input) {
    $input.removeClass("has-error").addClass("valid");
    const errorId = "#" + $input.attr("id") + "-err";
    $(errorId).removeClass("show");
}

// Live validation (on input - just removes errors)
function liveValidate(input) {
    const $input = $(input);
    if ($input.val().trim().length > 1) {
        $input.removeClass("has-error");
        $("#" + $input.attr("id") + "-err").removeClass("show");
    }
}

// Validate all fields before submit
function validateAllFields() {
    let isValid = true;
    const fieldsToValidate = ["name", "email", "phone", "subject", "message"];

    fieldsToValidate.forEach(function (fieldId) {
        const $input = $("#" + fieldId);
        const value = $input.val().trim();
        const rule = validationRules[fieldId];

        if (!value) {
            showFieldError($input, rule.message);
            isValid = false;
        } else if (rule.minLength && value.length < rule.minLength) {
            showFieldError($input, rule.message);
            isValid = false;
        } else if (rule.pattern && !rule.pattern.test(value)) {
            showFieldError($input, rule.message);
            isValid = false;
        }
    });

    // Scroll to first error
    if (!isValid) {
        const $firstError = $(".has-error").first();
        if ($firstError.length) {
            $("html, body").animate(
                {
                    scrollTop: $firstError.offset().top - 100,
                },
                500,
            );
            $firstError.focus();
        }
    }

    return isValid;
}

// ===== SUBMIT CONTACT =====
function submitContact() {
    // Validate all fields first
    if (!validateAllFields()) {
        return;
    }

    const $btn = $("#submitBtn");
    const $text = $("#submitText");
    const $spin = $("#submitSpin");

    $btn.addClass("processing").prop("disabled", true);
    $text.text("Sending...");
    $spin.show();

    // Collect form data
    const formData = {
        name: $("#name").val(),
        email: $("#email").val(),
        phone: $("#phone").val(),
        subject: $("#subject").val(),
        message: $("#message").val(),
        _token: $('meta[name="csrf-token"]').attr("content"),
    };

    // AJAX submit
    $.ajax({
        url: "{{ route('contact.submit') }}",
        method: "POST",
        data: formData,
        success: function (response) {
            $btn.removeClass("processing").prop("disabled", false);
            $text.text("Send Message");
            $spin.hide();

            if (response.success) {
                // Reset form
                $("#contactForm")[0].reset();
                $(".form-control").removeClass("valid has-error");

                // Show success modal
                $("#successModal").modal("show");
            } else {
                alert(
                    "Error: " + (response.message || "Failed to send message"),
                );
            }
        },
        error: function (xhr) {
            $btn.removeClass("processing").prop("disabled", false);
            $text.text("Send Message");
            $spin.hide();

            alert("Failed to send message. Please try again.");
        },
    });
}
