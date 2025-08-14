$(document).ready(function () {
    // Initialize form validation
    $(".credit-application-form").validate({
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
            birthday: {
                required: true,
                date: true,
            },
            social_security_number: {
                required: true,
                maxlength: 20,
            },
            address: {
                required: true,
                maxlength: 500,
            },
            rent_or_own: {
                required: true,
            },
            monthly_housing_payment: {
                required: true,
                number: true,
                min: 0,
            },
            residence_duration: {
                required: true,
                maxlength: 100,
            },
            employer_name: {
                required: true,
                maxlength: 255,
            },
            job_title: {
                required: true,
                maxlength: 255,
            },
            employment_duration: {
                required: true,
                maxlength: 100,
            },
            gross_monthly_income: {
                required: true,
                number: true,
                min: 0,
            },
            work_phone_number: {
                required: true,
                maxlength: 20,
            },
            work_address: {
                required: true,
                maxlength: 500,
            },
            additional_income: {
                maxlength: 500,
            },
            applicant_type: {
                required: true,
            },
            driver_license_front: {
                required: true,
                extension: "jpg|jpeg|png|pdf",
                maxsize: 2048,
            },
            driver_license_back: {
                required: true,
                extension: "jpg|jpeg|png|pdf",
                maxsize: 2048,
            },
            insurance_proof: {
                required: true,
                extension: "jpg|jpeg|png|pdf",
                maxsize: 2048,
            },
            credit_card_information: {
                required: true,
                maxlength: 500,
            },
            currently_working_with_nova_pro: {
                required: true,
            },
            employer_address: {
                required: true,
                maxlength: 500,
            },
            employer_phone_number: {
                required: true,
                maxlength: 20,
            },
            signature: {
                required: true,
                startsWith: "data:image/png;base64,",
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
            birthday: {
                required: "Birthday is required.",
                date: "Please enter a valid date.",
            },
            social_security_number: {
                required: "Social security number is required.",
                maxlength:
                    "Social security number cannot exceed 20 characters.",
            },
            address: {
                required: "Address is required.",
                maxlength: "Address cannot exceed 500 characters.",
            },
            rent_or_own: {
                required: "Please specify if you rent or own.",
            },
            monthly_housing_payment: {
                required: "Monthly housing payment is required.",
                number: "Monthly housing payment must be a number.",
                min: "Monthly housing payment must be 0 or greater.",
            },
            residence_duration: {
                required: "Residence duration is required.",
                maxlength: "Residence duration cannot exceed 100 characters.",
            },
            employer_name: {
                required: "Employer name is required.",
                maxlength: "Employer name cannot exceed 255 characters.",
            },
            job_title: {
                required: "Job title is required.",
                maxlength: "Job title cannot exceed 255 characters.",
            },
            employment_duration: {
                required: "Employment duration is required.",
                maxlength: "Employment duration cannot exceed 100 characters.",
            },
            gross_monthly_income: {
                required: "Gross monthly income is required.",
                number: "Gross monthly income must be a number.",
                min: "Gross monthly income must be 0 or greater.",
            },
            work_phone_number: {
                required: "Work phone number is required.",
                maxlength: "Work phone number cannot exceed 20 characters.",
            },
            work_address: {
                required: "Work address is required.",
                maxlength: "Work address cannot exceed 500 characters.",
            },
            additional_income: {
                maxlength: "Additional income cannot exceed 500 characters.",
            },
            applicant_type: {
                required:
                    "Please specify if you are a primary applicant or cosigner.",
            },
            driver_license_front: {
                required: "Driver license front image is required.",
                extension:
                    "Driver license front must be a JPEG, PNG, JPG, or PDF file.",
                maxsize: "Driver license front file size must not exceed 2MB.",
            },
            driver_license_back: {
                required: "Driver license back image is required.",
                extension:
                    "Driver license back must be a JPEG, PNG, JPG, or PDF file.",
                maxsize: "Driver license back file size must not exceed 2MB.",
            },
            insurance_proof: {
                required: "Insurance proof is required.",
                extension:
                    "Insurance proof must be a JPEG, PNG, JPG, or PDF file.",
                maxsize: "Insurance proof file size must not exceed 2MB.",
            },
            credit_card_information: {
                required: "Credit card information is required.",
                maxlength:
                    "Credit card information cannot exceed 500 characters.",
            },
            currently_working_with_nova_pro: {
                required:
                    "Please specify if you are currently working with 021 Auto Leasing.",
            },
            employer_address: {
                required: "Employer address is required.",
                maxlength: "Employer address cannot exceed 500 characters.",
            },
            employer_phone_number: {
                required: "Employer phone number is required.",
                maxlength: "Employer phone number cannot exceed 20 characters.",
            },
            signature: {
                required: "Signature is required.",
                startsWith: "Please provide a valid signature.",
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
            error.insertAfter(element);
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

    // Add custom validation for file extensions
    $.validator.addMethod(
        "extension",
        function (value, element, param) {
            param =
                typeof param === "string"
                    ? param.replace(/,/g, "|")
                    : "png|jpe?g|gif";
            return (
                this.optional(element) ||
                value.match(new RegExp("\\.(" + param + ")$", "i"))
            );
        },
        $.validator.format("Please upload a file with a valid extension ({0}).")
    );

    // Add custom validation for file size (in KB)
    $.validator.addMethod(
        "maxsize",
        function (value, element, param) {
            if (this.optional(element)) {
                return true;
            }
            if (element.files && element.files[0]) {
                var fileSize = element.files[0].size / 1024; // Convert to KB
                return fileSize <= param;
            }
            return true;
        },
        $.validator.format("File size must not exceed {0}KB.")
    );

    // Add custom validation for starts with
    $.validator.addMethod(
        "startsWith",
        function (value, element, param) {
            return this.optional(element) || value.startsWith(param);
        },
        "Please provide a valid value."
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

    // Format SSN as user types
    $("#social_security_number").on("input", function () {
        var value = $(this).val().replace(/\D/g, "");
        if (value.length >= 5) {
            value = value.replace(/(\d{3})(\d{2})(\d{4})/, "$1-$2-$3");
        } else if (value.length >= 3) {
            value = value.replace(/(\d{3})(\d{0,2})/, "$1-$2");
        }
        $(this).val(value);
    });

    // Format currency fields
    $(
        'input[name="monthly_housing_payment"], input[name="gross_monthly_income"]'
    ).on("input", function () {
        var value = $(this)
            .val()
            .replace(/[^\d.]/g, "");
        if (value && !isNaN(value)) {
            $(this).val(parseFloat(value).toFixed(2));
        }
    });

    // Signature Pad Implementation
    var canvas = document.getElementById("signature-pad");
    var ctx = canvas.getContext("2d");
    var isDrawing = false;
    var hasDrawn = false;
    var lastX = 0;
    var lastY = 0;

    // Set canvas size
    function resizeCanvas() {
        var container = canvas.parentElement;
        var rect = container.getBoundingClientRect();
        canvas.width = rect.width - 40; // Full width minus padding
        canvas.height = 300; // Increased height

        // Set canvas style
        canvas.style.width = canvas.width + "px";
        canvas.style.height = canvas.height + "px";

        // Set drawing context properties
        ctx.strokeStyle = "#000000";
        ctx.lineWidth = 2;
        ctx.lineCap = "round";
        ctx.lineJoin = "round";
    }

    // Initialize canvas
    resizeCanvas();
    window.addEventListener("resize", resizeCanvas);

    // Mouse events
    canvas.addEventListener("mousedown", startDrawing);
    canvas.addEventListener("mousemove", draw);
    canvas.addEventListener("mouseup", stopDrawing);
    canvas.addEventListener("mouseout", stopDrawing);

    // Touch events for mobile
    canvas.addEventListener("touchstart", handleTouchStart);
    canvas.addEventListener("touchmove", handleTouchMove);
    canvas.addEventListener("touchend", stopDrawing);

    function startDrawing(e) {
        isDrawing = true;
        hasDrawn = true;
        var pos = getPosition(e);
        lastX = pos.x;
        lastY = pos.y;
    }

    function draw(e) {
        if (!isDrawing) return;

        e.preventDefault();
        var pos = getPosition(e);

        ctx.beginPath();
        ctx.moveTo(lastX, lastY);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();

        lastX = pos.x;
        lastY = pos.y;

        // Update hidden input with base64 data
        updateSignatureData();
    }

    function stopDrawing() {
        isDrawing = false;
    }

    function getPosition(e) {
        var rect = canvas.getBoundingClientRect();
        var x, y;

        if (e.type.includes("touch")) {
            x = e.touches[0].clientX - rect.left;
            y = e.touches[0].clientY - rect.top;
        } else {
            x = e.clientX - rect.left;
            y = e.clientY - rect.top;
        }

        // Scale coordinates to canvas size
        x = x * (canvas.width / rect.width);
        y = y * (canvas.height / rect.height);

        return { x: x, y: y };
    }

    function handleTouchStart(e) {
        e.preventDefault();
        startDrawing(e);
    }

    function handleTouchMove(e) {
        e.preventDefault();
        draw(e);
    }

    // Clear signature
    $("#clear-signature").on("click", function () {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        hasDrawn = false;
        $("#signature").val("");
    });

    // Update signature data
    function updateSignatureData() {
        if (hasDrawn) {
            var dataURL = canvas.toDataURL("image/png");
            $("#signature").val(dataURL);
        }
    }

    // Form validation for signature
    $.validator.addMethod(
        "signatureRequired",
        function (value, element) {
            return hasDrawn && value.length > 0;
        },
        "Please draw your signature in the signature pad."
    );

    // Update the existing validation for signature field
    var validator = $(".credit-application-form").validate();
    validator.settings.rules.signature = {
        required: true,
        startsWith: "data:image/png;base64,",
    };
    validator.settings.messages.signature = {
        required: "Signature is required.",
        startsWith: "Please provide a valid signature.",
    };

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
