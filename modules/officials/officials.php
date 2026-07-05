<?php 
require_once '../../includes/header.php'; 
check_auth(); 
require_once '../../includes/sidebar.php';
require_once '../../includes/navbar.php';
require_once '../../config/database.php';

try {
    // Diretsong query mula sa iyong officials table, naka-sort ayon sa bigat ng posisyon
    $sql = "SELECT * FROM officials 
            ORDER BY FIELD(position, 'Punong Barangay', 'Barangay Kagawad', 'SK Chairman', 'Barangay Secretary', 'Barangay Treasurer'), id ASC";
    $stmt = $pdo->query($sql);
    $officials = $stmt->fetchAll();
} catch (PDOException $e) {
    $officials = [];
}
?>

<div class="content-body">
    <div class="container-fluid">
        
        <?php if (isset($_GET['status']) && $_GET['status'] === 'success_add'): ?>
            <div class="alert alert-success border-0 shadow-sm py-2.5 mb-3 rounded-3 small">
                <i class="fa-solid fa-circle-check me-1"></i> Barangay Official registered successfully!
            </div>
        <?php elseif (isset($_GET['status']) && $_GET['status'] === 'success_update'): ?>
            <div class="alert alert-info border-0 shadow-sm py-2.5 mb-3 rounded-3 small">
                <i class="fa-solid fa-circle-check me-1"></i> Official's status updated successfully!
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold text-dark m-0">Barangay Officials & Staff</h4>
                <small class="text-muted">Manage active council members, committee handling, and communications desk.</small>
            </div>
            <a href="add-official.php" class="btn btn-success d-flex align-items-center gap-2" style="border: none; border-radius: 8px; padding: 10px 20px;">
                <i class="fa-solid fa-user-plus"></i> Add New Official
            </a>
        </div>

        <div class="card card-dashboard">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Photo</th>
                                <th>Full Name</th>
                                <th>Position & Committee</th>
                                <th>Contact Information</th>
                                <th>Term Duration</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($officials)): ?>
                                <?php foreach ($officials as $row): ?>
                                    <tr>
                                        <td>
                                            <?php if (!empty($row->photo)): ?>
                                                <img src="../../assets/uploads/officials/<?= htmlspecialchars($row->photo); ?>" class="rounded-circle border border-2 shadow-sm" style="width: 45px; height: 45px; object-fit: cover;">
                                            <?php else: ?>
                                                <div class="rounded-circle bg-secondary bg-opacity-20 d-flex align-items-center justify-content-center text-secondary" style="width: 45px; height: 45px; font-size: 20px;">
                                                    <i class="fa-solid fa-user-tie"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-dark fw-bold"><?= htmlspecialchars($row->fullname); ?></td>
                                        <td>
                                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-2.5 py-1.5 small fw-semibold d-inline-block mb-1">
                                                <?= htmlspecialchars($row->position); ?>
                                            </span>
                                            <?php if (!empty($row->committee)): ?>
                                                <div class="small text-muted"><i class="fa-solid fa-layer-group me-1"></i><?= htmlspecialchars($row->committee); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="small text-dark fw-medium"><i class="fa-solid fa-phone me-1 text-muted"></i> <?= htmlspecialchars($row->contact ?: 'N/A'); ?></div>
                                            <div class="small text-muted"><i class="fa-solid fa-envelope me-1 text-muted"></i> <?= htmlspecialchars($row->email ?: 'N/A'); ?></div>
                                        </td>
                                        <td class="small text-secondary fw-medium">
                                            <?= date('M Y', strtotime($row->term_start)); ?> – <?= date('M Y', strtotime($row->term_end)); ?>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge <?= $row->status === 'Active' ? 'bg-success' : 'bg-light text-muted border'; ?> px-3 py-2 rounded-pill fw-bold small">
                                                <?= htmlspecialchars($row->status); ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="process-toggle.php?id=<?= $row->id; ?>&status=<?= $row->status; ?>" class="btn btn-sm btn-light border fw-semibold text-dark">
                                                <i class="fa-solid fa-repeat text-warning me-1"></i> Toggle Status
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="fa-solid fa-users-gear fa-3x mb-3 d-block text-black-50"></i>
                                        No barangay officials registered in the active database.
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

<?php require_once '../../includes/footer.php'; ?>