<?php
require_once 'config/config.php';
// Kung naka-login na, idiretso na sa dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: " . BASE_URL . "dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo defined('APP_NAME') ? APP_NAME : 'Barangay System'; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        /* 🎨 Custom Login Glassmorphism Styles */
        body {
            background-color: #F8F9FA;
            background-image: linear-gradient(135deg, #E6EEF4 0%, #F8F9FA 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(15, 76, 129, 0.08);
            overflow: hidden;
            border: 1px solid #E2E8F0;
        }
        .login-header {
            background-color: #0F4C81;
            background-image: linear-gradient(180deg, #0F4C81 0%, #0A365C 100%);
            padding: 35px 30px;
            text-align: center;
            color: #ffffff;
        }
        .login-body {
            padding: 35px 30px;
        }
        .form-control {
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 0.92rem;
            transition: all 0.2s ease-in-out;
        }
        .form-control:focus {
            border-color: #0F4C81;
            box-shadow: 0 0 0 3px rgba(15, 76, 129, 0.15);
        }
        .btn-login {
            background-color: #0F4C81;
            color: #ffffff;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.2s ease-in-out;
            border: none;
        }
        .btn-login:hover {
            background-color: #0A365C;
            color: #ffffff;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

<div class="login-card mx-3">
    <div class="login-header">
        <i class="fa-solid fa-gavel fa-2x mb-3 text-warning"></i>
        <h4 class="m-0 fw-bold"><?php echo defined('APP_NAME') ? APP_NAME : 'Barangay System'; ?></h4>
        <small class="text-white-50 d-block mt-1">Sign in to access your dashboard management</small>
    </div>
    <div class="login-body">
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger py-2.5 text-center small border-0 mb-4 rounded-3 shadow-sm" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-1"></i>
                <?php
                    if ($_GET['error'] == 'invalid_credentials') echo 'Maling Username o Password.';
                    elseif ($_GET['error'] == 'empty_fields') echo 'Paki-sagutan ang lahat ng fields.';
                    elseif ($_GET['error'] == 'invalid_token') echo 'CSRF Token validation failed.';
                    elseif ($_GET['error'] == 'inactive_account') echo 'Ang iyong account ay hindi aktibo.';
                    else echo 'May naganap na hindi inaasahang error.';
                ?>
            </div>
        <?php endif; ?>

        <form action="config/auth.php" method="POST">
            <?php if (function_exists('generate_csrf_token')): ?>
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
            <?php endif; ?>
            
            <div class="mb-3">
                <label class="form-label text-secondary small fw-bold">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-user"></i></span>
                    <input type="text" name="username" class="form-control border-start-0" placeholder="Ipasok ang username" required autocomplete="off">
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label text-secondary small fw-bold">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-lock"></i></span>
                    <input type="password" name="password" class="form-control border-start-0" placeholder="Ipasok ang password" required>
                </div>
            </div>
            
            <button type="submit" class="btn btn-login w-100 shadow-sm">
                <i class="fa-solid fa-right-to-bracket me-2"></i>Mag-login
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>