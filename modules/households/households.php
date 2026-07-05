<?php
// --- 1. CORE SYSTEM LIFELINE & SESSION START ---
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../../includes/header.php'; 
check_auth(); 
require_once '../../includes/sidebar.php';
require_once '../../includes/navbar.php';
require_once '../../config/database.php';

$message = '';

// --- 2. ANTI-CSRF TOKEN GENERATOR (SECURITY ENGINE) ---
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// --- 3. BACK-END AJAX ENDPOINT: FETCH HOUSEHOLD MEMBERS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_fetch_members'])) {
    header('Content-Type: application/json');
    $hh_id = intval($_POST['household_id']);
    try {
        $sql = "SELECT r.first_name, r.last_name, r.gender, r.age, hm.relationship 
                FROM household_members hm
                INNER JOIN residents r ON hm.resident_id = r.id
                WHERE hm.household_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$hh_id]);
        $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'data' => $members]);
        exit();
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        exit();
    }
}

// --- 4. HANDLE REGISTERING NEW HOUSEHOLD ENTRY (WITH CSRF VALIDATION) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_add_household'])) {
    // CSRF Guard Verification Interceptor
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $message = '<div class="alert alert-danger shadow-sm small fw-bold mb-3"><i class="fa-solid fa-shield-halved me-2"></i>Security Breach Detected: CSRF Token Handshake Failed.</div>';
    } else {
        $head_id = intval($_POST['head_id']);
        $address = trim($_POST['address']);
        $purok = trim($_POST['purok']);
        $income = floatval($_POST['income']);
        $house_type = trim($_POST['house_type']);
        $water_source = trim($_POST['water_source']);
        $electricity = trim($_POST['electricity']);
        $remarks = trim($_POST['remarks']);
        
        $household_number = 'HH-' . date('Y') . '-' . rand(10000, 99999);

        try {
            $pdo->beginTransaction();

            // 1. Insert sa households table
            $ins_sql = "INSERT INTO households (household_number, head_id, address, purok, income, house_type, water_source, electricity, remarks) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($ins_sql);
            $stmt->execute([$household_number, $head_id, $address, $purok, $income, $house_type, $water_source, $electricity, $remarks]);
            $last_hh_id = $pdo->lastInsertId();

            // 2. Insert Head sa household_members table
            $ins_member = "INSERT INTO household_members (household_id, resident_id, relationship) VALUES (?, ?, 'Head of the Family')";
            $stmt_mem = $pdo->prepare($ins_member);
            $stmt_mem->execute([$last_hh_id, $head_id]);

            $pdo->commit();
            
            // Regenerate Token after successful validation to maintain cycling safety
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            
            $message = '<div class="alert alert-success shadow-sm small fw-bold mb-3"><i class="fa-solid fa-house-circle-check me-2"></i>Household Profile '.$household_number.' & Head auto-linked successfully!</div>';
        } catch (PDOException $e) {
            $pdo->rollBack();
            $message = '<div class="alert alert-danger shadow-sm small mb-3">Database Writing Error: ' . $e->getMessage() . '</div>';
        }
    }
}

// --- 5. FETCH DATA REGISTRIES ---
try {
    $residents = $pdo->query("SELECT id, first_name, last_name FROM residents ORDER BY last_name ASC")->fetchAll(PDO::FETCH_ASSOC);
    
    $households_query = "SELECT h.*, CONCAT(r.first_name, ' ', r.last_name) AS head_name 
                         FROM households h
                         LEFT JOIN residents r ON h.head_id = r.id 
                         ORDER BY h.id DESC";
    $households = $pdo->query($households_query)->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Data Connection Error: " . $e->getMessage());
}

if (!function_exists('sanitize')) {
    function sanitize($str) {
        return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
    }
}
?>

<style>
    .household-equal-card {
        height: 610px !important;
        display: flex !important;
        flex-direction: column !important;
    }
    .ledger-table-wrapper {
        flex-grow: 1 !important;
        overflow-y: auto !important;
        max-height: 500px !important;
        padding-right: 3px;
    }
    .ledger-table-wrapper table thead {
        position: sticky !important;
        top: 0 !important;
        z-index: 10 !important;
        background-color: #f8f9fa !important;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }
    .ledger-table-wrapper::-webkit-scrollbar {
        width: 5px !important;
    }
    .ledger-table-wrapper::-webkit-scrollbar-track {
        background: #f8f9fa !important;
    }
    .ledger-table-wrapper::-webkit-scrollbar-thumb {
        background: #ced4da !important;
        border-radius: 4px !important;
    }
    .ledger-table-wrapper::-webkit-scrollbar-thumb:hover {
        background: #adb5bd !important;
    }
</style>

<div class="content-body" style="padding: 20px;">
    <div class="container-fluid">
        
        <div class="mb-4">
            <h4 class="fw-bold text-dark"><i class="fa-solid fa-house-user text-primary me-2"></i>Household Management Unit</h4>
            <p class="text-muted small mb-0">Demographic registry, household grouping matrix, and socioeconomic monitoring control panel.</p>
        </div>

        <?= $message; ?>

        <div class="row">
            <div class="col-xl-4 col-lg-5 mb-4">
                <div class="card border-0 shadow-sm rounded-3 household-equal-card">
                    <div class="card-header bg-white py-3 border-0">
                        <h6 class="fw-bold text-dark m-0"><i class="fa-solid fa-folder-plus text-primary me-2"></i>Register New Household</h6>
                    </div>
                    <div class="card-body pt-0" style="overflow-y: auto;">
                        <form action="" method="POST">
                            <input type="hidden" name="action_add_household" value="1">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">

                            <div class="mb-2">
                                <label class="form-label small fw-bold text-secondary mb-1">Head of the Family (Puno ng Pamilya)</label>
                                <select name="head_id" class="form-select form-select-sm fw-semibold" required>
                                    <option value="">Choose head resident...</option>
                                    <?php foreach ($residents as $res): ?>
                                        <option value="<?= $res['id']; ?>"><?= sanitize($res['last_name'] . ', ' . $res['first_name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-2">
                                <label class="form-label small fw-bold text-secondary mb-1">Home Address / Street No.</label>
                                <input type="text" name="address" class="form-control form-control-sm" placeholder="e.g., 98-a Pineapple rd." required autocomplete="off">
                            </div>

                            <div class="row mb-2">
                                <div class="col-6">
                                    <label class="form-label small fw-bold text-secondary mb-1">Purok</label>
                                    <input type="text" name="purok" class="form-control form-control-sm" placeholder="e.g., Purok 1" required autocomplete="off">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-bold text-secondary mb-1">Monthly Income (₱)</label>
                                    <input type="number" step="0.01" name="income" class="form-control form-control-sm font-monospace" placeholder="15000.00" required>
                                </div>
                            </div>

                            <div class="mb-2">
                                <label class="form-label small fw-bold text-secondary mb-1">House Structure Type</label>
                                <select name="house_type" class="form-select form-select-sm" required>
                                    <option value="Concrete">Concrete (Semento)</option>
                                    <option value="Semi-Concrete">Semi-Concrete</option>
                                    <option value="Wooden / Light Materials">Wooden / Light Materials</option>
                                </select>
                            </div>

                            <div class="mb-2">
                                <label class="form-label small fw-bold text-secondary mb-1">Water Utilities Source</label>
                                <input type="text" name="water_source" class="form-control form-control-sm" placeholder="e.g., Pipe Connected" required autocomplete="off">
                            </div>

                            <div class="mb-2">
                                <label class="form-label small fw-bold text-secondary mb-1">Electricity Access Type</label>
                                <input type="text" name="electricity" class="form-control form-control-sm" placeholder="e.g., Legal Meter" required autocomplete="off">
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary mb-1">Remarks / Additional Notes</label>
                                <textarea name="remarks" class="form-control form-control-sm" rows="2" placeholder="Socioeconomic notes..."></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold shadow-sm py-2" style="background: linear-gradient(45deg, #4e73df, #224abe); border: none;">
                                <i class="fa-solid fa-floppy-disk me-2"></i>Save Household Unit
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-xl-8 col-lg-7 mb-4">
                <div class="card border-0 shadow-sm rounded-3 household-equal-card">
                    <div class="card-header bg-white py-3 border-0">
                        <h6 class="fw-bold text-dark m-0"><i class="fa-solid fa-table-list text-secondary me-2"></i>Barangay Household Ledger</h6>
                    </div>
                    <div class="card-body pt-0 d-flex flex-column">
                        
                        <div class="ledger-table-wrapper">
                            <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                                <thead class="table-light text-secondary">
                                    <tr>
                                        <th>HH Number</th>
                                        <th>Family Head & Location</th>
                                        <th>Socioeconomic Profile</th>
                                        <th class="text-end pe-3">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($households) > 0): ?>
                                        <?php foreach ($households as $hh): ?>
                                            <tr>
                                                <td class="fw-bold text-primary">
                                                    <?= sanitize($hh['household_number']); ?>
                                                    <span class="d-block font-monospace text-muted" style="font-size: 10px;">ID: #<?= $hh['id']; ?></span>
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-dark"><i class="fa-solid fa-user-tie text-secondary me-1"></i><?= sanitize($hh['head_name'] ?? 'Unknown / Removed'); ?></div>
                                                    <small class="text-muted d-block mt-0.5">
                                                        <i class="fa-solid fa-location-dot me-1"></i><?= sanitize($hh['address']); ?> (Purok: <?= sanitize($hh['purok']); ?>)
                                                    </small>
                                                </td>
                                                <td>
                                                    <div class="fw-semibold text-success">₱<?= number_format($hh['income'], 2); ?></div>
                                                    <span class="badge bg-light text-muted border rounded-pill px-2 mt-1" style="font-size: 11px; font-weight: normal;"><?= sanitize($hh['house_type']); ?></span>
                                                </td>
                                                <td class="text-end pe-2">
                                                    <button type="button" onclick="viewMembers(<?= $hh['id']; ?>, '<?= sanitize($hh['household_number']); ?>')" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold" style="font-size: 11px;">
                                                        <i class="fa-solid fa-users me-1"></i> Members
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-5 text-muted">
                                                <i class="fa-solid fa-house-chimney fa-3x opacity-20 d-block mb-2"></i> No household profiles recorded.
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

<div class="modal fade" id="membersModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h6 class="modal-title fw-bold" id="modalTitle"><i class="fa-solid fa-people-roof me-2"></i>Household Members</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive" style="max-height: 350px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                        <thead class="table-light text-secondary position-sticky top-0" style="z-index: 2;">
                            <tr>
                                <th class="ps-3 py-2">Full Name</th>
                                <th class="py-2">Relationship</th>
                                <th class="py-2">Gender/Age</th>
                            </tr>
                        </thead>
                        <tbody id="membersTableBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light border-top-0 p-2">
                <button type="button" class="btn btn-secondary btn-sm fw-bold px-3" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
function viewMembers(householdId, hhNumber) {
    document.getElementById('modalTitle').innerHTML = `<i class="fa-solid fa-people-roof text-warning me-2"></i>Members List for ${hhNumber}`;
    const tbody = document.getElementById('membersTableBody');
    tbody.innerHTML = '<tr><td colspan="3" class="text-center py-4 text-muted"><i class="fa-solid fa-spinner fa-spin me-2"></i>Loading member database link...</td></tr>';
    
    var myModal = new bootstrap.Modal(document.getElementById('membersModal'));
    myModal.show();

    fetch('', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `ajax_fetch_members=1&household_id=${householdId}`
    })
    .then(response => response.json())
    .then(data => {
        if(data.success === true) {
            tbody.innerHTML = '';
            if(data.data.length > 0) {
                data.data.forEach(m => {
                    tbody.innerHTML += `
                        <tr>
                            <td class="fw-bold text-dark ps-3">${m.last_name}, ${m.first_name}</td>
                            <td><span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle rounded-pill fw-bold px-2 py-1">${m.relationship}</span></td>
                            <td class="text-secondary font-monospace">${m.gender} (${m.age} yrs old)</td>
                        </tr>
                    `;
                });
            } else {
                tbody.innerHTML = '<tr><td colspan="3" class="text-center py-4 text-muted">No family members tagged in this household record.</td></tr>';
            }
        } else {
            tbody.innerHTML = `<tr><td colspan="3" class="text-center py-4 text-danger">Error: ${data.error}</td></tr>`;
        }
    })
    .catch(error => {
        tbody.innerHTML = '<tr><td colspan="3" class="text-center py-4 text-danger">Fatal Network Disconnect.</td></tr>';
    });
}
</script>

<?php require_once '../../includes/footer.php'; ?>