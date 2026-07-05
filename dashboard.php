<?php 
require_once 'includes/header.php'; 
check_auth(); 
require_once 'includes/sidebar.php';
require_once 'includes/navbar.php';
require_once 'config/database.php'; // Siniguradong kasama ang database injection link

// --- DATABASE QUERIES FOR DASHBOARD METRICS ---
try {
    // 1. Total Residents
    $total_residents = $pdo->query("SELECT COUNT(*) FROM residents WHERE status = 'Active'")->fetchColumn() ?: 0;
    
    // 2. Gender Count
    $total_male = $pdo->query("SELECT COUNT(*) FROM residents WHERE gender = 'Male' AND status = 'Active'")->fetchColumn() ?: 0;
    $total_female = $pdo->query("SELECT COUNT(*) FROM residents WHERE gender = 'Female' AND status = 'Active'")->fetchColumn() ?: 0;
    
    // 3. Households
    $total_households = $pdo->query("SELECT COUNT(*) FROM households")->fetchColumn() ?: 0;
    
    // 4. PWD & Solo Parent
    $total_pwd = $pdo->query("SELECT COUNT(*) FROM residents WHERE pwd_status = 'Yes' AND status = 'Active'")->fetchColumn() ?: 0;
    $total_solo_parent = $pdo->query("SELECT COUNT(*) FROM residents WHERE solo_parent = 'Yes' AND status = 'Active'")->fetchColumn() ?: 0;
    
    // 5. Registered Voters
    $total_voters = $pdo->query("SELECT COUNT(*) FROM residents WHERE voter_status = 'Registered' AND status = 'Active'")->fetchColumn() ?: 0;

    // 6. Senior Citizens (Automatic age calculation from birthday gamit ang SQL)
    $total_seniors = $pdo->query("SELECT COUNT(*) FROM residents WHERE (TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) >= 60) AND status = 'Active'")->fetchColumn() ?: 0;

    // 7. Recent 5 Registered Residents
    $recent_residents = $pdo->query("SELECT *, TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) AS age FROM residents ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

    // 8. Recent 3 Active Announcements
    $announcements = $pdo->query("SELECT * FROM announcements WHERE status = 'Active' ORDER BY id DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error gathering dashboard metrics: " . $e->getMessage());
}

// Fallback sanitize function kung sakaling wala sa helper configs mo
if (!function_exists('sanitize')) {
    function sanitize($str) {
        return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
    }
}
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .dashboard-container-fix {
        width: 100% !important;
        max-width: 100% !important;
        display: block !important;
        clear: both !important;
        padding: 20px !important;
        box-sizing: border-box !important;
    }
    .custom-row-layout {
        display: flex !important;
        flex-wrap: wrap !important;
        margin-right: -15px;
        margin-left: -15px;
    }
    .card-dashboard {
        background: #ffffff !important;
        border: none !important;
    }
    .text-truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;  
        overflow: hidden;
    }
    .last-border-none:last-child {
        border-bottom: none !important;
        padding-bottom: 0 !important;
        margin-bottom: 0 !important;
    }
</style>

<div class="dashboard-container-fix">
    
    <div class="mb-4">
        <h4 class="fw-bold text-dark m-0">Welcome back, <?= htmlspecialchars($_SESSION['username'] ?? 'Developer Admin'); ?>!</h4>
        <small class="text-muted">Real-time demographic overview and automated metrics ledger control center.</small>
    </div>
    
    <div class="custom-row-layout mb-4">
        
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 px-3 mb-3">
            <div class="card card-dashboard p-3 border-start border-primary border-4 shadow-sm rounded-3 h-100">
                <div class="d-flex align-items-center justify-content-between h-100">
                    <div>
                        <h6 class="text-muted text-uppercase small m-0 fw-semibold" style="font-size: 11px;">Total Residents</h6>
                        <h3 class="fw-bold m-0 mt-1 text-dark"><?= number_format($total_residents); ?></h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded-3 text-primary">
                        <i class="fa-solid fa-users fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg-3 px-3 mb-3">
            <div class="card card-dashboard p-3 border-start border-success border-4 shadow-sm rounded-3 h-100">
                <div class="d-flex align-items-center justify-content-between h-100">
                    <div>
                        <h6 class="text-muted text-uppercase small m-0 fw-semibold" style="font-size: 11px;">Households</h6>
                        <h3 class="fw-bold m-0 mt-1 text-dark"><?= number_format($total_households); ?></h3>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded-3 text-success">
                        <i class="fa-solid fa-house-chimney fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg-3 px-3 mb-3">
            <div class="card card-dashboard p-3 border-start border-info border-4 shadow-sm rounded-3 h-100">
                <div class="d-flex align-items-center justify-content-between h-100">
                    <div>
                        <h6 class="text-muted text-uppercase small m-0 fw-semibold" style="font-size: 11px;">Male / Female</h6>
                        <h5 class="fw-bold m-0 mt-2 text-secondary fs-6" style="letter-spacing: 0.5px;">M: <?= number_format($total_male); ?> | F: <?= number_format($total_female); ?></h5>
                    </div>
                    <div class="bg-info bg-opacity-10 p-3 rounded-3 text-info">
                        <i class="fa-solid fa-venus-mars fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg-3 px-3 mb-3">
            <div class="card card-dashboard p-3 border-start border-warning border-4 shadow-sm rounded-3 h-100">
                <div class="d-flex align-items-center justify-content-between h-100">
                    <div>
                        <h6 class="text-muted text-uppercase small m-0 fw-semibold" style="font-size: 11px;">Seniors (60+)</h6>
                        <h3 class="fw-bold m-0 mt-1 text-dark"><?= number_format($total_seniors); ?></h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 p-3 rounded-3 text-warning">
                        <i class="fa-solid fa-blind fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
        
    </div>

    <div class="custom-row-layout mb-4">
        <div class="col-12 col-lg-7 px-3 mb-4">
            <div class="card card-dashboard p-4 shadow-sm rounded-3 border-0 h-100">
                <h5 class="fw-bold text-secondary mb-3" style="font-size: 16px;"><i class="fa-solid fa-chart-pie text-primary me-2"></i>Population Overview Framework</h5>
                <div style="position: relative; height:240px; width: 100%;">
                    <canvas id="populationChart"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-12 col-lg-5 px-3 mb-4">
            <div class="card card-dashboard p-4 shadow-sm rounded-3 border-0 h-100">
                <h5 class="fw-bold text-secondary mb-3" style="font-size: 16px;"><i class="fa-solid fa-layer-group text-primary me-2"></i>Sector Classifications</h5>
                <ul class="list-group list-group-flush mt-2">
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3 bg-transparent">
                        <span class="small fw-semibold text-secondary"><i class="fa-solid fa-wheelchair text-danger me-2"></i> Persons With Disability (PWD)</span>
                        <span class="badge bg-danger rounded-pill px-3 py-2 fs-6" style="font-size: 12px !important;"><?= number_format($total_pwd); ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3 bg-transparent">
                        <span class="small fw-semibold text-secondary"><i class="fa-solid fa-person-breastfeeding text-primary me-2"></i> Solo Parents</span>
                        <span class="badge bg-primary rounded-pill px-3 py-2 fs-6" style="font-size: 12px !important;"><?= number_format($total_solo_parent); ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3 bg-transparent">
                        <span class="small fw-semibold text-secondary"><i class="fa-solid fa-id-card text-success me-2"></i> Registered Voters</span>
                        <span class="badge bg-success rounded-pill px-3 py-2 fs-6" style="font-size: 12px !important;"><?= number_format($total_voters); ?></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="custom-row-layout">
        <div class="col-12 col-lg-7 px-3 mb-4">
            <div class="card card-dashboard p-4 shadow-sm rounded-3 border-0 h-100">
                <h5 class="fw-bold text-secondary mb-3" style="font-size: 16px;"><i class="fa-solid fa-clock-rotate-left text-primary me-2"></i>Recently Registered Residents</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr class="small text-secondary">
                                <th class="py-2.5">Full Name</th>
                                <th class="py-2.5">Gender</th>
                                <th class="py-2.5">Age</th>
                                <th class="py-2.5">Purok</th>
                                <th class="py-2.5">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($recent_residents) > 0): ?>
                                <?php foreach($recent_residents as $res): ?>
                                    <tr>
                                        <td class="fw-semibold text-dark small">
                                            <?= sanitize(($res['first_name'] ?? '') . ' ' . ($res['last_name'] ?? $res['fullname'] ?? '')); ?>
                                        </td>
                                        <td class="small text-secondary"><?= $res['gender'] ?? 'N/A'; ?></td>
                                        <td class="small text-secondary"><?= $res['age'] ?? 'N/A'; ?></td>
                                        <td class="small text-secondary"><?= sanitize($res['purok'] ?? 'N/A'); ?></td>
                                        <td>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1 small">
                                                <?= $res['status'] ?? 'Active'; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4 small">
                                        <i class="fa-solid fa-folder-open d-block mb-2 text-black-50 fa-2x"></i> No recent records found.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5 px-3 mb-4">
            <div class="card card-dashboard p-4 shadow-sm rounded-3 border-0 h-100">
                <h5 class="fw-bold text-secondary mb-3" style="font-size: 16px;"><i class="fa-solid fa-bullhorn text-warning me-2"></i>Community Announcements</h5>
                <div class="d-flex flex-column justify-content-start mt-2">
                    <?php if(count($announcements) > 0): ?>
                        <?php foreach($announcements as $ann): ?>
                            <div class="mb-3 pb-3 border-bottom last-border-none">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <h6 class="fw-bold text-dark m-0" style="font-size: 13.5px;"><?= sanitize($ann['title']); ?></h6>
                                    <small class="text-muted font-monospace" style="font-size: 10.5px;">
                                        <i class="fa-regular fa-calendar me-1"></i><?= date('M d', strtotime($ann['date_posted'] ?? $ann['created_at'])); ?>
                                    </small>
                                </div>
                                <p class="text-secondary m-0 small fw-medium text-truncate-2" style="font-size: 12.5px;"><?= sanitize($ann['content']); ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-5 text-muted small">
                            <i class="fa-solid fa-comment-slash d-block fa-2x mb-2 text-black-50"></i> No active announcements posted on the board.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('populationChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Male', 'Female', 'Senior Citizens'],
            datasets: [{
                data: [<?= (int)$total_male; ?>, <?= (int)$total_female; ?>, <?= (int)$total_seniors; ?>],
                backgroundColor: ['#0F4C81', '#FF6B6B', '#F4B400'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { 
                    position: 'bottom',
                    labels: { boxWidth: 12, padding: 15, font: { size: 12, weight: '500' } }
                }
            },
            cutout: '72%'
        }
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>