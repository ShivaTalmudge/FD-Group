<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer
require_once 'config.php';
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$error = "";

/* =====================
   VALIDATION
   ===================== */

if (!empty($_POST['website_url'])) {
    exit("Spam detected");
}

if (empty($_POST['name']) || !preg_match('/^[a-zA-Z\s]+$/', trim($_POST['name']))) {
    $error .= "Invalid name. ";
}

if (empty($_POST['email']) || !filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL)) {
    $error .= "Invalid email address. ";
}

if (empty($_POST['phone'])) {
    $error .= "Phone number is required. ";
}

if (empty($_POST['message'])) {
    $error .= "Message cannot be empty. ";
}

/* =====================
   PROCESS FORM
===================== */

if ($error === "") {

    // Sanitize inputs
    $name    = htmlspecialchars(trim($_POST['name']));
    $email   = htmlspecialchars(trim($_POST['email']));
    $phone   = htmlspecialchars(trim($_POST['phone']));
    $message = htmlspecialchars(trim($_POST['message']));

    $mail = new PHPMailer(true);

    try {
        /* SMTP CONFIG */
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER; // SMTP email
        $mail->Password   = SMTP_PASS;          // App password
        $mail->SMTPSecure = SMTP_SECURE;
        $mail->Port       = SMTP_PORT;

        /* ADMIN MAIL */
        $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
        $mail->addAddress(CONTACT_RECEIVER_EMAIL); // Client email
        $mail->addReplyTo($email, $name);

        $mail->isHTML(true);
        $mail->Subject = 'New Contact Form Submission';

        $mail->Body = "
        <html>
        <body>
            <table border='1' cellpadding='10' cellspacing='0' width='100%'>
                <tr>
                    <td colspan='2' style='background:#0f172a;color:#fff;font-size:18px;'>
                        <strong>New Inquiry Received</strong>
                    </td>
                </tr>
                <tr><td><strong>Name</strong></td><td>{$name}</td></tr>
                <tr><td><strong>Email</strong></td><td>{$email}</td></tr>
                <tr><td><strong>Phone</strong></td><td>{$phone}</td></tr>
                <tr><td><strong>Message</strong></td><td>{$message}</td></tr>
            </table>
        </body>
        </html>";

        $mail->send();

        /* AUTO-REPLY TO USER */
        $mail->clearAllRecipients();
        $mail->addAddress($email);

        $mail->Subject = 'Thanks for contacting us!';
        $mail->Body = "
        <html>
        <body>
            <p>Hey <strong>{$name}</strong>, 👋</p>
            <p>Thanks for reaching out to us.</p>
            <p>We’ve received your message and our team will get back to you shortly.</p>
            <br>
            <p>Cheers,<br><strong>Team</strong></p>
        </body>
        </html>";

        $mail->send();

        echo "sent";

    } catch (Exception $e) {
        echo "Mailer Error: Message could not be sent. Please try again later.";
    }

} else {
    echo $error;
}
?>
