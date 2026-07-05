<?php 
require_once '../../includes/header.php'; 
check_auth(); 
require_once '../../includes/sidebar.php';
require_once '../../includes/navbar.php';
require_once '../../config/database.php';

// --- DATA ENGINE: PAGKUHA NG PANGKALAHATANG ULAT NG BARANGAY ---
try {
    $res_stmt = $pdo->query("SELECT COUNT(*) FROM residents");
    $total_residents = $res_stmt->fetchColumn() ?: 0;

    $hh_stmt = $pdo->query("SELECT COUNT(*) FROM households");
    $total_households = $hh_stmt->fetchColumn() ?: 0;

    $off_stmt = $pdo->query("SELECT COUNT(*) FROM officials WHERE status = 'Active'");
    $active_officials = $off_stmt->fetchColumn() ?: 0;

    $blt_stmt = $pdo->query("SELECT COUNT(*) FROM blotters WHERE status = 'Pending'");
    $pending_blotters = $blt_stmt->fetchColumn() ?: 0;

} catch (PDOException $e) {
    $total_residents = $total_households = $active_officials = $pending_blotters = 0;
}

// --- DATA ENGINE: PAGKUHA NG SYSTEM AUDIT TRAILS ---
try {
    $sql = "SELECT a.*, u.username 
            FROM audit_logs a 
            LEFT JOIN users u ON a.user_id = u.id 
            ORDER BY a.id DESC";
    $stmt = $pdo->query($sql);
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $logs = [];
}
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="print-header-container d-none">
    <table style="width: 100%; border: none; margin-bottom: 5px;">
        <tr>
            <td style="width: 100%; text-align: center; border: none; padding: 0;">
                <h5 class="m-0 text-uppercase fw-bold text-dark" style="letter-spacing: 2px; font-size: 13px;">Republic of the Philippines</h5>
                <h6 class="m-0 text-uppercase text-secondary fw-semibold" style="letter-spacing: 1px; font-size: 10px;">Province of Metro Manila</h6>
                <h5 class="m-0 fw-bold text-dark text-uppercase mt-1" style="letter-spacing: 1.5px; font-size: 14px;">Office of the Sangguniang Barangay</h5>
                <div class="mt-2 text-uppercase fw-bold text-dark" style="font-size: 12px; letter-spacing: 1px;">
                    OFFICIAL SYSTEM AUDIT TRAIL LOGS
                </div>
                <div class="text-muted font-monospace" style="font-size: 9px; margin-top: 4px;">
                    Data Compilation Sequence: CURRENT RECONCILIATION STATE
                </div>
            </td>
        </tr>
    </table>
    <hr class="print-hr-double">
</div>

<div class="content-body">
    <div class="container-fluid">
        
        <div class="d-flex justify-content-between align-items-center mb-4 data-no-print">
            <div>
                <h4 class="fw-bold text-dark m-0">Barangay Reports & Audit Logs</h4>
                <small class="text-muted">Overview of community demographics and administrative system activity trails.</small>
            </div>
            <button onclick="window.print();" class="btn btn-dark d-flex align-items-center gap-2 shadow-sm" style="border-radius: 8px; padding: 10px 20px;">
                <i class="fa-solid fa-print"></i> Print Executive Audit Report
            </button>
        </div>

        <div class="row g-3 mb-4 print-row-compact">
            <div class="col-xl-3 col-sm-6 col-print-3">
                <div class="card card-print-metric border-0 shadow-sm rounded-3 bg-white" style="border-left: 4px solid #0d6efd !important;">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between p-print-1">
                        <div>
                            <small class="text-muted text-uppercase fw-bold d-block mb-1 card-title-print">Total Residents</small>
                            <h3 class="fw-bold text-dark m-0 card-value-print"><?= number_format($total_residents); ?></h3>
                        </div>
                        <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center data-no-print" style="width: 45px; height: 45px; font-size: 20px;">
                            <i class="fa-solid fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6 col-print-3">
                <div class="card card-print-metric border-0 shadow-sm rounded-3 bg-white" style="border-left: 4px solid #198754 !important;">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between p-print-1">
                        <div>
                            <small class="text-muted text-uppercase fw-bold d-block mb-1 card-title-print">Households</small>
                            <h3 class="fw-bold text-dark m-0 card-value-print"><?= number_format($total_households); ?></h3>
                        </div>
                        <div class="rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center data-no-print" style="width: 45px; height: 45px; font-size: 20px;">
                            <i class="fa-solid fa-house-user"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6 col-print-3">
                <div class="card card-print-metric border-0 shadow-sm rounded-3 bg-white" style="border-left: 4px solid #ffc107 !important;">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between p-print-1">
                        <div>
                            <small class="text-muted text-uppercase fw-bold d-block mb-1 card-title-print">Active Officials</small>
                            <h3 class="fw-bold text-dark m-0 card-value-print"><?= number_format($active_officials); ?></h3>
                        </div>
                        <div class="rounded-3 bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center data-no-print" style="width: 45px; height: 45px; font-size: 20px; color: #b98600 !important;">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6 col-print-3">
                <div class="card card-print-metric border-0 shadow-sm rounded-3 bg-white" style="border-left: 4px solid #dc3545 !important;">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between p-print-1">
                        <div>
                            <small class="text-muted text-uppercase fw-bold d-block mb-1 card-title-print">Pending Blotters</small>
                            <h3 class="fw-bold text-dark m-0 card-value-print"><?= number_format($pending_blotters); ?></h3>
                        </div>
                        <div class="rounded-3 bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center data-no-print" style="width: 45px; height: 45px; font-size: 20px;">
                            <i class="fa-solid fa-scale-balanced"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4 data-no-print">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                    <div class="card-header bg-transparent border-0 pt-4 px-4">
                        <h5 class="fw-bold text-dark m-0"><i class="fa-solid fa-chart-bar me-2 text-primary"></i>Population Growth Framework</h5>
                    </div>
                    <div class="card-body px-4 pb-4 d-flex align-items-center justify-content-center" style="min-height: 280px;">
                        <canvas id="barChart" style="max-height: 260px; width: 100%;"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                    <div class="card-header bg-transparent border-0 pt-4 px-4">
                        <h5 class="fw-bold text-dark m-0"><i class="fa-solid fa-chart-pie me-2 text-success"></i>Council & Safety Distribution</h5>
                    </div>
                    <div class="card-body px-4 pb-4 d-flex align-items-center justify-content-center" style="min-height: 280px;">
                        <canvas id="doughnutChart" style="max-height: 230px; width: 100%;"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <h5 class="fw-bold text-secondary mb-3 print-section-title">System Activity Logs & History</h5>
        <div class="card card-dashboard card-print-table border-0 shadow-sm rounded-3">
            <div class="card-body p-4 p-print-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0 table-print-exact">
                        <thead>
                            <tr>
                                <th style="width: 22%;">Timestamp</th>
                                <th style="width: 18%;">System Operator</th>
                                <th style="width: 15%;">Action Index</th>
                                <th style="width: 33%;">Activity Details Narrative</th>
                                <th style="width: 12%;" class="text-end">IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($logs)): ?>
                                <?php foreach ($logs as $log): 
                                    $raw_time = $log['timestamp'] ?? $log['created_at'] ?? '';
                                    $formatted_time = (!empty($raw_time)) ? date('Y-m-d h:i A', strtotime($raw_time)) : 'N/A';
                                ?>
                                    <tr>
                                        <td class="small fw-semibold font-print-mono text-dark">
                                            <?= $formatted_time; ?>
                                        </td>
                                        <td class="text-dark fw-bold">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center text-muted data-no-print" style="width: 30px; height: 30px; font-size: 13px;">
                                                    <i class="fa-solid fa-user"></i>
                                                </div>
                                                <span style="font-size: 12.5px;"><?= htmlspecialchars($log['username'] ?? 'User ID: ' . ($log['user_id'] ?? 'System')); ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border px-2 py-1 small fw-bold text-uppercase print-no-badge" style="font-size: 10px; letter-spacing: 0.3px;">
                                                <?= htmlspecialchars($log['action'] ?? 'EXECUTE'); ?>
                                            </span>
                                        </td>
                                        <td class="text-secondary small fw-medium text-print-dark" style="font-size: 12px;">
                                            <?= htmlspecialchars($log['details'] ?? ($log['action'] ?? 'System administrative process completed.')); ?>
                                        </td>
                                        <td class="text-end text-muted small font-monospace font-print-mono" style="font-size: 11px;">
                                            <?= htmlspecialchars($log['ip_address'] ?? '127.0.0.1'); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="fa-solid fa-database fa-3x mb-3 d-block text-black-50"></i>No recent audit records found in database logs.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="print-footer-signatures d-none" style="margin-top: 30px;">
            <div class="d-flex justify-content-between text-muted font-monospace mb-4" style="font-size: 9px; border-top: 1px dashed #cbd5e1; padding-top: 8px;">
                <div>Generated By: <?= htmlspecialchars($_SESSION['username'] ?? 'admin_operator'); ?></div>
                <div>System Hash Ref: BMSA-<?= strtoupper(md5(time())); ?></div>
                <div>Form Status: Approved Finalized Copy</div>
            </div>
            <table style="width: 100%; border: none; margin-top: 35px;">
                <tr>
                    <td style="width: 40%; text-align: center; border: none; padding: 0;">
                        <div style="border-bottom: 1px solid #000; width: 85%; margin: 0 auto; font-weight: bold; text-transform: uppercase; font-size: 12px; color:#000;">
                            <?= htmlspecialchars($_SESSION['username'] ?? 'System Administrator'); ?>
                        </div>
                        <small class="text-muted d-block mt-1" style="font-size: 9px; letter-spacing: 0.5px;">RECORD CERTIFIER / ADMIN OPERATOR</small>
                    </td>
                    <td style="width: 20%; border: none;"></td>
                    <td style="width: 40%; text-align: center; border: none; padding: 0;">
                        <div style="border-bottom: 1px solid #000; width: 85%; margin: 0 auto; font-weight: bold; font-size: 12px; color:#000; letter-spacing: 0.5px;">
                            HON. PUNONG BARANGAY
                        </div>
                        <small class="text-muted d-block mt-1" style="font-size: 9px; letter-spacing: 0.5px;">EXECUTIVE SIGNATORY / OVERSIGHT</small>
                    </td>
                </tr>
            </table>
        </div>

    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // 1. BAR CHART ENGINE (Screen only)
    const ctxBar = document.getElementById('barChart').getContext('2d');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: ['Total Residents', 'Registered Households'],
            datasets: [{
                label: 'Headcount Summary',
                data: [<?= $total_residents; ?>, <?= $total_households; ?>],
                backgroundColor: ['rgba(13, 110, 253, 0.75)', 'rgba(25, 135, 84, 0.75)'],
                borderColor: ['#0d6efd', '#198754'],
                borderWidth: 1.5,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } }, x: { grid: { display: false } } }
        }
    });

    // 2. DOUGHNUT CHART ENGINE (Screen only)
    const ctxDoughnut = document.getElementById('doughnutChart').getContext('2d');
    new Chart(ctxDoughnut, {
        type: 'doughnut',
        data: {
            labels: ['Active Officials', 'Pending Blotters'],
            datasets: [{
                data: [<?= $active_officials; ?>, <?= $pending_blotters; ?>],
                backgroundColor: ['#ffc107', '#dc3545'],
                hoverOffset: 4,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 12 } } } }
        }
    });
});
</script>

<style>
@media screen {
    .print-header-container, .print-footer-signatures { display: none !important; }
}

@media print {
    @page {
        margin: 10mm 15mm 12mm 15mm !important;
        size: portrait;
    }
    
    /* Ganap na itatago ang charts row para hindi mag-iwan ng white space link text */
    .data-no-print, .sidebar, .header, .nav-header, .content-body::before, .btn, script, canvas, .row.data-no-print { 
        display: none !important; 
    }
    
    body, .content-body { 
        background-color: #ffffff !important;
        color: #000000 !important;
        margin: 0 !important; 
        padding: 0 !important; 
        width: 100% !important;
        font-family: Arial, sans-serif !important;
    }
    
    .print-header-container, .print-footer-signatures { 
        display: block !important; 
    }

    .print-hr-double {
        border-top: 1px solid #000 !important;
        border-bottom: 2px solid #000 !important;
        opacity: 1 !important;
        height: 3px !important;
        margin: 5px 0 15px 0 !important;
    }

    /* 2. METRIC CARDS (Inalisan ng makapal na box lines, pinalitan ng pormal na clean underlining) */
    .print-row-compact { 
        display: flex !important; 
        flex-wrap: nowrap !important; 
        gap: 15px !important; 
        margin-bottom: 20px !important; 
    }
    .col-print-3 { width: 25% !important; flex: 0 0 25% !important; max-width: 25% !important; }
    .card-print-metric { 
        border: none !important;
        border-bottom: 2px solid #000000 !important; 
        box-shadow: none !important; 
        border-radius: 0px !important;
        background: #f8fafc !important; 
    }
    .p-print-1 { padding: 6px 10px !important; }
    .card-title-print { color: #334155 !important; font-size: 9px !important; font-weight: 700 !important; text-transform: uppercase; letter-spacing: 0.3px; }
    .card-value-print { color: #000000 !important; font-size: 16px !important; font-weight: bold !important; margin-top: 0px !important;}

    /* 3. GRID AT BOUNDARY LAYOUT NG DATA TABLE */
    .card-print-table { border: none !important; box-shadow: none !important; background: transparent !important; }
    .p-print-0 { padding: 0 !important; }
    .print-section-title { 
        color: #000000 !important; 
        font-size: 11px !important; 
        font-weight: bold !important; 
        text-transform: uppercase; 
        margin-bottom: 6px !important;
        letter-spacing: 0.5px;
    }
    
    table.table-print-exact { 
        width: 100% !important; 
        border-collapse: collapse !important;
    }
    table.table-print-exact th { 
        background-color: #000000 !important; 
        color: #ffffff !important; 
        border: 1px solid #000000 !important;
        font-size: 10px !important;
        padding: 5px 7px !important;
        text-transform: uppercase;
        font-weight: bold !important;
    }
    table.table-print-exact td { 
        border: 1px solid #cbd5e1 !important; 
        font-size: 11px !important;
        padding: 5px 7px !important;
        color: #000000 !important;
    }
    
    .print-no-badge { 
        background: transparent !important; 
        border: none !important;
        color: #000000 !important; 
        padding: 0 !important; 
        font-weight: bold !important;
        font-size: 10.5px !important;
    }
    .text-print-dark { color: #000000 !important; }
    .font-print-mono { font-family: monospace !important; font-size: 10.5px !important; }
}
</style>

<?php require_once '../../includes/footer.php'; ?>