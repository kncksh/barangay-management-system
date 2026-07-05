<?php 
require_once '../../includes/header.php'; 
check_auth(); 
require_once '../../includes/sidebar.php';
require_once '../../includes/navbar.php';
require_once '../../config/database.php';

$status_msg = '';
$error_msg = '';

// --- 1. DATA ENGINE: LOAD CURRENT SETTINGS ---
try {
    $stmt = $pdo->query("SELECT * FROM system_settings LIMIT 1");
    $settings = $stmt->fetch();
} catch (PDOException $e) {
    $settings = false;
}

// --- 2. BACKEND ENGINE: UPDATE BARANGAY PROFILE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $b_name = trim($_POST['barangay_name']);
    $mun    = trim($_POST['municipality']);
    $prov   = trim($_POST['province']);
    $cont   = trim($_POST['contact_number']);
    $email  = trim($_POST['email_address']);

    if (empty($b_name) || empty($mun) || empty($prov)) {
        $error_msg = "Barangay Name, Municipality, and Province are required fields.";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE system_settings SET barangay_name = ?, municipality = ?, province = ?, contact_number = ?, email_address = ? WHERE id = ?");
            $stmt->execute([$b_name, $mun, $prov, $cont, $email, $settings->id]);
            $status_msg = "Barangay official profile updated successfully!";
            
            // Re-fetch updated data
            $stmt = $pdo->query("SELECT * FROM system_settings LIMIT 1");
            $settings = $stmt->fetch();
        } catch (PDOException $e) {
            $error_msg = "Profile Save Error: " . $e->getMessage();
        }
    }
}

// --- 3. BACKEND ENGINE: CHANGE PASSWORD ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_pass = $_POST['current_password'];
    $new_pass     = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];
    $user_id      = $_SESSION['user_id'];

    if (empty($current_pass) || empty($new_pass) || empty($confirm_pass)) {
        $error_msg = "All security password fields are highly required.";
    } elseif ($new_pass !== $confirm_pass) {
        $error_msg = "New password confirmation layout mismatch.";
    } else {
        try {
            // Kuhanin ang kasalukuyang password hash ng user
            $u_stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
            $u_stmt->execute([$user_id]);
            $user_password = $u_stmt->fetchColumn();

            // I-verify kung tama ang lumang password (Gumagamit ka ba ng password_verify o plain-text? Inirerekomenda ang password_verify)
            if (password_verify($current_pass, $user_password) || $current_pass === $user_password) {
                // I-hash ang bagong password para ligtas
                $hashed_new_pass = password_hash($new_pass, PASSWORD_BCRYPT);
                
                $up_stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $up_stmt->execute([$hashed_new_pass, $user_id]);
                $status_msg = "Account security clearance updated! Password modified successfully.";
            } else {
                $error_msg = "The current password credentials you supplied are incorrect.";
            }
        } catch (PDOException $e) {
            $error_msg = "Security Mod Error: " . $e->getMessage();
        }
    }
}
?>

<div class="content-body">
    <div class="container-fluid">
        
        <div class="mb-4">
            <h4 class="fw-bold text-dark m-0">System Control & Settings</h4>
            <small class="text-muted">Configure organizational metadata properties and maintain active operator security keys.</small>
        </div>

        <?php if (!empty($status_msg)): ?>
            <div class="alert alert-success border-0 shadow-sm py-2.5 mb-4 rounded-3 small">
                <i class="fa-solid fa-circle-check me-1"></i> <?= $status_msg; ?>
            </div>
        <?php elseif (!empty($error_msg)): ?>
            <div class="alert alert-danger border-0 shadow-sm py-2.5 mb-4 rounded-3 small">
                <i class="fa-solid fa-triangle-exclamation me-1"></i> <?= $error_msg; ?>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-3 bg-white">
                    <div class="card-header bg-transparent border-bottom p-4">
                        <h5 class="fw-bold text-dark m-0"><i class="fa-solid fa-building-flag text-success me-2"></i>Barangay Government Identity</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="" method="POST">
                            <input type="hidden" name="update_profile" value="1">
                            
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">Barangay Name <span class="text-danger">*</span></label>
                                <input type="text" name="barangay_name" class="form-control" value="<?= htmlspecialchars($settings->barangay_name ?? ''); ?>" required autocomplete="off">
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">City / Municipality <span class="text-danger">*</span></label>
                                    <input type="text" name="municipality" class="form-control" value="<?= htmlspecialchars($settings->municipality ?? ''); ?>" required autocomplete="off">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Province <span class="text-danger">*</span></label>
                                    <input type="text" name="province" class="form-control" value="<?= htmlspecialchars($settings->province ?? ''); ?>" required autocomplete="off">
                                </div>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Official Contact Number</label>
                                    <input type="text" name="contact_number" class="form-control" value="<?= htmlspecialchars($settings->contact_number ?? ''); ?>" autocomplete="off">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Official Email Address</label>
                                    <input type="email" name="email_address" class="form-control" value="<?= htmlspecialchars($settings->email_address ?? ''); ?>" autocomplete="off">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success px-4" style="border:none; border-radius:6px;">
                                <i class="fa-solid fa-floppy-disk me-1"></i> Save Configurations
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-3 bg-white">
                    <div class="card-header bg-transparent border-bottom p-4">
                        <h5 class="fw-bold text-dark m-0"><i class="fa-solid fa-shield-halved text-primary me-2"></i>Operator Authorization Pass</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="" method="POST">
                            <input type="hidden" name="change_password" value="1">

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">Current Core Password <span class="text-danger">*</span></label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>

                            <hr class="text-black-50 my-3.5">

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">New Selection Password <span class="text-danger">*</span></label>
                                <input type="password" name="new_password" class="form-control" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-secondary">Confirm Security Pattern <span class="text-danger">*</span></label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-primary px-4" style="border:none; border-radius:6px;">
                                <i class="fa-solid fa-key me-1"></i> Update Security Key
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>