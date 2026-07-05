<?php 
// --- 1. CORE CONFIG & SECURITY LIFELINE ---
require_once '../../includes/header.php'; 
check_auth(); 
require_once '../../includes/sidebar.php';
require_once '../../includes/navbar.php';
require_once '../../config/database.php';

$message = '';

// --- 2. BACK-END AJAX ENDPOINT HANDLER (Dito na dadaan ang status update para walang hiwalay na file) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_update_status'])) {
    header('Content-Type: application/json');
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $status = isset($_POST['status']) ? trim($_POST['status']) : '';
    $allowed_statuses = ['Pending', 'Scheduled', 'Settled', 'Dismissed'];

    if ($id > 0 && in_array($status, $allowed_statuses)) {
        try {
            $stmt = $pdo->prepare("UPDATE blotters SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
            $stmt->execute([$status, $id]);
            echo json_encode(['success' => true]);
            exit(); // Puputulin ang execution dito para hindi sumama ang HTML layout sa JSON reply
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            exit();
        }
    }
    echo json_encode(['success' => false, 'error' => 'Invalid Parameters']);
    exit();
}

// --- 3. HANDLE NEW COMPLAINT FORM SUBMISSION ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_log_blotter'])) {
    $complainant = trim($_POST['complainant_name']);
    $respondent = trim($_POST['respondent_name']);
    $type = trim($_POST['incident_type']);
    $date = $_POST['incident_date'];
    $time = $_POST['incident_time'];
    $location = trim($_POST['location']);
    $details = trim($_POST['details']);
    
    // Automatic Case Number Engine (e.g., BLTR-2026-64321)
    $case_number = 'BLTR-' . date('Y') . '-' . rand(10000, 99999);

    if (empty($complainant) || empty($respondent)) {
        $message = '<div class="alert alert-danger shadow-sm small fw-bold">Please fill up all required fields.</div>';
    } else {
        try {
            $ins_sql = "INSERT INTO blotters (case_number, complainant_name, respondent_name, incident_type, incident_date, incident_time, location, details, status) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')";
            $ins_stmt = $pdo->prepare($ins_sql);
            $ins_stmt->execute([$case_number, $complainant, $respondent, $type, $date, $time, $location, $details]);
            
            $message = '<div class="alert alert-success shadow-sm small fw-bold"><i class="fa-solid fa-circle-check me-2"></i>Blotter Case ' . $case_number . ' recorded successfully!</div>';
        } catch (PDOException $e) {
            $message = '<div class="alert alert-danger shadow-sm small">Database Defect: ' . $e->getMessage() . '</div>';
        }
    }
}

// --- 4. FETCH DATA REGISTRY ---
try {
    $blotters = $pdo->query("SELECT * FROM blotters ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database Connection Error: " . $e->getMessage());
}

if (!function_exists('sanitize')) {
    function sanitize($str) {
        return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
    }
}
?>

<div class="content-body" style="padding: 20px;">
    <div class="container-fluid">
        
        <div class="mb-4">
            <h4 class="fw-bold text-dark"><i class="fa-solid fa-shield-halved text-danger me-2"></i>Barangay Blotter Registry</h4>
            <p class="text-muted small mb-0">Public safety logs, incident report matrices, and legal settlement logs control console.</p>
        </div>

        <?= $message; ?>

        <div class="row">
            <div class="col-xl-4 col-lg-5 mb-4">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white py-3 border-0">
                        <h6 class="fw-bold text-dark m-0"><i class="fa-solid fa-file-invoice text-danger me-2"></i>Log Incident Report</h6>
                    </div>
                    <div class="card-body pt-0">
                        <form action="" method="POST">
                            <input type="hidden" name="action_log_blotter" value="1">
                            
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">Complainant Name (Nagrereklamo)</label>
                                <input type="text" name="complainant_name" class="form-control form-control-sm fw-semibold" placeholder="e.g., Juan Dela Cruz" required autocomplete="off">
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">Respondent Name (Inirereklamo)</label>
                                <input type="text" name="respondent_name" class="form-control form-control-sm fw-semibold" placeholder="e.g., Pedro Penduko" required autocomplete="off">
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">Incident Type</label>
                                <select name="incident_type" class="form-select form-select-sm fw-semibold" required>
                                    <option value="Physical Altercation / Awayan">Physical Altercation / Awayan</option>
                                    <option value="Theft / Pagnanakaw">Theft / Pagnanakaw</option>
                                    <option value="Property Damage / Pagkasira ng Ari-arian">Property Damage / Pagkasira ng Ari-arian</option>
                                    <option value="Noise Disturbance / Kaingayan">Noise Disturbance / Kaingayan</option>
                                    <option value="Defamation / Slander / Paninirang Puri">Defamation / Slander / Paninirang Puri</option>
                                    <option value="Others / Iba pang Alitan">Others / Iba pang Alitan</option>
                                </select>
                            </div>

                            <div class="row mb-3">
                                <div class="col-6">
                                    <label class="form-label small fw-bold text-secondary">Date</label>
                                    <input type="date" name="incident_date" class="form-control form-control-sm" required max="<?= date('Y-m-d'); ?>">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-bold text-secondary">Time</label>
                                    <input type="time" name="incident_time" class="form-control form-control-sm" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">Exact Location / Purok</label>
                                <input type="text" name="location" class="form-control form-control-sm" placeholder="e.g., Purok 4, Malapit sa Simbahan" required autocomplete="off">
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-secondary">Narrative Case Statement (Salaysay)</label>
                                <textarea name="details" class="form-control form-control-sm text-dark" rows="4" placeholder="Full narrative scenario details..." required></textarea>
                            </div>

                            <button type="submit" class="btn btn-danger btn-sm w-100 fw-bold shadow-sm py-2">
                                <i class="fa-solid fa-gavel me-2"></i>File Entry Log Case
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-xl-8 col-lg-7 mb-4">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold text-dark m-0"><i class="fa-solid fa-folder-open text-secondary me-2"></i>Blotter Registry Records Ledger</h6>
                    </div>
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                                <thead class="table-light text-secondary">
                                    <tr>
                                        <th>Case Number</th>
                                        <th>Involved Citizens</th>
                                        <th>Incident Context</th>
                                        <th>Status Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($blotters) > 0): ?>
                                        <?php foreach ($blotters as $b): ?>
                                            <tr>
                                                <td>
                                                    <span class="fw-bold text-danger d-block"><?= sanitize($b['case_number']); ?></span>
                                                    <small class="text-muted font-monospace" style="font-size: 10px;">ID: #<?= $b['id']; ?></small>
                                                </td>
                                                <td>
                                                    <div class="fw-semibold text-primary"><small class="text-muted">From:</small> <?= sanitize($b['complainant_name']); ?></div>
                                                    <div class="fw-semibold text-dark mt-0.5"><small class="text-muted">Against:</small> <?= sanitize($b['respondent_name']); ?></div>
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-dark"><?= sanitize($b['incident_type']); ?></div>
                                                    <small class="text-muted d-block font-monospace" style="font-size: 11px;">
                                                        <i class="fa-regular fa-calendar me-1"></i><?= date('M d, Y', strtotime($b['incident_date'])); ?> @ <?= date('g:i A', strtotime($b['incident_time'])); ?> 
                                                        <br><i class="fa-solid fa-location-dot me-1"></i><?= sanitize($b['location']); ?>
                                                    </small>
                                                    <p class="text-secondary text-truncate m-0 mt-1" style="max-width: 250px; font-size: 12px;" title="<?= sanitize($b['details']); ?>"><?= sanitize($b['details']); ?></p>
                                                </td>
                                                <td>
                                                    <select onchange="updateBlotterStatus(<?= $b['id']; ?>, this.value)" class="form-select form-select-sm fw-bold border-0 text-center rounded-pill px-2 py-1
                                                        <?php 
                                                            if($b['status'] === 'Pending') echo 'bg-warning bg-opacity-10 text-warning';
                                                            elseif($b['status'] === 'Scheduled') echo 'bg-info bg-opacity-10 text-info';
                                                            elseif($b['status'] === 'Settled') echo 'bg-success bg-opacity-10 text-success';
                                                            else echo 'bg-secondary bg-opacity-10 text-secondary';
                                                        ?>" style="width: 125px; cursor: pointer;">
                                                        <option value="Pending" <?= $b['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                                        <option value="Scheduled" <?= $b['status'] === 'Scheduled' ? 'selected' : ''; ?>>Scheduled</option>
                                                        <option value="Settled" <?= $b['status'] === 'Settled' ? 'selected' : ''; ?>>Settled</option>
                                                        <option value="Dismissed" <?= $b['status'] === 'Dismissed' ? 'selected' : ''; ?>>Dismissed</option>
                                                    </select>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-5 text-muted">
                                                <i class="fa-solid fa-scale-balanced fa-3x opacity-20 d-block mb-2"></i> No incident entries found.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
function updateBlotterStatus(caseId, currentStatusValue) {
    // Ituturo nito ang request pabalik sa mismong file na ito (blotters.php) dahil nandito na rin ang endpoint controller natin
    fetch('', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `ajax_update_status=1&id=${caseId}&status=${currentStatusValue}`
    })
    .then(response => response.json())
    .then(data => {
        if(data.success === true) {
            window.location.reload();
        } else {
            alert('Update Error: ' + data.error);
        }
    })
    .catch(error => {
        console.error('Network transaction error:', error);
    });
}
</script>

<?php require_once '../../includes/footer.php'; ?>