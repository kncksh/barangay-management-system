<?php 
require_once '../../includes/header.php'; 
check_auth(); 
require_once '../../includes/sidebar.php';
require_once '../../includes/navbar.php';
require_once '../../config/database.php';

// Get the resident ID from the URL string
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch the existing data of the resident
try {
    $stmt = $pdo->prepare("SELECT * FROM residents WHERE id = ?");
    $stmt->execute([$id]);
    $resident = $stmt->fetch();

    // Redirect back if the resident record doesn't exist
    if (!$resident) {
        header("Location: residents.php?error=not_found");
        exit();
    }
} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
?>

<div class="content-body">
    <div class="container-fluid">
        
        <div class="mb-4">
            <a href="residents.php" class="text-decoration-none text-muted small fw-bold">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to List
            </a>
            <h4 class="fw-bold text-dark mt-2">Edit Resident Profile</h4>
        </div>

        <div class="card card-dashboard shadow-sm">
            <div class="card-body p-4">
                <form action="process-edit.php" method="POST">
                    <input type="hidden" name="id" value="<?= $resident->id; ?>">
                    
                    <h5 class="fw-bold text-primary mb-3 border-bottom pb-2"><i class="fa-solid fa-address-card me-2"></i>Personal Information</h5>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">First Name</label>
                            <input type="text" name="first_name" class="form-control" value="<?= htmlspecialchars($resident->first_name); ?>" required autocomplete="off">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">Middle Name</label>
                            <input type="text" name="middle_name" class="form-control" value="<?= htmlspecialchars($resident->middle_name); ?>" autocomplete="off">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">Last Name</label>
                            <input type="text" name="last_name" class="form-control" value="<?= htmlspecialchars($resident->last_name); ?>" required autocomplete="off">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-secondary">Birth Date</label>
                            <input type="date" name="birth_date" class="form-control" value="<?= $resident->birth_date; ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-secondary">Gender</label>
                            <select name="gender" class="form-select" required>
                                <option value="Male" <?= $resident->gender == 'Male' ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?= $resident->gender == 'Female' ? 'selected' : ''; ?>>Female</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-secondary">Civil Status</label>
                            <select name="civil_status" class="form-select" required>
                                <option value="Single" <?= $resident->civil_status == 'Single' ? 'selected' : ''; ?>>Single</option>
                                <option value="Married" <?= $resident->civil_status == 'Married' ? 'selected' : ''; ?>>Married</option>
                                <option value="Widowed" <?= $resident->civil_status == 'Widowed' ? 'selected' : ''; ?>>Widowed</option>
                                <option value="Legally Separated" <?= $resident->civil_status == 'Legally Separated' ? 'selected' : ''; ?>>Legally Separated</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-secondary">Voter Status</label>
                            <select name="voter_status" class="form-select" required>
                                <option value="Registered" <?= $resident->voter_status == 'Registered' ? 'selected' : ''; ?>>Registered Voter</option>
                                <option value="Non-Registered" <?= $resident->voter_status == 'Non-Registered' ? 'selected' : ''; ?>>Non-Voter</option>
                            </select>
                        </div>
                    </div>

                    <h5 class="fw-bold text-primary mb-3 border-bottom pb-2 mt-4"><i class="fa-solid fa-map-location-dot me-2"></i>Residence & Address</h5>
                    
                    <div class="alert alert-info py-2 px-3 border-0 small rounded-3 mb-3">
                        <i class="fa-solid fa-circle-info me-1"></i> Current saved address is: <strong>Brgy. <?= htmlspecialchars($resident->barangay); ?>, Purok <?= htmlspecialchars($resident->purok); ?></strong>. Re-select options below only if you want to update their location.
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-secondary">Region</label>
                            <select id="region" name="region" class="form-select">
                                <option value="">Select Region...</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-secondary">Province</label>
                            <select id="province" name="province" class="form-select" disabled>
                                <option value="">Select Province...</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-secondary">City / Municipality</label>
                            <select id="city" name="city" class="form-select" disabled>
                                <option value="">Select City...</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-secondary">Barangay</label>
                            <input type="hidden" name="old_barangay" value="<?= htmlspecialchars($resident->barangay); ?>">
                            <select id="barangay" name="barangay" class="form-select" disabled>
                                <option value="">Select Barangay...</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">Purok / Zone</label>
                            <input type="text" name="purok" class="form-control" value="<?= htmlspecialchars($resident->purok); ?>" required autocomplete="off">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold text-secondary">Citizenship</label>
                            <input type="text" name="citizenship" class="form-control" value="<?= htmlspecialchars($resident->citizenship); ?>" required autocomplete="off">
                        </div>
                    </div>

                    <div class="text-end border-top pt-3 mt-4">
                        <a href="residents.php" class="btn btn-light border px-4 me-2">Cancel</a>
                        <button type="submit" class="btn btn-success px-4" style="border:none;">
                            <i class="fa-solid fa-square-check me-1"></i> Update Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const regionSelect = document.getElementById('region');
    const provinceSelect = document.getElementById('province');
    const citySelect = document.getElementById('city');
    const barangaySelect = document.getElementById('barangay');
    const apiBase = "https://psgc.gitlab.io/api";

    fetch(`${apiBase}/regions/`)
        .then(res => res.json())
        .then(data => {
            data.sort((a, b) => a.name.localeCompare(b.name));
            data.forEach(r => {
                let opt = document.createElement('option');
                opt.value = r.code; opt.textContent = r.name;
                regionSelect.appendChild(opt);
            });
        });

    regionSelect.addEventListener('change', function() {
        provinceSelect.innerHTML = '<option value="">Select Province...</option>';
        citySelect.innerHTML = '<option value="">Select City...</option>';
        barangaySelect.innerHTML = '<option value="">Select Barangay...</option>';
        provinceSelect.disabled = true; citySelect.disabled = true; barangaySelect.disabled = true;
        if (!this.value) return;

        if (this.value === '130000000') {
            fetch(`${apiBase}/regions/${this.value}/districts/`).then(res => res.json()).then(data => {
                data.sort((a, b) => a.name.localeCompare(b.name));
                data.forEach(d => {
                    let opt = document.createElement('option');
                    opt.value = d.code; opt.textContent = d.name;
                    provinceSelect.appendChild(opt);
                });
                provinceSelect.disabled = false;
            });
        } else {
            fetch(`${apiBase}/regions/${this.value}/provinces/`).then(res => res.json()).then(data => {
                data.sort((a, b) => a.name.localeCompare(b.name));
                data.forEach(p => {
                    let opt = document.createElement('option');
                    opt.value = p.code; opt.textContent = p.name;
                    provinceSelect.appendChild(opt);
                });
                provinceSelect.disabled = false;
            });
        }
    });

    provinceSelect.addEventListener('change', function() {
        citySelect.innerHTML = '<option value="">Select City...</option>';
        barangaySelect.innerHTML = '<option value="">Select Barangay...</option>';
        citySelect.disabled = true; barangaySelect.disabled = true;
        if (!this.value) return;

        let endpoint = regionSelect.value === '130000000' ? `${apiBase}/districts/${this.value}/cities-municipalities/` : `${apiBase}/provinces/${this.value}/cities-municipalities/`;
        fetch(endpoint).then(res => res.json()).then(data => {
            data.sort((a, b) => a.name.localeCompare(b.name));
            data.forEach(c => {
                let opt = document.createElement('option');
                opt.value = c.code; opt.textContent = c.name;
                citySelect.appendChild(opt);
            });
            citySelect.disabled = false;
        });
    });

    citySelect.addEventListener('change', function() {
        barangaySelect.innerHTML = '<option value="">Select Barangay...</option>'; barangaySelect.disabled = true;
        if (!this.value) return;
        fetch(`${apiBase}/cities-municipalities/${this.value}/barangays/`).then(res => res.json()).then(data => {
            data.sort((a, b) => a.name.localeCompare(b.name));
            data.forEach(b => {
                let opt = document.createElement('option');
                opt.value = b.name; opt.textContent = b.name;
                barangaySelect.appendChild(opt);
            });
            barangaySelect.disabled = false;
        });
    });
});
</script>

<?php require_once '../../includes/footer.php'; ?>