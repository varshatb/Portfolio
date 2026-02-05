<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/* Load PHPMailer files */
require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';

/* Allow only POST requests */
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    echo "Invalid request";
    exit;
}

/* Get form data */
$name    = trim($_POST['name']);
$email   = trim($_POST['email']);
$subject = trim($_POST['subject']);
$message = trim($_POST['message']);

/* Validate fields */
if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    echo "All fields are required.";
    exit;
}

$mail = new PHPMailer(true);

try {
    /* SMTP settings */
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'YOUR_GMAIL@gmail.com';      // 🔴 replace
    $mail->Password   = 'YOUR_APP_PASSWORD';         // 🔴 replace (16 chars, no spaces)
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    /* Email headers */
    $mail->setFrom('YOUR_GMAIL@gmail.com', 'Portfolio Contact');
    $mail->addReplyTo($email, $name);
    $mail->addAddress('YOUR_GMAIL@gmail.com');

    /* Email content */
    $mail->isHTML(false);
    $mail->Subject = $subject;
    $mail->Body =
        "Name: $name\n".
        "Email: $email\n\n".
        "Message:\n$message";

    /* Send email */
    $mail->send();
    echo "OK";

} catch (Exception $e) {
    echo "Mailer Error: " . $mail->ErrorInfo;
}

?>
