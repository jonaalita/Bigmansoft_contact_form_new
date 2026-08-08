<?php

session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

header('Content-Type: application/json');


// =====================================================
// ALLOW ONLY POST REQUEST
// =====================================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    echo json_encode([
        "status" => "error",
        "message" => "Invalid request."
    ]);

    exit;
}


// =====================================================
// GET FORM VALUES
// =====================================================

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$comments = trim($_POST['comments'] ?? '');
$captcha = trim($_POST['captcha'] ?? '');


// =====================================================
// VALIDATION
// =====================================================

$errors = [];


// =====================================================
// NAME VALIDATION
// =====================================================

if (empty($name)) {

    $errors['name'] = "Please enter your name.";

} elseif (strlen($name) < 3) {

    $errors['name'] = "Name must be at least 3 characters.";

} elseif (strlen($name) > 100) {

    $errors['name'] = "Name must not exceed 100 characters.";

} elseif (!preg_match("/^[a-zA-Z\s.'-]+$/", $name)) {

    $errors['name'] = "Please enter a valid name.";
}


// =====================================================
// EMAIL VALIDATION
// =====================================================

if (empty($email)) {

    $errors['email'] = "Please enter your email.";

} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $errors['email'] = "Please enter a valid email address.";

} elseif (strlen($email) > 150) {

    $errors['email'] = "Email must not exceed 150 characters.";
}


// =====================================================
// COMMENTS VALIDATION
// =====================================================

if (empty($comments)) {

    $errors['comments'] = "Please enter your comments.";

} elseif (strlen($comments) < 10) {

    $errors['comments'] = "Comments must be at least 10 characters.";

} elseif (strlen($comments) > 1000) {

    $errors['comments'] = "Comments must not exceed 1000 characters.";
}


// =====================================================
// CAPTCHA VALIDATION
// =====================================================
if (empty($captcha)) {

    $errors['captcha'] = "Please enter the CAPTCHA.";

} elseif (!isset($_SESSION['captcha'])) {

    $errors['captcha'] = "CAPTCHA expired. Please refresh the CAPTCHA.";

} elseif (trim($captcha) !== trim($_SESSION['captcha'])) {

    $errors['captcha'] = "Incorrect CAPTCHA. Please try again.";
}
// =====================================================
// RETURN VALIDATION ERRORS
// =====================================================

if (!empty($errors)) {

    /*
     * If CAPTCHA validation failed,
     * remove the old CAPTCHA from the session.
     *
     * The JavaScript will call refreshCaptcha()
     * and captcha.php will create a new CAPTCHA.
     */
    if (isset($errors['captcha'])) {

        unset($_SESSION['captcha']);
    }


    echo json_encode([
        "status" => "validation",
        "errors" => $errors
    ]);

    exit;
}


// =====================================================
// CAPTCHA IS CORRECT
// =====================================================

/*
 * Delete CAPTCHA immediately after successful validation.
 *
 * This prevents the same CAPTCHA from being reused.
 */

unset($_SESSION['captcha']);


// =====================================================
// PHPMailer
// =====================================================

$mail = new PHPMailer(true);


try {

    // =================================================
    // SMTP SETTINGS
    // =================================================
    date_default_timezone_set('Asia/Kolkata');

    
    $mail->isSMTP();

    $mail->Host = 'mail.bigmansoft.com';

    $mail->SMTPAuth = true;

    $mail->Username = 'hello@bigmansoft.com';

    /*
     * IMPORTANT:
     * Replace this with your actual SMTP password.
     *
     * Do not expose your real password in public code.
     */
    $mail->Password = 'bgm$@$@2026';

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;

    $mail->Port = 465;


    // =================================================
    // EMAIL SETTINGS
    // =================================================

    $mail->setFrom(
        'hello@bigmansoft.com',
        'BigmanSoft Website'
    );

    $mail->addAddress(
        'hello@bigmansoft.com'
    );

    $mail->addReplyTo(
        $email,
        $name
    );


    // =================================================
    // HTML EMAIL
    // =================================================

    $mail->isHTML(true);

    $mail->Subject = "New Contact Form Submission";


    // =================================================
    // EMAIL BODY
    // =================================================

    
    $mail->Body = '
    <!DOCTYPE html>
    <html>

    <head>
        <meta charset="UTF-8">
    </head>

    <body style="
        font-family: Arial, Helvetica, sans-serif;
        background:#f4f4f4;
        margin:0;
        padding:20px;
    ">

    <table
        width="100%"
        cellpadding="0"
        cellspacing="0"
        style="
            max-width:650px;
            margin:auto;
            background:#ffffff;
            border:1px solid #dddddd;
            border-radius:6px;
        "
    >

        <!-- HEADER -->

        <tr>

            <td style="
                background:#007BFF;
                color:#ffffff;
                padding:20px;
                text-align:center;
            ">

                <h2 style="margin:0;">
                    New Contact Form Submission
                </h2>

            </td>

        </tr>


        <!-- CONTENT -->

        <tr>

            <td style="padding:20px;">

                <p style="margin-top:0;">

                    You have received a new enquiry
                    from the website contact form.

                    The details are below:

                </p>


                <table
                    width="100%"
                    cellpadding="10"
                    cellspacing="0"
                    style="
                        border-collapse:collapse;
                        border:1px solid #dddddd;
                    "
                >

                    <!-- NAME -->

                    <tr style="background:#f8f9fa;">

                        <td
                            width="30%"
                            style="border:1px solid #dddddd;"
                        >

                            <strong>Name</strong>

                        </td>

                        <td style="border:1px solid #dddddd;">

                            ' . htmlspecialchars(
                                $name,
                                ENT_QUOTES,
                                'UTF-8'
                            ) . '

                        </td>

                    </tr>


                    <!-- EMAIL -->

                    <tr>

                        <td style="border:1px solid #dddddd;">

                            <strong>Email</strong>

                        </td>

                        <td style="border:1px solid #dddddd;">

                            <a href="mailto:' .
                            htmlspecialchars(
                                $email,
                                ENT_QUOTES,
                                'UTF-8'
                            ) . '">

                                ' .
                                htmlspecialchars(
                                    $email,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) .
                                '

                            </a>

                        </td>

                    </tr>


                    <!-- COMMENTS -->

                    <tr style="background:#f8f9fa;">

                        <td
                            style="
                                border:1px solid #dddddd;
                                vertical-align:top;
                            "
                        >

                            <strong>Comments</strong>

                        </td>

                        <td style="border:1px solid #dddddd;">

                            ' .
                            nl2br(
                                htmlspecialchars(
                                    $comments,
                                    ENT_QUOTES,
                                    'UTF-8'
                                )
                            ) .
                            '

                        </td>

                    </tr>


                </table>


                <!-- DATE -->

                <p style="margin-top:25px;">

                    <strong>Submitted On:</strong>

                    ' .
                    date("d M Y, h:i A") .
                    '

                </p>


                <hr style="
                    border:none;
                    border-top:1px solid #dddddd;
                ">


                <p style="
                    font-size:12px;
                    color:#777777;
                    margin-bottom:0;
                ">

                    This email was automatically generated
                    from the website contact form.

                    Please do not reply to this email.

                </p>


            </td>

        </tr>


        <!-- FOOTER -->

        <tr>

            <td style="
                background:#f5f5f5;
                text-align:center;
                padding:15px;
                font-size:12px;
                color:#666666;
            ">

                © ' .
                date("Y") .
                ' Bigman Software Solutions.
                All Rights Reserved.

            </td>

        </tr>


    </table>

    </body>

    </html>
    ';


    // =================================================
    // SEND EMAIL
    // =================================================

    $mail->send();


    // =================================================
    // SUCCESS RESPONSE
    // =================================================

    echo json_encode([

        "status" => "success",

        "message" =>
            "Your message has been sent successfully."

    ]);

    exit;


} catch (Exception $e) {


    // =================================================
    // EMAIL ERROR
    // =================================================

    echo json_encode([

        "status" => "error",

        "message" =>
            "Unable to send your message. Please try again."

        // For debugging only:
        // ,"debug" => $mail->ErrorInfo

    ]);

    exit;
}

