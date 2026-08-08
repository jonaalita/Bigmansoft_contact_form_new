
$(document).ready(function () {

    // =====================================================
    // FORM SUBMIT
    // =====================================================

    $("#contactForm").on("submit", function (e) {

        e.preventDefault();

        // Clear previous errors
        $(".field-error").html("");

        $("#responseMessage")
            .hide()
            .removeClass("success error");


        // =================================================
        // GET VALUES
        // =================================================

        var name = $("#name").val().trim();
        var email = $("#email").val().trim();
        var comments = $("#comments").val().trim();
        var captcha = $("#captcha").val().trim();

        var valid = true;


        // =================================================
        // NAME VALIDATION
        // =================================================

        if (name === "") {

            $("#nameError").html("Please enter your name.");
            valid = false;

        } else if (name.length < 3) {

            $("#nameError")
                .html("Name must be at least 3 characters.");

            valid = false;

        } else if (!/^[a-zA-Z\s.'-]+$/.test(name)) {

            $("#nameError")
                .html("Please enter a valid name.");

            valid = false;
        }


        // =================================================
        // EMAIL VALIDATION
        // =================================================

        var emailPattern =
            /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

        if (email === "") {

            $("#emailError")
                .html("Please enter your email.");

            valid = false;

        } else if (!emailPattern.test(email)) {

            $("#emailError")
                .html("Please enter a valid email address.");

            valid = false;
        }


        // =================================================
        // COMMENTS VALIDATION
        // =================================================

        if (comments === "") {

            $("#commentsError")
                .html("Please enter your comments.");

            valid = false;

        } else if (comments.length < 10) {

            $("#commentsError")
                .html("Comments must be at least 10 characters.");

            valid = false;
        }


        // =================================================
        // CAPTCHA VALIDATION
        // =================================================
        // IMPORTANT:
        // Do NOT check CAPTCHA length here.
        // PHP will check whether CAPTCHA is correct.

        if (captcha === "") {

            $("#captchaError")
                .html("Please enter the CAPTCHA.");

            valid = false;
        }


        // =================================================
        // STOP IF FRONT-END VALIDATION FAILED
        // =================================================

        if (!valid) {
            return false;
        }


        // =================================================
        // DISABLE SEND BUTTON
        // =================================================

        $("#submitBtn")
            .prop("disabled", true)
            .text("Sending...");


        // =================================================
        // AJAX
        // =================================================

        $.ajax({

            url: "send-mail.php",

            type: "POST",

            data: $(this).serialize(),

            dataType: "json",


            // =================================================
            // SUCCESS
            // =================================================

            success: function (response) {

                // Clear old errors
                $(".field-error").html("");

                $("#responseMessage")
                    .hide()
                    .removeClass("success error");


                // =================================================
                // PHP VALIDATION ERROR
                // =================================================

                if (response.status === "validation") {

                    // Name
                    if (response.errors.name) {

                        $("#nameError")
                            .html(response.errors.name);
                    }


                    // Email
                    if (response.errors.email) {

                        $("#emailError")
                            .html(response.errors.email);
                    }


                    // Comments
                    if (response.errors.comments) {

                        $("#commentsError")
                            .html(response.errors.comments);
                    }


                    // CAPTCHA
                    if (response.errors.captcha) {

                        /*
                         * First generate a new CAPTCHA.
                         * This also clears the CAPTCHA input.
                         */
                        refreshCaptcha();


                        /*
                         * Show the CAPTCHA error AFTER
                         * refreshCaptcha(), because refreshCaptcha()
                         * should not remove the error message.
                         */
                        $("#captchaError")
                            .html(response.errors.captcha);
                    }

                    return;
                }


                // =================================================
                // SUCCESS
                // =================================================

                if (response.status === "success") {

                    $("#responseMessage")
                        .addClass("success")
                        .html(response.message)
                        .fadeIn();


                    // Reset form
                    $("#contactForm")[0].reset();


                    // Generate completely new CAPTCHA
                    refreshCaptcha();


                    // Hide success message after 5 seconds
                    setTimeout(function () {

                        $("#responseMessage")
                            .fadeOut();

                    }, 5000);


                    return;
                }


                // =================================================
                // GENERAL ERROR
                // =================================================

                if (response.status === "error") {

                    $("#responseMessage")
                        .addClass("error")
                        .html(response.message)
                        .fadeIn();


                    setTimeout(function () {

                        $("#responseMessage")
                            .fadeOut();

                    }, 5000);
                }

            },


            // =================================================
            // AJAX ERROR
            // =================================================

            error: function (xhr, status, error) {

                $("#responseMessage")
                    .removeClass("success")
                    .addClass("error")
                    .html("Something went wrong. Please try again.")
                    .fadeIn();


                setTimeout(function () {

                    $("#responseMessage")
                        .fadeOut();

                }, 5000);


                console.log("AJAX Error:", error);
                console.log(xhr.responseText);
            },


            // =================================================
            // COMPLETE
            // =================================================

            complete: function () {

                $("#submitBtn")
                    .prop("disabled", false)
                    .text("Send");
            }

        });

    });


    // =====================================================
    // REFRESH CAPTCHA
    // =====================================================

    window.refreshCaptcha = function () {

        $("#captchaImage").attr(
            "src",
            "captcha.php?t=" + new Date().getTime()
        );

        // Clear CAPTCHA input
        $("#captcha").val("");

        /*
         * IMPORTANT:
         * Do NOT clear #captchaError here.
         *
         * Otherwise the error message disappears
         * immediately after refreshCaptcha().
         */
    };


    // =====================================================
    // CAPTCHA LIVE VALIDATION
    // =====================================================

    $("#captcha").on("input", function () {

        var value = $(this).val().trim();

        if (value !== "") {

            $("#captchaError").html("");
        }
    });


    // =====================================================
    // NAME LIVE VALIDATION
    // =====================================================

    $("#name").on("input", function () {

        var value = $(this).val().trim();

        if (value === "") {

            $("#nameError")
                .html("Please enter your name.");

        } else if (value.length < 3) {

            $("#nameError")
                .html("Name must be at least 3 characters.");

        } else if (!/^[a-zA-Z\s.'-]+$/.test(value)) {

            $("#nameError")
                .html("Please enter a valid name.");

        } else {

            $("#nameError").html("");
        }
    });


    // =====================================================
    // EMAIL LIVE VALIDATION
    // =====================================================

    $("#email").on("input", function () {

        var value = $(this).val().trim();

        var emailPattern =
            /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

        if (value === "") {

            $("#emailError")
                .html("Please enter your email.");

        } else if (!emailPattern.test(value)) {

            $("#emailError")
                .html("Please enter a valid email address.");

        } else {

            $("#emailError").html("");
        }
    });


    // =====================================================
    // COMMENTS LIVE VALIDATION
    // =====================================================

    $("#comments").on("input", function () {

        var value = $(this).val().trim();

        if (value === "") {

            $("#commentsError")
                .html("Please enter your comments.");

        } else if (value.length < 10) {

            $("#commentsError")
                .html("Comments must be at least 10 characters.");

        } else {

            $("#commentsError").html("");
        }
    });

});


