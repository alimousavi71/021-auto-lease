$(document).ready(function () {
    // Initialize form validation
    $(".free-quote-request-form").validate({
        rules: {
            first_name: {
                required: true,
                maxlength: 255,
            },
            last_name: {
                required: true,
                maxlength: 255,
            },
            email: {
                required: true,
                email: true,
            },
            phone_number: {
                required: true,
                maxlength: 20,
            },
            zip_code: {
                required: true,
                maxlength: 10,
                pattern: /^\d{5}(-\d{4})?$/,
            },
            know_vehicle: {
                required: true,
            },
            credit_score: {
                required: true,
            },
            working_with_021_auto_leasing: {
                required: true,
            },
            purchase_timeframe: {
                required: true,
            },
            trading_current_vehicle: {
                required: true,
            },
            additional_information: {
                maxlength: 65535,
            },
            car_id: {
                // Optional field, no validation needed
            },
            captcha: {
                required: true,
                minlength: 4,
                maxlength: 8,
            },
        },
        messages: {
            first_name: {
                required: "First name is required.",
                maxlength: "First name cannot exceed 255 characters.",
            },
            last_name: {
                required: "Last name is required.",
                maxlength: "Last name cannot exceed 255 characters.",
            },
            email: {
                required: "Email is required.",
                email: "Please enter a valid email address.",
            },
            phone_number: {
                required: "Phone number is required.",
                maxlength: "Phone number cannot exceed 20 characters.",
            },
            zip_code: {
                required: "Zip code is required.",
                maxlength: "Zip code cannot exceed 10 characters.",
                pattern:
                    "Please enter a valid zip code (e.g., 12345 or 12345-6789).",
            },
            know_vehicle: {
                required: "Please specify if you know which vehicle you want.",
            },
            credit_score: {
                required: "Please select your credit score range.",
            },
            working_with_021_auto_leasing: {
                required:
                    "Please specify if you are currently working with 021 Auto Leasing.",
            },
            purchase_timeframe: {
                required: "Please select your purchase timeframe.",
            },
            trading_current_vehicle: {
                required:
                    "Please specify if you are trading in your current vehicle.",
            },
            additional_information: {
                maxlength:
                    "Additional information cannot exceed 65,535 characters.",
            },
            captcha: {
                required: "Please enter the CAPTCHA code.",
                minlength: "CAPTCHA code must be at least 4 characters.",
                maxlength: "CAPTCHA code cannot exceed 8 characters.",
            },
        },
        errorElement: "span",
        errorClass: "error-message",
        highlight: function (element) {
            $(element).addClass("error-field");
        },
        unhighlight: function (element) {
            $(element).removeClass("error-field");
        },
        errorPlacement: function (error, element) {
            // Special handling for radio button groups
            if (element.attr("type") === "radio") {
                error.insertAfter(element.closest(".radio-group"));
            } else {
                error.insertAfter(element);
            }
        },
        submitHandler: function (form) {
            // Show loading state
            var submitBtn = $(form).find('button[type="submit"]');
            var originalText = submitBtn.text();
            submitBtn.prop("disabled", true).text("Submitting...");

            // Submit the form
            form.submit();
        },
    });

    // Add custom validation for zip code pattern
    $.validator.addMethod(
        "pattern",
        function (value, element, param) {
            return this.optional(element) || value.match(param);
        },
        "Please enter a valid value."
    );

    // Format phone numbers as user types
    $('input[type="tel"]').on("input", function () {
        var value = $(this).val().replace(/\D/g, "");
        if (value.length >= 6) {
            value = value.replace(/(\d{3})(\d{3})(\d{4})/, "($1) $2-$3");
        } else if (value.length >= 3) {
            value = value.replace(/(\d{3})(\d{0,3})/, "($1) $2");
        }
        $(this).val(value);
    });

    // Format zip code as user types
    $("#zip_code").on("input", function () {
        var value = $(this).val().replace(/\D/g, "");
        if (value.length >= 5) {
            if (value.length >= 9) {
                value = value.replace(/(\d{5})(\d{4})/, "$1-$2");
            } else {
                value = value.substring(0, 5);
            }
        }
        $(this).val(value);
    });

    // Handle radio button validation
    $('input[type="radio"]').on("change", function () {
        var name = $(this).attr("name");
        var $group = $('input[name="' + name + '"]');
        var $error = $group.closest(".form-group").find(".error-message");

        if ($group.filter(":checked").length > 0) {
            $error.remove();
            $group.removeClass("error-field");
        }
    });

    // Handle select validation
    $("select").on("change", function () {
        var $field = $(this);
        var $error = $field.siblings(".error-message");

        if ($field.val() && $field.val() !== "") {
            $error.remove();
            $field.removeClass("error-field");
        }
    });

    // Handle textarea validation
    $("textarea").on("input", function () {
        var $field = $(this);
        var $error = $field.siblings(".error-message");

        if ($field.val().length <= 65535) {
            $error.remove();
            $field.removeClass("error-field");
        }
    });

    // Real-time validation for required fields
    $("input[required], select[required]").on("blur", function () {
        var $field = $(this);
        var $error = $field.siblings(".error-message");

        if ($field.val() && $field.val().trim() !== "") {
            $error.remove();
            $field.removeClass("error-field");
        }
    });

    // Email validation on blur
    $("#email").on("blur", function () {
        var $field = $(this);
        var email = $field.val();
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (email && !emailRegex.test(email)) {
            if (!$field.siblings(".error-message").length) {
                $field.after(
                    '<span class="error-message">Please enter a valid email address.</span>'
                );
            }
            $field.addClass("error-field");
        } else if (email && emailRegex.test(email)) {
            $field.siblings(".error-message").remove();
            $field.removeClass("error-field");
        }
    });

    // Character counter for additional information
    $("#additional_information").on("input", function () {
        var $field = $(this);
        var maxLength = 65535;
        var currentLength = $field.val().length;
        var $counter = $field.siblings(".char-counter");

        if ($counter.length === 0) {
            $field.after('<small class="char-counter text-muted"></small>');
            $counter = $field.siblings(".char-counter");
        }

        $counter.text(currentLength + " / " + maxLength + " characters");

        if (currentLength > maxLength) {
            $counter.addClass("text-danger").removeClass("text-muted");
        } else {
            $counter.removeClass("text-danger").addClass("text-muted");
        }
    });

    // Form submission prevention if validation fails
    $(".free-quote-request-form").on("submit", function (e) {
        if (!$(this).valid()) {
            e.preventDefault();

            // Scroll to first error
            var $firstError = $(this).find(".error-message").first();
            if ($firstError.length) {
                $("html, body").animate(
                    {
                        scrollTop: $firstError.offset().top - 100,
                    },
                    500
                );
            }

            return false;
        }
    });

    // Reset form validation on page load
    $(".free-quote-request-form")[0].reset();
    $(".error-message").remove();
    $(".error-field").removeClass("error-field");

    // Success message auto-hide
    $(".alert-success").delay(5000).fadeOut();

    // Error message auto-hide
    $(".alert-danger").delay(8000).fadeOut();

    // Focus on first field when page loads
    $(".free-quote-request-form input:first").focus();

    // CAPTCHA refresh functionality
    window.refreshCaptcha = function () {
        $.ajax({
            type: "GET",
            url: "/refresh-captcha",
            success: function (data) {
                $(".captcha-image").html(data.captcha_img);
                $("#captcha").val("").focus();
            },
            error: function () {
                alert("Error refreshing CAPTCHA. Please try again.");
            },
        });
    };

    // Refresh CAPTCHA on button click
    $(".refresh-captcha").on("click", function () {
        refreshCaptcha();
    });
});
