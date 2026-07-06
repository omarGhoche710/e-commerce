// ===== VALIDATION RULES =====
const validationRules = {
    fname: {
        required: true,
        minLength: 2,
        message: "First name must be at least 2 characters",
    },
    lname: {
        required: true,
        minLength: 2,
        message: "Last name must be at least 2 characters",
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
};

// ===== JQUERY VALIDATION =====
$(document).ready(function () {
    // Add blur validation to all inputs
    $("#fname, #lname, #email, #phone").on("blur", function () {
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
        url: "/checkout/validate-field",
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

// Email validation
function validateEmail(input) {
    const $input = $(input);
    const value = $input.val();
    const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (value.length === 0) {
        $input.removeClass("valid has-error");
        $("#email-err").removeClass("show");
        return;
    }

    if (pattern.test(value)) {
        $input.removeClass("has-error").addClass("valid");
        $("#email-err").removeClass("show");
    } else {
        $input.removeClass("valid").addClass("has-error");
        $("#email-err").addClass("show");
    }
}

// Validate all fields before order
function validateAllFields() {
    let isValid = true;
    const fieldsToValidate = ["fname", "lname", "email", "phone"];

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

// ===== PAYMENT TABS =====
function switchPayTab(id, el) {
    $(".pay-tab").removeClass("active");
    $(".pay-panel").removeClass("active");
    $(el).addClass("active");
    $("#pp-" + id).addClass("active");
}

function walletSelect(el) {
    $(".wallet-opt").removeClass("selected");
    $(el).addClass("selected");
}

// ===== CARD VISUAL =====
function fmtCard(input) {
    let v = input.value.replace(/\D/g, "").substring(0, 16);
    input.value = v.replace(/(.{4})/g, "$1 ").trim();
    let pad = v.padEnd(16, "•");
    $("#cv-num").text(pad.replace(/(.{4})/g, "$1 ").trim());
    const brand =
        v[0] === "4"
            ? "VISA"
            : v[0] === "5" || v[0] === "2"
              ? "MC"
              : v[0] === "3"
                ? "AMEX"
                : "CARD";
    $("#cv-brand").text(brand);
}

function fmtName(input) {
    $("#cv-name").text(input.value.toUpperCase() || "FULL NAME");
}

function fmtExp(input) {
    let v = input.value.replace(/\D/g, "").substring(0, 4);
    if (v.length >= 2) v = v.substring(0, 2) + "/" + v.substring(2);
    input.value = v;
    $("#cv-exp").text(v || "MM/YY");
}

// ===== PLACE ORDER =====
function placeOrder() {
    // Validate all fields first
    if (!validateAllFields()) {
        return;
    }

    const $btn = $("#submitBtn");
    const $spin = $("#submitSpin");
    const $lock = $("#submitLock");

    $btn.addClass("processing");
    $spin.show();
    $lock.hide();

    // Collect form data
    const orderData = {
        first_name: $("#fname").val(),
        last_name: $("#lname").val(),
        email: $("#email").val(),
        phone: $("#phone").val(),
        payment_method: $(".pay-panel.active").data("method"),
        _token: $('meta[name="csrf-token"]').attr("content"),
    };

    // AJAX submit order
    $.ajax({
        url: "/checkout/place-order",
        method: "POST",
        data: orderData,
        success: function (response) {
            $btn.removeClass("processing");
            $spin.hide();
            $lock.show();

            if (response.success) {
                $("#orderRef").text(
                    response.order_number ||
                        "#NV-" + Math.floor(Math.random() * 900000 + 100000),
                );
                $("#successScreen").addClass("show");

                // في نهاية placeOrder بعد success
                if (response.success) {
                    $("#orderRef").text(response.order_number);
                    $("#successScreen").addClass("show");
                }
            } else {
                alert(
                    "Error: " + (response.message || "Failed to place order"),
                );
            }
        },
        error: function (xhr) {
            $btn.removeClass("processing");
            $spin.hide();
            $lock.show();

            alert("Failed to place order. Please try again.");
        },
    });
}
