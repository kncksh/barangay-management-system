<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $token = $_POST['csrf_token'] ?? '';

    if (!validate_csrf_token($token)) {
        header("Location: " . BASE_URL . "login.php?error=invalid_token");
        exit();
    }

    if (empty($username) || empty($password)) {
        header("Location: " . BASE_URL . "login.php?error=empty_fields");
        exit();
    }

    // Hanapin ang user kasama ang kaniyang kaukulang role gamit ang JOIN
    $stmt = $pdo->prepare("SELECT u.*, r.role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.username = ? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user->password)) {
        if ($user->status !== 'active') {
            header("Location: " . BASE_URL . "login.php?error=inactive_account");
            exit();
        }

        // Itala ang Session Variables
        $_SESSION['user_id'] = $user->id;
        $_SESSION['username'] = $user->username;
        $_SESSION['full_name'] = $user->first_name . ' ' . $user->last_name;
        $_SESSION['role_name'] = $user->role_name;

        // Isulat sa Audit Log
        log_action($pdo, $user->id, 'Login', 'User successfully logged into the system.');

        header("Location: " . BASE_URL . "dashboard.php");
        exit();
    } else {
        header("Location: " . BASE_URL . "login.php?error=invalid_credentials");
        exit();
    }
} else {
    header("Location: " . BASE_URL . "login.php");
    exit();
}
?>