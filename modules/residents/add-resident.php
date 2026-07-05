<?php 
require_once '../../includes/header.php'; 
check_auth(); 
require_once '../../includes/sidebar.php';
require_once '../../includes/navbar.php';
?>

<div class="content-body">
    <div class="container-fluid">
        
        <div class="mb-4">
            <a href="residents.php" class="text-decoration-none text-muted small fw-bold">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to List
            </a>
            <h4 class="fw-bold text-dark mt-2">New Resident Registration Form</h4>
        </div>

        <div class="card card-dashboard shadow-sm">
            <div class="card-body p-4">
                <form action="process-add.php" method="POST">
                    
                    <h5 class="fw-bold text-primary mb-3 border-bottom pb-2"><i class="fa-solid fa-address-card me-2"></i>Personal Information</h5>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">First Name</label>
                            <input type="text" name="first_name" class="form-control" placeholder="Enter first name" required autocomplete="off">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">Middle Name</label>
                            <input type="text" name="middle_name" class="form-control" placeholder="Enter middle name" autocomplete="off">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">Last Name</label>
                            <input type="text" name="last_name" class="form-control" placeholder="Enter last name" required autocomplete="off">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-secondary">Birth Date</label>
                            <input type="date" name="birth_date" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-secondary">Gender</label>
                            <select name="gender" class="form-select" required>
                                <option value="">Select...</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-secondary">Civil Status</label>
                            <select name="civil_status" class="form-select" required>
                                <option value="">Select...</option>
                                <option value="Single">Single</option>
                                <option value="Married">Married</option>
                                <option value="Widowed">Widowed</option>
                                <option value="Legally Separated">Legally Separated</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-secondary">Voter Status</label>
                            <select name="voter_status" class="form-select" required>
                                <option value="Registered">Registered Voter</option>
                                <option value="Non-Registered">Non-Voter</option>
                            </select>
                        </div>
                    </div>

                    <h5 class="fw-bold text-primary mb-3 border-bottom pb-2 mt-4"><i class="fa-solid fa-map-location-dot me-2"></i>Residence & Address</h5>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-secondary">Region</label>
                            <select id="region" name="region" class="form-select" required>
                                <option value="">Select Region...</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-secondary">Province</label>
                            <select id="province" name="province" class="form-select" required disabled>
                                <option value="">Select Province...</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-secondary">City / Municipality</label>
                            <select id="city" name="city" class="form-select" required disabled>
                                <option value="">Select City...</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-secondary">Barangay</label>
                            <select id="barangay" name="barangay" class="form-select" required disabled>
                                <option value="">Select Barangay...</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">Purok / Zone</label>
                            <input type="text" name="purok" class="form-control" placeholder="Example: Purok 1, Zone 2" required autocomplete="off">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold text-secondary">Citizenship</label>
                            <input type="text" name="citizenship" class="form-control" value="Filipino" required autocomplete="off">
                        </div>
                    </div>

                    <h5 class="fw-bold text-primary mb-3 border-bottom pb-2 mt-4"><i class="fa-solid fa-layer-group me-2"></i>Special Sector Classification</h5>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Is Persons With Disability (PWD)?</label>
                            <select name="pwd_status" class="form-select" required>
                                <option value="No">No</option>
                                <option value="Yes">Yes</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Is Solo Parent?</label>
                            <select name="solo_parent" class="form-select" required>
                                <option value="No">No</option>
                                <option value="Yes">Yes</option>
                            </select>
                        </div>
                    </div>

                    <div class="text-end border-top pt-3 mt-4">
                        <a href="residents.php" class="btn btn-light border px-4 me-2">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4" style="background-color: var(--primary-color); border:none;">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Save Resident Profile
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

    // 1. Fetch and Load all Regions on Page Load
    fetch(`${apiBase}/regions/`)
        .then(res => res.json())
        .then(data => {
            data.sort((a, b) => a.name.localeCompare(b.name));
            data.forEach(r => {
                let opt = document.createElement('option');
                opt.value = r.code; 
                opt.textContent = r.name;
                regionSelect.appendChild(opt);
            });
        });

    // 2. When Region Changes -> Load Provinces OR handle NCR Districts automatically
    regionSelect.addEventListener('change', function() {
        provinceSelect.innerHTML = '<option value="">Select Province...</option>';
        citySelect.innerHTML = '<option value="">Select City...</option>';
        barangaySelect.innerHTML = '<option value="">Select Barangay...</option>';
        
        provinceSelect.disabled = true; 
        citySelect.disabled = true; 
        barangaySelect.disabled = true;

        if (!this.value) return;

        // Check if chosen region is NCR (NCR Code: 130000000)
        if (this.value === '130000000') {
            // Fetch NCR Districts instead of Provinces
            fetch(`${apiBase}/regions/${this.value}/districts/`)
                .then(res => res.json())
                .then(data => {
                    data.sort((a, b) => a.name.localeCompare(b.name));
                    data.forEach(d => {
                        let opt = document.createElement('option');
                        opt.value = d.code; // District Code (e.g., Third District)
                        opt.textContent = d.name;
                        provinceSelect.appendChild(opt);
                    });
                    provinceSelect.disabled = false;
                });
        } else {
            // Standard behavior for all other provinces
            fetch(`${apiBase}/regions/${this.value}/provinces/`)
                .then(res => res.json())
                .then(data => {
                    data.sort((a, b) => a.name.localeCompare(b.name));
                    data.forEach(p => {
                        let opt = document.createElement('option');
                        opt.value = p.code; 
                        opt.textContent = p.name;
                        provinceSelect.appendChild(opt);
                    });
                    provinceSelect.disabled = false;
                });
        }
    });

    // 3. When Province/District Changes -> Load Cities/Municipalities
    provinceSelect.addEventListener('change', function() {
        citySelect.innerHTML = '<option value="">Select City...</option>';
        barangaySelect.innerHTML = '<option value="">Select Barangay...</option>';
        citySelect.disabled = true; 
        barangaySelect.disabled = true;

        if (!this.value) return;

        let endpoint = "";
        // If parent region is NCR, fetch using the district endpoint structure
        if (regionSelect.value === '130000000') {
            endpoint = `${apiBase}/districts/${this.value}/cities-municipalities/`;
        } else {
            endpoint = `${apiBase}/provinces/${this.value}/cities-municipalities/`;
        }

        fetch(endpoint)
            .then(res => res.json())
            .then(data => {
                data.sort((a, b) => a.name.localeCompare(b.name));
                data.forEach(c => {
                    let opt = document.createElement('option');
                    opt.value = c.code; 
                    opt.textContent = c.name;
                    citySelect.appendChild(opt);
                });
                citySelect.disabled = false;
            })
            .catch(err => console.error("Error loading cities:", err));
    });

    // 4. When City Changes -> Load Barangays
    citySelect.addEventListener('change', function() {
        barangaySelect.innerHTML = '<option value="">Select Barangay...</option>'; 
        barangaySelect.disabled = true;

        if (!this.value) return;

        fetch(`${apiBase}/cities-municipalities/${this.value}/barangays/`)
            .then(res => res.json())
            .then(data => {
                data.sort((a, b) => a.name.localeCompare(b.name));
                data.forEach(b => {
                    let opt = document.createElement('option');
                    opt.value = b.name; // Saves the text name directly to database
                    opt.textContent = b.name;
                    barangaySelect.appendChild(opt);
                });
                barangaySelect.disabled = false;
            })
            .catch(err => console.error("Error loading barangays:", err));
    });
});
</script>

<?php require_once '../../includes/footer.php'; ?>