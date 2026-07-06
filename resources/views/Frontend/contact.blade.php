@extends('Frontend.master')
@section('title', 'Contact Us')

@section('css')
    <link rel="stylesheet" href="{{ asset('styles/contact-us.css') }}">
@endsection

@section('content')
    <div class="contact_page">
        <div class="container">

            <!-- Contact Info Section -->
            <div class="contact_info">
                <div class="row">
                    @if ($generalSettings->site_phone)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="contact_info_item">
                                <div class="contact_info_icon">
                                    <i class="fa fa-phone"></i>
                                </div>
                                <div class="contact_info_title">Phone</div>
                                <div class="contact_info_text">{{ $generalSettings->site_phone }}</div>
                            </div>
                        </div>
                    @endif

                    @if ($generalSettings->site_email)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="contact_info_item">
                                <div class="contact_info_icon">
                                    <i class="fa fa-envelope"></i>
                                </div>
                                <div class="contact_info_title">Email</div>
                                <div class="contact_info_text">{{ $generalSettings->site_email }}</div>
                            </div>
                        </div>
                    @endif

                    @if ($generalSettings->site_address)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="contact_info_item">
                                <div class="contact_info_icon">
                                    <i class="fa fa-map-marker"></i>
                                </div>
                                <div class="contact_info_title">Address</div>
                                <div class="contact_info_text">{{ $generalSettings->site_address }}</div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Contact Form Section -->
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="contact_form">
                        <h2 class="contact_form_title">Get in Touch</h2>
                        <p class="contact_form_subtitle">Feel free to drop us a message. We'll get back to you as soon as
                            possible!</p>

                        <form id="contactForm">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Your Name *</label>
                                        <input type="text" class="input_field" id="name" name="name"
                                            placeholder="Enter your name" oninput="liveValidate(this)">
                                        <div class="err-msg" id="name-err"></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Your Email *</label>
                                        <input type="email" class="input_field" id="email" name="email"
                                            placeholder="Enter your email" oninput="liveValidate(this)">
                                        <div class="err-msg" id="email-err"></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Phone Number *</label>
                                        <input type="text" class="input_field" id="phone" name="phone"
                                            placeholder="Enter your phone" oninput="liveValidate(this)">
                                        <div class="err-msg" id="phone-err"></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Subject *</label>
                                        <input type="text" class="input_field" id="subject" name="subject"
                                            placeholder="Enter subject" oninput="liveValidate(this)">
                                        <div class="err-msg" id="subject-err"></div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label">Your Message *</label>
                                        <textarea class="text_field" id="message" name="message"
                                            placeholder="Write your message here..."
                                            oninput="liveValidate(this)"></textarea>
                                        <div class="err-msg" id="message-err"></div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <button type="button" class="contact_submit_button" id="submitBtn"
                                        onclick="submitContact()">
                                        <span id="submitText">Send Message</span>
                                        <span id="submitSpin" class="spinner-border spinner-border-sm ml-2"
                                            style="display:none;"></span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body text-center p-5">
                    <div class="success-icon">
                        <i class="fa fa-check"></i>
                    </div>
                    <h3 class="mb-3">Thank You!</h3>
                    <p class="mb-4">Your message has been sent successfully. We'll get back to you soon.</p>
                    <button type="button" class="btn btn-primary px-4" data-dismiss="modal">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        // Validation Rules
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
                message: "Please enter a valid phone number (at least 10 digits)",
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
            }
        };

        $(document).ready(function () {
            $("#name, #email, #phone, #subject, #message").on("blur", function () {
                validateFieldAjax($(this));
            });
        });

        function validateFieldAjax($input) {
            const fieldId = $input.attr("id");
            const value = $input.val().trim();
            const rule = validationRules[fieldId];

            $input.removeClass("valid has-error");
            $("#" + fieldId + "-err").removeClass("show");

            if (!value) return;

            if (rule) {
                if (rule.required && !value) {
                    showFieldError($input, rule.message);
                    return;
                }
                if (rule.minLength && value.length < rule.minLength) {
                    showFieldError($input, rule.message);
                    return;
                }
                if (rule.pattern && !rule.pattern.test(value)) {
                    showFieldError($input, rule.message);
                    return;
                }
            }

            $.ajax({
                url: "{{ route('contact.validate-field') }}",
                method: "POST",
                data: {
                    field: fieldId,
                    value: value,
                    _token: "{{ csrf_token() }}"
                },
                success: function (response) {
                    if (response.valid) {
                        showFieldSuccess($input);
                    } else {
                        showFieldError($input, response.message || "Invalid value");
                    }
                },
                error: function (xhr) {
                    showFieldSuccess($input);
                },
            });
        }

        function showFieldError($input, message) {
            $input.removeClass("valid").addClass("has-error");
            $("#" + $input.attr("id") + "-err").text(message).addClass("show");
        }

        function showFieldSuccess($input) {
            $input.removeClass("has-error").addClass("valid");
            $("#" + $input.attr("id") + "-err").removeClass("show");
        }

        function liveValidate(input) {
            const $input = $(input);
            if ($input.val().trim().length > 1) {
                $input.removeClass("has-error");
                $("#" + $input.attr("id") + "-err").removeClass("show");
            }
        }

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

            if (!isValid) {
                const $firstError = $(".has-error").first();
                if ($firstError.length) {
                    $("html, body").animate({
                        scrollTop: $firstError.offset().top - 100,
                    }, 500);
                    $firstError.focus();
                }
            }

            return isValid;
        }

        function submitContact() {
            if (!validateAllFields()) return;

            const $btn = $("#submitBtn");
            const $text = $("#submitText");
            const $spin = $("#submitSpin");

            $btn.addClass("processing").prop('disabled', true);
            $text.text("Sending...");
            $spin.show();

            $.ajax({
                url: "{{ route('contact.submit') }}",
                method: "POST",
                data: {
                    name: $("#name").val(),
                    email: $("#email").val(),
                    phone: $("#phone").val(),
                    subject: $("#subject").val(),
                    message: $("#message").val(),
                    _token: "{{ csrf_token() }}"
                },
                success: function (response) {
                    $btn.removeClass("processing").prop('disabled', false);
                    $text.text("Send Message");
                    $spin.hide();

                    if (response.success) {
                        $("#contactForm")[0].reset();
                        $(".input_field, .text_field").removeClass("valid has-error");
                        $("#successModal").modal('show');
                    }
                },
                error: function (xhr) {
                    $btn.removeClass("processing").prop('disabled', false);
                    $text.text("Send Message");
                    $spin.hide();
                    alert("Failed to send message. Please try again.");
                },
            });
        }
    </script>
@endsection
