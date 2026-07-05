<?php
// Kuhanin ang kasalukuyang file name para sa active menu highlight
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir  = dirname($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="sidebar-brand">
        <h4 class="m-0 text-white fw-bold"><i class="fa-solid fa-gavel me-2"></i>E-Barangay</h4>
    </div>
    <ul class="sidebar-menu">
        <li class="<?= ($current_page == 'dashboard.php' && strpos($current_dir, 'modules') === false) ? 'active' : ''; ?>">
            <a href="/barangay-management-system/dashboard.php">
                <i class="fa-solid fa-chart-pie"></i> Dashboard
            </a>
        </li>
        
        <li class="<?= (strpos($current_dir, 'residents') !== false) ? 'active' : ''; ?>">
            <a href="/barangay-management-system/modules/residents/residents.php">
                <i class="fa-solid fa-users"></i> Residents
            </a>
        </li>
        
        <li class="<?= ($current_page == 'households.php' || strpos($current_dir, 'households') !== false) ? 'active' : ''; ?>">
            <a href="/barangay-management-system/modules/households/households.php">
                <i class="fa-solid fa-house"></i> Households
            </a>
        </li>
        
        <li class="<?= (strpos($current_dir, 'certificates') !== false) ? 'active' : ''; ?>">
            <a href="/barangay-management-system/modules/certificates/certificates.php">
                <i class="fa-solid fa-file-invoice"></i> Certificates
            </a>
        </li>
        
        <li class="<?= ($current_page == 'blotter.php' || strpos($current_dir, 'blotters') !== false) ? 'active' : ''; ?>">
            <a href="/barangay-management-system/modules/blotters/blotters.php">
                <i class="fa-solid fa-handcuffs"></i> Blotter
            </a>
        </li>
        
        <li class="<?= ($current_page == 'officials.php' || strpos($current_dir, 'officials') !== false) ? 'active' : ''; ?>">
            <a href="/barangay-management-system/modules/officials/officials.php">
                <i class="fa-solid fa-user-tie"></i> Officials
            </a>
        </li>
        
        <li class="<?= ($current_page == 'audit-logs.php' || strpos($current_dir, 'logs') !== false) ? 'active' : ''; ?>">
            <a href="/barangay-management-system/modules/reports/audit-logs.php">
                <i class="fa-solid fa-clock-rotate-left"></i> Audit Logs
            </a>
        </li>
        
        <li class="<?= ($current_page == 'settings.php' || strpos($current_dir, 'settings') !== false) ? 'active' : ''; ?>">
            <a href="/barangay-management-system/modules/settings/settings.php">
                <i class="fa-solid fa-gear"></i> Settings
            </a>
        </li>
    </ul>
</div>