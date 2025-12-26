<?php

/* ===================== BOOTSTRAP ===================== */
require_once $_SERVER['DOCUMENT_ROOT'] . '/PHP_Project/backend/config/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/PHP_Project/backend/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/PHP_Project/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/* ===================== REQUEST CHECK ===================== */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request");
}

/* ===================== INPUTS ===================== */
$fullname = trim($_POST['fullname'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

$errors = [];

/* ===================== FULL NAME VALIDATION ===================== */
if (empty($fullname)) {
    $errors[] = "Full name is required.";
} elseif (!preg_match("/^[a-zA-Z ]{3,}$/", $fullname)) {
    $errors[] = "Full name must contain only letters and spaces (min 3 characters).";
}

/* ===================== EMAIL VALIDATION ===================== */
if (empty($email)) {
    $errors[] = "Email is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email address.";
}

/* ===================== PASSWORD VALIDATION ===================== */
if (empty($password)) {
    $errors[] = "Password is required.";
} elseif (strlen($password) < 8) {
    $errors[] = "Password must be at least 8 characters long.";
} elseif (!preg_match("/[A-Z]/", $password)) {
    $errors[] = "Password must contain at least one uppercase letter.";
} elseif (!preg_match("/[a-z]/", $password)) {
    $errors[] = "Password must contain at least one lowercase letter.";
} elseif (!preg_match("/[0-9]/", $password)) {
    $errors[] = "Password must contain at least one number.";
} elseif (!preg_match("/[\W]/", $password)) {
    $errors[] = "Password must contain at least one special character.";
}

/* ===================== CONFIRM PASSWORD ===================== */
if ($password !== $confirmPassword) {
    $errors[] = "Passwords do not match.";
}

/* ===================== ERROR HANDLING ===================== */
if (!empty($errors)) {
    foreach ($errors as $error) {
        echo $error . "<br>";
    }
    exit;
}

/* ===================== UUID & TOKEN ===================== */
$uuid = sprintf(
    '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
    mt_rand(0, 0xffff), mt_rand(0, 0xffff),
    mt_rand(0, 0xffff),
    mt_rand(0, 0x0fff) | 0x4000,
    mt_rand(0, 0x3fff) | 0x8000,
    mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
);

$emailToken = bin2hex(random_bytes(32));

/* ===================== PASSWORD HASH ===================== */
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

/* ===================== IMAGE UPLOAD ===================== */
$uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/PHP_Project/backend/uploads/users/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if (!isset($_FILES['image']) || $_FILES['image']['error'] !== 0) {
    die("Image upload error");
}

$imageName = time() . '_' . basename($_FILES['image']['name']);
$imagePath = $uploadDir . $imageName;

if (!move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
    die("Image upload failed");
}

/* ===================== EMAIL FUNCTION ===================== */
function sendVerificationEmail($email, $token)
{
    $mailConfig = require $_SERVER['DOCUMENT_ROOT'] . '/PHP_Project/backend/config/mail.php';

    $verifyLink = BASE_URLf . "/Pages/verify.php?token=$token";

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = $mailConfig['host'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $mailConfig['username'];
        $mail->Password   = $mailConfig['password'];
        $mail->SMTPSecure = 'tls';
        $mail->Port       = $mailConfig['port'];

        $mail->setFrom($mailConfig['username'], 'Your App');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'Verify Your Email';
        $mail->Body = "
            <h3>Email Verification</h3>
            <p>Click the link below to verify your email:</p>
            <a href='{$verifyLink}'>Verify Email</a>
        ";

        $mail->send();
    } catch (Exception $e) {
        die("Email could not be sent: {$mail->ErrorInfo}");
    }
}

/* ===================== DATABASE ===================== */
try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "INSERT INTO users (uuid, fullname, email, password, email_token)
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->execute([$uuid, $fullname, $email, $hashedPassword, $emailToken]);

    $stmt = $pdo->prepare(
        "INSERT INTO user_images (user_uuid, image)
         VALUES (?, ?)"
    );
    $stmt->execute([$uuid, $imageName]);

    $pdo->commit();

    sendVerificationEmail($email, $emailToken);

    echo "✅ Registration successful! Please check your email to verify your account.";

} catch (Exception $e) {
    $pdo->rollBack();
    die("Registration failed: " . $e->getMessage());
}
