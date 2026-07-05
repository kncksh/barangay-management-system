<?php
if (session_status() == PHP_SESSION_NONE) {
    // I-secure ang session cookies
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    session_start();
}

// Helper para i-verify kung naka-login ang user
function check_auth() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: " . BASE_URL . "login.php");
        exit();
    }
}

// Helper para sa Role-Based Access Control
function authorize_roles($allowed_roles = []) {
    check_auth();
    if (!in_array($_SESSION['role_name'], $allowed_roles)) {
        header("Location: " . BASE_URL . "dashboard.php?error=unauthorized");
        exit();
    }
}