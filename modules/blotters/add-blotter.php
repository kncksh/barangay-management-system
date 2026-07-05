<?php 
require_once '../../includes/header.php'; 
check_auth(); 
require_once '../../includes/sidebar.php';
require_once '../../includes/navbar.php';
require_once '../../config/database.php';

// AUTO-GENERATION SYSTEM PARA SA CASE NUMBER
$year = date('Y');
try {
    $last_id_stmt = $pdo->query("SELECT id FROM blotters ORDER BY id DESC LIMIT 1");
    $next_counter = ($last_id_stmt->fetchColumn() ?: 0) + 1;
    $auto_case_no = "CASE-" . $year . "-" . str_pad($next_counter, 5, '0', STR_PAD_LEFT);
} catch (PDOException $e) {
    $auto_case_no = "CASE-" . $year . "-" . rand(10000, 99999);
}

// Proseso ng Pag-save
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $complainant = trim($_POST['complainant_name']);
    $respondent  = trim($_POST['respondent_name']);
    $inc_type    = trim($_POST['incident_type']);
    $inc_date    = trim($_POST['incident_date']);
    $inc_time    = trim($_POST['incident_time']);
    $location    = trim($_POST['location']);
    $details     = trim($_POST['details']);

    if (empty($complainant) || empty($respondent) || empty($inc_type) || empty($inc_date) || empty($inc_time) || empty($location) || empty($details)) {
        $error = "Please accomplish all required form markers.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO blotters (case_number, complainant_name, respondent_name, incident_type, incident_date, incident_time, location, details) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$auto_case_no, $complainant, $respondent, $inc_type, $inc_date, $inc_time, $location, $details]);
            
            header("Location: blotters.php?status=success_add");
            exit();
        } catch (PDOException $e) {
            $error = "Database Error: " . $e->getMessage();
        }
    }
}
?>

<div class="content-body">
    <div class="container-fluid">
        
        <div class="mb-4">
            <a href="blotters.php" class="text-decoration-none text-muted small fw-bold">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to Logs
            </a>
            <h4 class="fw-bold text-dark mt-2">File New Incident Report</h4>
        </div>

        <div class="card card-dashboard shadow-sm">
            <div class="card-body p-4">
                <?php if(isset($error)): ?> <div class="alert alert-danger py-2 small"><?= $error; ?></div> <?php endif; ?>

                <form action="" method="POST">
                    
                    <div class="alert alert-danger py-2 px-3 border-0 small rounded-3 mb-4">
                        <i class="fa-solid fa-gavel me-1"></i> Tracking Auto-Generated Reference Number: <strong><?= $auto_case_no; ?></strong>
                    </div>

                    <h5 class="fw-bold text-danger mb-3 border-bottom pb-2"><i class="fa-solid fa-people-arrows me-2"></i>Involved Parties</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Complainant (Ang Nagrereklamo) <span class="text-danger">*</span></label>
                            <input type="text" name="complainant_name" class="form-control" placeholder="Full Name of Complaining Party" required autocomplete="off">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Respondent (Ang Nirereklamo) <span class="text-danger">*</span></label>
                            <input type="text" name="respondent_name" class="form-control" placeholder="Full Name of Reported Individual" required autocomplete="off">
                        </div>
                    </div>

                    <h5 class="fw-bold text-danger mb-3 border-bottom pb-2"><i class="fa-solid fa-clock-rotate-left me-2"></i>Incident Details</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">Incident Classification <span class="text-danger">*</span></label>
                            <select name="incident_type" class="form-select" required>
                                <option value="">-- Choose Category --</option>
                                <option value="Physical Assault (Saktan)">Physical Assault</option>
                                <option value="Theft / Robbery (Pagnanakaw)">Theft / Robbery</option>
                                <option value="Threats / Grave Coercion">Grave Threats</option>
                                <option value="Property Damage (Pagkasira ng Ari-arian)">Property Damage</option>
                                <option value="Noise Complaint / Barangay Nuisance">Noise Nuisance</option>
                                <option value="Domestic Dispute (Away Pamilya)">Domestic Dispute</option>
                                <option value="Others">Others / Unclassified</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">Date of Incident <span class="text-danger">*</span></label>
                            <input type="date" name="incident_date" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">Estimated Time <span class="text-danger">*</span></label>
                            <input type="time" name="incident_time" class="form-control" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-secondary">Exact Incident Venue / Location <span class="text-danger">*</span></label>
                            <input type="text" name="location" class="form-control" placeholder="e.g., Near Sari-Sari Store, Purok 3" required autocomplete="off">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-secondary">Narrative Details / Statement <span class="text-danger">*</span></label>
                            <textarea name="details" class="form-control" rows="5" placeholder="Write a comprehensive overview of the event or complaint details here..." required></textarea>
                        </div>
                    </div>

                    <div class="text-end border-top pt-3 mt-4">
                        <a href="blotters.php" class="btn btn-light border px-4 me-2">Cancel</a>
                        <button type="submit" class="btn btn-danger px-4">
                            <i class="fa-solid fa-shield-halved me-1"></i> Log Blotter Record
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>