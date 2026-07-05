<?php 
require_once '../../includes/header.php'; 
check_auth(); 
require_once '../../includes/sidebar.php';
require_once '../../includes/navbar.php';
require_once '../../config/database.php';

try {
    $stmt = $pdo->query("SELECT id, first_name, middle_name, last_name FROM residents ORDER BY last_name ASC");
    $residents = $stmt->fetchAll();
} catch (PDOException $e) {
    $residents = [];
}

// Generate automatic household control layout
$auto_household_no = "HH-" . date('Y') . "-" . rand(10000, 99999);
?>

<div class="content-body">
    <div class="container-fluid">
        
        <div class="mb-4">
            <a href="households.php" class="text-decoration-none text-muted small fw-bold">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to List
            </a>
            <h4 class="fw-bold text-dark mt-2">Open New Household Record</h4>
        </div>

        <div class="card card-dashboard shadow-sm">
            <div class="card-body p-4">
                <form action="process-add.php" method="POST">
                    
                    <h5 class="fw-bold text-primary mb-3 border-bottom pb-2"><i class="fa-solid fa-house-chimney-user me-2"></i>Household Profile Mapping</h5>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">Household Number</label>
                            <input type="text" name="household_number" class="form-control fw-bold text-primary" value="<?= $auto_household_no; ?>" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">Purok / Zone Location</label>
                            <input type="text" name="purok" class="form-control" placeholder="e.g., Purok 4" required autocomplete="off">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">Estimated Monthly Income (PHP)</label>
                            <input type="number" step="0.01" name="income" class="form-control" placeholder="0.00" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-secondary">Full Street Address</label>
                            <input type="text" name="address" class="form-control" placeholder="House No., Street Name, Subdivision..." required autocomplete="off">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-8">
                            <label class="form-label small fw-bold text-secondary">Select Head of the Family</label>
                            <select name="head_id" class="form-select" required>
                                <option value="">-- Choose from Registered Residents List --</option>
                                <?php foreach ($residents as $res): ?>
                                    <option value="<?= $res->id; ?>">
                                        <?= htmlspecialchars($res->last_name . ', ' . $res->first_name . ' ' . $res->middle_name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">House Structure Type</label>
                            <select name="house_type" class="form-select" required>
                                <option value="">Select structure...</option>
                                <option value="Concrete">Concrete (Semento)</option>
                                <option value="Semi-Concrete">Semi-Concrete</option>
                                <option value="Wooden">Wooden (Kahoy/Light Materials)</option>
                                <option value="Makeshift">Makeshift (Shanty)</option>
                            </select>
                        </div>
                    </div>

                    <h5 class="fw-bold text-primary mb-3 border-bottom pb-2 mt-4"><i class="fa-solid fa-faucet-drip me-2"></i>Utility Infrastructure & Remarks</h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Water Source Facility</label>
                            <select name="water_source" class="form-select" required>
                                <option value="">Select source...</option>
                                <option value="Pipe Connected (Maynilad/Manila Water)">Pipe Connected (Tap Water)</option>
                                <option value="Shared Community Faucet">Shared Community Faucet</option>
                                <option value="Deep Well / Local Pump">Deep Well / Local Pump</option>
                                <option value="Bottled / Mineral Water">Bottled / Mineral Water</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Electricity Provider Status</label>
                            <select name="electricity" class="form-select" required>
                                <option value="">Select connection status...</option>
                                <option value="Legal Meter Connection">Legal Meter Connection (Meralco/Electric Coop)</option>
                                <option value="Shared Connection / Sub-meter">Shared Connection / Sub-meter</option>
                                <option value="Solar / Alternative Power">Solar / Alternative Power</option>
                                <option value="No Access / Generator Only">No Access / Generator Only</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-secondary">Socio-Economic Remarks</label>
                            <textarea name="remarks" class="form-control" rows="3" placeholder="Add optional tracking remarks (e.g., 4Ps Recipient, Senior Citizen Dependent, Indigent Profile...)"></textarea>
                        </div>
                    </div>

                    <div class="text-end border-top pt-3 mt-4">
                        <a href="households.php" class="btn btn-light border px-4 me-2">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4" style="background-color: var(--primary-color); border:none;">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Provision Household
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>