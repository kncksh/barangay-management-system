<?php 
require_once '../../includes/header.php'; 
check_auth(); 
require_once '../../includes/sidebar.php';
require_once '../../includes/navbar.php';
require_once '../../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname   = trim($_POST['fullname']);
    $position   = trim($_POST['position']);
    $committee  = trim($_POST['committee']);
    $contact    = trim($_POST['contact']);
    $email      = trim($_POST['email']);
    $term_start = trim($_POST['term_start']);
    $term_end   = trim($_POST['term_end']);
    $photo_name = ''; // Default kung walang piniling larawan

    if (empty($fullname) || empty($position) || empty($term_start) || empty($term_end)) {
        $error = "Please fill in all required configuration blocks.";
    } else {
        // --- IMAGE UPLOAD LOGGER ENGINE ---
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $file_tmp  = $_FILES['photo']['tmp_name'];
            $file_name = $_FILES['photo']['name'];
            $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            $allowed_exts = ['jpg', 'jpeg', 'png'];
            if (in_array($file_ext, $allowed_exts)) {
                // Binibigyan ng unique system tracking file layout identifier ang larawan
                $photo_name = "OFFICIAL_" . time() . "." . $file_ext;
                $upload_dir = "../../assets/uploads/officials/";
                
                // Siguraduhing may folder, kung wala ay kusang gagawa ang system
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                move_uploaded_file($file_tmp, $upload_dir . $photo_name);
            } else {
                $error = "Invalid photo format. Only JPG, JPEG, and PNG are accepted.";
            }
        }

        if (empty($error)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO officials (fullname, position, committee, contact, email, photo, term_start, term_end) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$fullname, $position, $committee, $contact, $email, $photo_name, $term_start, $term_end]);
                
                header("Location: officials.php?status=success_add");
                exit();
            } catch (PDOException $e) {
                $error = "Database Error: " . $e->getMessage();
            }
        }
    }
}
?>

<div class="content-body">
    <div class="container-fluid">
        
        <div class="mb-4">
            <a href="officials.php" class="text-decoration-none text-muted small fw-bold">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to Roster
            </a>
            <h4 class="fw-bold text-dark mt-2">Appoint Barangay Official</h4>
        </div>

        <div class="card card-dashboard shadow-sm">
            <div class="card-body p-4">
                <?php if(!empty($error)): ?> <div class="alert alert-danger py-2 small"><?= $error; ?></div> <?php endif; ?>

                <form action="" method="POST" enctype="multipart/form-data">
                    
                    <h5 class="fw-bold text-success mb-3 border-bottom pb-2"><i class="fa-solid fa-user-tie me-2"></i>Official Designation Details</h5>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Full Name (Eksaktong Pangalan) <span class="text-danger">*</span></label>
                            <input type="text" name="fullname" class="form-control" placeholder="e.g., Juan D. Dela Cruz" required autocomplete="off">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Official Position / Governance Role <span class="text-danger">*</span></label>
                            <select name="position" class="form-select" required>
                                <option value="">-- Choose Position --</option>
                                <option value="Punong Barangay">Punong Barangay (Captain)</option>
                                <option value="Barangay Kagawad">Barangay Kagawad (Councilor)</option>
                                <option value="SK Chairman">SK Chairman</option>
                                <option value="Barangay Secretary">Barangay Secretary</option>
                                <option value="Barangay Treasurer">Barangay Treasurer</option>
                                <option value="Barangay Tanod">Barangay Tanod (Security)</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Assigned Committee (Sangay / Komite)</label>
                            <input type="text" name="committee" class="form-control" placeholder="e.g., Committee on Finance / Peace & Order" autocomplete="off">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Profile Image / Photo Upload</label>
                            <input type="file" name="photo" class="form-control" accept="image/*">
                        </div>
                    </div>

                    <h5 class="fw-bold text-success mb-3 border-bottom pb-2"><i class="fa-solid fa-address-book me-2"></i>Contact & Service Duration</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Contact Number</label>
                            <input type="text" name="contact" class="form-control" placeholder="e.g., 09123456789" autocomplete="off">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="e.g., official@barangay.gov.ph" autocomplete="off">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Term Start Date <span class="text-danger">*</span></label>
                            <input type="date" name="term_start" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Term End Date <span class="text-danger">*</span></label>
                            <input type="date" name="term_end" class="form-control" required>
                        </div>
                    </div>

                    <div class="text-end border-top pt-3 mt-4">
                        <a href="officials.php" class="btn btn-light border px-4 me-2">Cancel</a>
                        <button type="submit" class="btn btn-success px-4" style="border:none;">
                            <i class="fa-solid fa-user-check me-1"></i> Save Official Record
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>