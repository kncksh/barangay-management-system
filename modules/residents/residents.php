<?php 
require_once '../../includes/header.php'; 
check_auth(); 
require_once '../../includes/sidebar.php';
require_once '../../includes/navbar.php';
require_once '../../config/database.php';

// Fetch residents from the database
try {
    $stmt = $pdo->query("SELECT * FROM residents ORDER BY id DESC");
    $residents = $stmt->fetchAll();
} catch (PDOException $e) {
    $residents = [];
}
?>

<div class="content-body">
    <div class="container-fluid">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold text-dark m-0">Residents Profile Management</h4>
                <small class="text-muted">Manage and monitor community resident profiles here.</small>
            </div>
            <a href="add-resident.php" class="btn btn-primary d-flex align-items-center gap-2" style="background-color: var(--primary-color); border: none; border-radius: 8px; padding: 10px 20px;">
                <i class="fa-solid fa-user-plus"></i> Add New Resident
            </a>
        </div>

        <div class="card card-dashboard">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Full Name</th>
                                <th>Gender</th>
                                <th>Age</th>
                                <th>Civil Status</th>
                                <th>Barangay / Purok</th>
                                <th>Voter Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($residents)): ?>
                                <?php foreach ($residents as $row): 
                                    // Calculate Age based on current reference date
                                    $birthDate = new DateTime($row->birth_date);
                                    $today = new DateTime('2026-06-29');
                                    $age = $today->diff($birthDate)->y;
                                ?>
                                    <tr>
                                        <td class="fw-bold text-dark">
                                            <?= htmlspecialchars($row->last_name . ', ' . $row->first_name . ' ' . $row->middle_name); ?>
                                        </td>
                                        <td><?= htmlspecialchars($row->gender); ?></td>
                                        <td><?= $age; ?> yrs old</td>
                                        <td><?= htmlspecialchars($row->civil_status); ?></td>
                                        <td>
                                            <span class="d-block small text-muted">Brgy. <?= htmlspecialchars($row->barangay); ?></span>
                                            <span class="badge bg-light text-dark border">Purok <?= htmlspecialchars($row->purok); ?></span>
                                        </td>
                                        <?php if (isset($_GET['status']) && $_GET['status'] === 'success_update'): ?>
    <div class="alert alert-info border-0 shadow-sm py-2.5 mb-3 rounded-3 small">
        <i class="fa-solid fa-circle-check me-1"></i> Profile adjustments successfully recorded into system files.
    </div>
<?php endif; ?>
                                        <td>
                                            
                                            <?php if ($row->voter_status === 'Registered'): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success">Registered Voter</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary bg-opacity-10 text-muted">Non-Voter</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group gap-1">
                                                <a href="edit-resident.php?id=<?= $row->id; ?>" class="btn btn-sm btn-light border text-primary" title="Edit Profile">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                                <button onclick="confirmDelete(<?= $row->id; ?>)" class="btn btn-sm btn-light border text-danger" title="Delete Profile">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                                
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="fa-solid fa-folder-open fa-3x mb-3 d-block text-black-50"></i>
                                        No resident records found in the system.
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

<script>
function confirmDelete(id) {
    if (confirm("Are you sure you want to delete this resident's profile? This action cannot be undone.")) {
        window.location.href = `process-delete.php?id=${id}`;
    }
}
</script>

<?php require_once '../../includes/footer.php'; ?>