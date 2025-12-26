<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require $_SERVER['DOCUMENT_ROOT'] . '/PHP_Project/backend/mail/PHPMailer/Exception.php';
require $_SERVER['DOCUMENT_ROOT'] . '/PHP_Project/backend/mail/PHPMailer/PHPMailer.php';
require $_SERVER['DOCUMENT_ROOT'] . '/PHP_Project/backend/mail/PHPMailer/SMTP.php';
require $_SERVER['DOCUMENT_ROOT'] . '/PHP_Project/backend/config/config.php';

$mailConfig = require $_SERVER['DOCUMENT_ROOT'] . '/PHP_Project/backend/config/mail.php';

function sendVerificationEmail($email, $token, $mailConfig)
{
$verifyLink = BASE_URLf . "/verify/$token";

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = $mailConfig['host'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $mailConfig['username'];
        $mail->Password   = $mailConfig['password'];
        $mail->SMTPSecure = 'tls';
        $mail->Port       = $mailConfig['port'];
        $mail->setFrom($mailConfig['username'], 'Karwan Travlers');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Verify Your Email';
        $mail->Body = "
            <h3>Email Verification</h3>
            <p>Click the link below to verify your email:</p>
            <a href='$verifyLink'>Verify Email</a>
        ";

        $mail->send();
    } catch (Exception $e) {
        die("Email error: {$mail->ErrorInfo}");
    }
}
