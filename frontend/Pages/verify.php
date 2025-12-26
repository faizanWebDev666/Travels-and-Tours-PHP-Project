<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/PHP_Project/backend/config/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/PHP_Project/backend/config/db.php';

$token = $_GET['token'] ?? '';

if (empty($token)) {
    die("Invalid token");
}

$stmt = $pdo->prepare(
    "SELECT id FROM users WHERE email_token = ? AND email_verified = 0"
);
$stmt->execute([$token]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Invalid or expired token");
}

$stmt = $pdo->prepare(
    "UPDATE users SET email_verified = 1, email_token = NULL WHERE id = ?"
);
$stmt->execute([$user['id']]);

echo "✅ Email verified successfully";
