<?php 
require_once '../../includes/header.php'; 
check_auth(); 
require_once '../../includes/sidebar.php';
require_once '../../includes/navbar.php';
require_once '../../config/database.php';

// --- DATA ENGINE: LEDGER HISTORY (Maaaring damihan ang LIMIT dahil scrollable naman) ---
try {
    $sql_history = "SELECT ch.*, r.first_name, r.last_name 
                    FROM certificate_history ch 
                    INNER JOIN residents r ON ch.resident_id = r.id 
                    ORDER BY ch.id DESC LIMIT 25";
    $stmt_history = $pdo->query($sql_history);
    $history_records = $stmt_history->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $history_records = [];
}
?>

<style>
    /* Pwersahing maging pantay ang height ng dalawang column box sa screen */
    .equal-height-card {
        height: 480px !important;
        display: flex !important;
        flex-direction: column !important;
    }

    /* Ginagawang scrollable ang mismong table shell wrapper habang sakop ang natitirang space */
    .scrollable-table-wrapper {
        flex-grow: 1 !important;
        overflow-y: auto !important;
        max-height: 340px !important;
        padding-right: 3px;
    }

    /* I-pako (Sticky) ang Table Head para hindi mawala kapag nag-scroll pababa */
    .scrollable-table-wrapper table thead {
        position: sticky !important;
        top: 0 !important;
        z-index: 10 !important;
        background-color: #212529 !important;
    }

    /* Modern Minimalist Scrollbar UI Design */
    .scrollable-table-wrapper::-webkit-scrollbar {
        width: 5px !important;
    }
    .scrollable-table-wrapper::-webkit-scrollbar-track {
        background: #f8f9fa !important;
    }
    .scrollable-table-wrapper::-webkit-scrollbar-thumb {
        background: #ced4da !important;
        border-radius: 4px !important;
    }
    .scrollable-table-wrapper::-webkit-scrollbar-thumb:hover {
        background: #adb5bd !important;
    }
</style>

<div class="content-body">
    <div class="container-fluid">
        <div class="mb-4">
            <h4 class="fw-bold text-dark"><i class="fa-solid fa-certificate text-primary me-2"></i>Certificates & Document Center</h4>
            <p class="text-muted small mb-0">Issue secure, official automated barangay clearances and monitor live transactional tracking indices.</p>
        </div>

        <div class="row">
            <div class="col-md-5 mb-4">
                <div class="card shadow-sm border-0 border-top border-primary border-3 equal-height-card">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-dark mb-1"><i class="fa-solid fa-file-invoice-dollar text-primary me-2"></i>Issue New Clearance</h5>
                        <p class="text-muted small mb-3">Select profile parameter references to initiate PDF generation workflows.</p>
                        <hr class="text-muted opacity-25">
                        
                        <form action="generate-certificate.php" method="GET" target="_blank">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">Document Type</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-secondary"><i class="fa-solid fa-file-lines"></i></span>
                                    <select name="type" class="form-select fw-semibold" required>
                                        <option value="clearance">Barangay Clearance</option>
                                        <option value="indigency">Certificate of Indigency</option>
                                        <option value="residency">Certificate of Residency</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3 position-relative">
                                <label class="form-label small fw-bold text-secondary">Select Resident Profile</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-secondary"><i class="fa-solid fa-user-search"></i></span>
                                    <input type="text" id="residentSearchInput" class="form-control fw-semibold" placeholder="Type resident name to lookup..." autocomplete="off" required>
                                    <input type="hidden" name="resident_id" id="selectedResidentId" required>
                                </div>
                                
                                <div id="searchResultsPanel" class="shadow rounded-3 bg-white border position-absolute w-100 d-none" style="z-index: 1050; max-height: 200px; overflow-y: auto; top: 100%;">
                                    <div id="resultsList" class="list-group list-group-flush"></div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-secondary">Official Purpose of Request</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-secondary"><i class="fa-solid fa-gavel"></i></span>
                                    <input type="text" name="purpose" class="form-control" placeholder="e.g., Employment, Scholarship, Financial Aid" required autocomplete="off">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm py-2" style="background: linear-gradient(45deg, #4e73df, #224abe); border: none;">
                                <i class="fa-solid fa-print me-2"></i>Generate & Stream Document
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-7 mb-4">
                <div class="card shadow-sm border-0 border-top border-success border-3 equal-height-card">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-clock-rotate-left text-success me-2"></i>Recent Issuance History</h5>
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded">Live Ledger Sync</span>
                        </div>
                        <p class="text-muted small mb-3">Audit tracks ledger control system records reflecting the latest document outputs.</p>
                        <hr class="text-muted opacity-25 mt-0 mb-3">
                        
                        <div class="scrollable-table-wrapper">
                            <table class="table table-hover table-striped align-middle small mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th scope="col" class="py-2">REFERENCE KEY</th>
                                        <th scope="col" class="py-2">RESIDENT IDENTITY</th>
                                        <th scope="col" class="py-2">LOGGED PURPOSE</th>
                                        <th scope="col" class="py-2 text-end">DATE ISSUED</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($history_records)): ?>
                                        <tr>
                                            <td class="text-muted py-4 text-center" colspan="4">
                                                <div class="my-2 text-secondary opacity-50"><i class="fa-solid fa-folder-open fa-2x mb-2"></i></div>
                                                No clearance execution tracks logged yet in this registry database cycle.
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($history_records as $row): ?>
                                            <tr>
                                                <td class="font-monospace fw-bold text-primary"><?= htmlspecialchars($row['reference_number']); ?></td>
                                                <td class="fw-semibold text-dark text-uppercase"><?= htmlspecialchars($row['last_name'] . ', ' . $row['first_name']); ?></td>
                                                <td><span class="badge bg-light text-muted border px-2 py-1 fw-normal rounded-pill"><?= htmlspecialchars($row['purpose']); ?></span></td>
                                                <td class="text-end text-muted font-monospace small">
                                                    <?= date('M d, Y', strtotime($row['created_at'])); ?><br>
                                                    <span style="font-size: 0.75rem;">| <?= date('h:i A', strtotime($row['created_at'])); ?></span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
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
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById('residentSearchInput');
    const resultsPanel = document.getElementById('searchResultsPanel');
    const resultsList = document.getElementById('resultsList');
    const selectedIdInput = document.getElementById('selectedResidentId');

    async function fetchResidents(query = '') {
        try {
            const response = await fetch(`search_residents.php?q=${encodeURIComponent(query)}`);
            const data = await response.json();
            
            resultsList.innerHTML = '';
            
            if (data && data.length > 0) {
                data.forEach(resident => {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'list-group-item list-group-item-action small d-flex align-items-center gap-2 py-2';
                    button.innerHTML = `<i class="fa-solid fa-id-card text-muted"></i> <span>${resident.name}</span>`;
                    
                    button.addEventListener('click', function () {
                        searchInput.value = resident.name;
                        selectedIdInput.value = resident.id;
                        resultsPanel.classList.add('d-none');
                    });
                    resultsList.appendChild(button);
                });
            } else {
                resultsList.innerHTML = `<div class="p-3 text-center small text-muted"><i class="fa-solid fa-triangle-exclamation me-1"></i> No matching records found</div>`;
            }
        } catch (error) {
            console.error('System failed to extract pointer data tracks:', error);
        }
    }

    searchInput.addEventListener('focus', function() {
        resultsPanel.classList.remove('d-none');
        fetchResidents(this.value);
    });

    searchInput.addEventListener('input', function() {
        resultsPanel.classList.remove('d-none');
        fetchResidents(this.value);
        if(this.value.trim() === '') selectedIdInput.value = '';
    });

    document.addEventListener('click', function (e) {
        if (!searchInput.contains(e.target) && !resultsPanel.contains(e.target)) {
            resultsPanel.classList.add('d-none');
        }
    });
});
</script>

<?php require_once '../../includes/footer.php'; ?>