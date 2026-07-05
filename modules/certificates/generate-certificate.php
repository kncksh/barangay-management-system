<?php
// --- 1. SET PROJECT ROOT PATH ---
$base_dir = $_SERVER['DOCUMENT_ROOT'] . '/barangay-management-system';

require_once $base_dir . '/config/config.php';
require_once $base_dir . '/config/database.php';

// --- 2. OFFICIAL DOMPDF AUTOLOADER ROUTING ---
$autoloader = $base_dir . '/vendor/dompdf/autoload.inc.php';
if (file_exists($autoloader)) {
    require_once $autoloader;
} else {
    die("<b>Critical System Error:</b> Hindi mahanap ang DomPDF autoloader.");
}

use Dompdf\Dompdf;
use Dompdf\Options;

// --- 3. GET AND VALIDATE PARAMETERS ---
$resident_id = 0;
if (isset($_GET['resident_id']) && !empty($_GET['resident_id'])) {
    $resident_id = intval($_GET['resident_id']);
} elseif (isset($_GET['id']) && !empty($_GET['id'])) {
    $resident_id = intval($_GET['id']);
}

if ($resident_id === 0) {
    die("Error: Resident profile record locator missing.");
}

$purpose = isset($_GET['purpose']) ? trim($_GET['purpose']) : 'General Purposes';

// Kuhanin ang uri ng sertipiko (Clearance, Indigency, o Residency)
$doc_type = isset($_GET['type']) ? trim($_GET['type']) : 'clearance';

// I-set ang pormal na pangalan base sa 'type' para sa Database at Layout Headers
$certificate_title = "Barangay Clearance";
if ($doc_type === 'indigency') {
    $certificate_title = "Certificate of Indigency";
} elseif ($doc_type === 'residency') {
    $certificate_title = "Certificate of Residency";
}

try {
    // Kuhanin ang kumpletong detalye ng residente
    $stmt = $pdo->prepare("SELECT *, TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) AS age FROM residents WHERE id = ?");
    $stmt->execute([$resident_id]);
    $resident = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$resident) {
        die("Error: Resident record parameters not found in database.");
    }

    // =========================================================================
    // 🔒 UPGRADED GLOBAL SECURITY INTERCEPTOR (Haharang sa kahit anong certificate)
    // =========================================================================
    $first_name = trim($resident['first_name']);
    $last_name = trim($resident['last_name']);
    $full_name_combined = $first_name . ' ' . $last_name;
    
    // Sobrang higpit na query gamit ang dynamic pieces para mahuli ang "Knickosh Federis"
    $blotter_check = $pdo->prepare("SELECT case_number, incident_type, status FROM blotters 
                                    WHERE (respondent_name LIKE ? OR respondent_name LIKE ? OR respondent_name = ?) 
                                    AND status IN ('Pending', 'Scheduled') 
                                    LIMIT 1");
    $blotter_check->execute(["%$first_name%", "%$last_name%", $full_name_combined]);
    $active_case = $blotter_check->fetch(PDO::FETCH_ASSOC);

    if ($active_case) {
        die("
            <div style='font-family: \"Segoe UI\", Tahoma, Geneva, Verdana, sans-serif; padding: 50px; text-align: center; background-color: #f8f9fa; min-height: 100vh; box-sizing: border-box;'>
                <div style='max-width: 600px; margin: 50px auto; background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border-top: 5px solid #dc3545;'>
                    <div style='color: #dc3545; font-size: 55px; margin-bottom: 15px;'>⚠️</div>
                    <h2 style='color: #2c3e50; margin-bottom: 10px; font-weight: 700;'>Document Request Blocked</h2>
                    <p style='color: #6c757d; font-size: 15px; margin-bottom: 25px; line-height: 1.6;'>
                        Cannot generate <strong>".$certificate_title."</strong> for <strong>".htmlspecialchars($full_name_combined)."</strong>. 
                        This resident has an active dispute or pending case recorded in the Barangay Blotter Registry.
                    </p>
                    <div style='background: #fff5f5; border: 1px solid #fecdd3; display: block; padding: 18px; border-radius: 8px; text-align: left; margin-bottom: 30px; font-size: 14px; color: #1f2937;'>
                        <div style='margin-bottom: 6px;'><strong>Case Record Number:</strong> <span style='font-family: monospace; color: #dc3545; font-weight: bold;'>".$active_case['case_number']."</span></div>
                        <div style='margin-bottom: 6px;'><strong>Incident Classification:</strong> ".htmlspecialchars($active_case['incident_type'])."</div>
                        <div><strong>Current Docket Status:</strong> <span style='background: #fef3c7; color: #d97706; padding: 2px 8px; border-radius: 12px; font-size: 12px; font-weight: bold;'>".$active_case['status']."</span></div>
                    </div>
                    <a href='javascript:void(0)' onclick='window.close();' style='text-decoration: none; background: #212529; color: white; padding: 12px 30px; border-radius: 6px; font-size: 14px; font-weight: 600; display: inline-block;'>
    Return to Module Control
</a>
                </div>
            </div>
        ");
    }
    // =========================================================================

    // Auto-generate ng Reference Key System Number para sa Security Tracker
    $ref_prefix = "BRGY-" . date('Y') . "-";
    if ($doc_type === 'indigency') { $ref_prefix = "IND-" . date('Y') . "-"; }
    elseif ($doc_type === 'residency') { $ref_prefix = "RES-" . date('Y') . "-"; }
    
    $ref_num = $ref_prefix . str_pad($resident['id'], 5, '0', STR_PAD_LEFT);

    // --- 4. ENTERPRISE ARCHIVER LOG ENGINE ---
    $check_stmt = $pdo->prepare("SELECT id FROM certificate_history WHERE reference_number = ?");
    $check_stmt->execute([$ref_num]);
    if (!$check_stmt->fetch()) {
        $hist_stmt = $pdo->prepare("INSERT INTO certificate_history (resident_id, certificate_type, purpose, reference_number, issued_by) VALUES (?, ?, ?, ?, ?)");
        $hist_stmt->execute([$resident_id, $certificate_title, $purpose, $ref_num, $_SESSION['user_id'] ?? 1]);
        
        if (function_exists('log_activity')) {
            log_activity($pdo, $_SESSION['username'] ?? 'Admin', "Generated $certificate_title for: " . $resident['last_name'], "Certificates");
        }
    }

} catch (PDOException $e) {
    die("Database Transaction Error: " . $e->getMessage());
}

// --- 5. INITIALIZE AND CONFIGURE DOMPDF ---
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true); 
$dompdf = new Dompdf($options);

// ================= ORIGINAL PRINTABLE DRAFT LAYOUT BUFFERING =================
ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $certificate_title; ?> - <?= htmlspecialchars($resident['first_name'] . ' ' . $resident['last_name']); ?></title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; line-height: 1.5; padding: 10px; }
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; border-bottom: 3px double #000; }
        .header-text { text-align: center; }
        .header-text h3, .header-text h4, .header-text p { margin: 2px 0; }
        .doc-title { text-align: center; margin-top: 30px; margin-bottom: 40px; }
        .doc-title h2 { text-transform: uppercase; font-weight: bold; letter-spacing: 2px; border-bottom: 2px solid #333; display: inline-block; padding-bottom: 5px; }
        .body-content { font-size: 15px; text-align: justify; margin-bottom: 25px; text-indent: 40px; }
        .footer-sign { width: 100%; margin-top: 70px; border-collapse: collapse; }
        .sign-space { width: 50%; text-align: center; font-size: 14px; }
        .tracker-stamp { font-size: 10px; font-family: monospace; color: #777; margin-top: 120px; border-top: 1px solid #ddd; padding-top: 5px; }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td class="header-text">
                <h4>REPUBLIC OF THE PHILIPPINES</h4>
                <h4>PROVINCE OF METRO MANILA</h4>
                <h3>BARANGAY MANAGEMENT SYSTEM CENTRE</h3>
                <p style="font-size: 11px; color: #555;">Official Automated Clearance Documentation Hub</p>
            </td>
        </tr>
    </table>

    <div class="doc-title">
        <h2><?= $certificate_title; ?></h2>
    </div>

    <div class="body-content">
        This is to certify that <strong><?= htmlspecialchars($resident['first_name'] . ' ' . ($resident['middle_name'] ?? '') . ' ' . $resident['last_name']); ?></strong>, 
        <?= htmlspecialchars($resident['age']); ?> years old, <?= htmlspecialchars($resident['civil_status']); ?>, and a citizen of the Philippines, 
        is a bona fide resident of <strong><?= htmlspecialchars($resident['purok']); ?>, Barangay <?= htmlspecialchars($resident['barangay']); ?></strong>.
    </div>

    <?php if ($doc_type === 'clearance'): ?>
        <div class="body-content">
            According to available background records dynamically updated in our regulatory systems index, the aforementioned individual has maintained exemplary standing as a peaceful and law-abiding citizen in the community, holding no recorded criminal activity or pending legal indictments up to this date.
        </div>
    <?php elseif ($doc_type === 'indigency'): ?>
        <div class="body-content">
            This further certifies that the above-named individual belongs to a low-income family or an indigent indweller within our jurisdiction area. The family or person has no visible, sustainable sources of high fiscal revenues or business networks to support absolute basic daily requirements.
        </div>
    <?php elseif ($doc_type === 'residency'): ?>
        <div class="body-content">
            Records further state that the aforementioned individual has been continually living and physically establishing residency in this community address for a substantial period of time, exhibiting good community partnership and law-abiding values.
        </div>
    <?php endif; ?>

    <div class="body-content">
        This official certification is being issued upon the request of the interested party named above for <strong><?= htmlspecialchars($purpose); ?></strong> intents and verification assessment procedures it may serve. Given this <strong><?= date('jS \of F, Y'); ?></strong>.
    </div>

    <table class="footer-sign">
        <tr>
            <td class="sign-space">
                <br><br>
                <div style="border-bottom: 1px solid #000; width: 80%; margin: 0 auto;"></div>
                <p style="margin-top: 5px; font-size: 11px; text-transform: uppercase; color: #555;">Specimen Signature of Applicant</p>
            </td>
            <td class="sign-space">
                <p style="font-weight: bold; text-transform: uppercase; margin-bottom: 0;">HON. BARANGAY CHAIRMAN</p>
                <p style="margin-top: 0; font-size: 12px; color: #555;">Punong Barangay / Executive Administrator</p>
            </td>
        </tr>
    </table>

    <div class="tracker-stamp">
        System Reference ID: <?= $ref_num; ?> | Date Generated: <?= date('Y-m-d H:i:s'); ?> (UTC+8) | Certified Enterprise Data Output
    </div>

</body>
</html>
<?php
$html = ob_get_clean();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$filename = str_replace(' ', '_', $certificate_title) . "_" . $resident['last_name'] . ".pdf";
$dompdf->stream($filename, ["Attachment" => false]);
exit();
?>  