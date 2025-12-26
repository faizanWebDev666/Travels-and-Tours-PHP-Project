<?php
session_start();

class CSRF {
    // Generate a CSRF token
    public static function generateToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); // 64-character token
        }
        return $_SESSION['csrf_token'];
    }

    // Get the CSRF token
    public static function getToken() {
        return $_SESSION['csrf_token'] ?? self::generateToken();
    }

    // Verify CSRF token
    public static function verifyToken($token) {
        if (!isset($_SESSION['csrf_token']) || !$token) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    // Include token as hidden input in forms
    public static function csrfInput() {
        $token = self::getToken();
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token) . '">';
    }
}
