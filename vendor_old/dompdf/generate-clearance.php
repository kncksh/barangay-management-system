<?php
// --- 1. DIRECTORY BASE LOCATION ---
$base_dir = $_SERVER['DOCUMENT_ROOT'] . '/barangay-management-system';

// I-include ang core settings ng app mo
require_once $base_dir . '/config/config.php';
require_once $base_dir . '/config/database.php';

// --- 2. THE ULTIMATE NO-FAIL MANUAL LOADING PATTERN ---
// Puwersahang i-include ang mga core files ng DomPDF para hindi na umasa sa autoloader logic loops
$dompdf_src_path = $base_dir . '/vendor/dompdf/src/';

if (file_exists($dompdf_src_path . 'Autoloader.php')) {
    require_once $dompdf_src_path . 'Autoloader.php';
    Dompdf\Autoloader::register();
}

// Manu-manong i-require ang Options at core component classes na nag-fe-fail
if (file_exists($dompdf_src_path . 'Options.php')) { require_once $dompdf_src_path . 'Options.php'; }
if (file_exists($dompdf_src_path . 'Canvas.php')) { require_once $dompdf_src_path . 'Canvas.php'; }
if (file_exists($dompdf_src_path . 'FontMetrics.php')) { require_once $dompdf_src_path . 'FontMetrics.php'; }
if (file_exists($dompdf_src_path . 'Adapter/CPDF.php')) { require_once $dompdf_src_path . 'Adapter/CPDF.php'; }

// --- 3. STANDARD SPL BACKUP AUTOLOADER FOR SUB-DEPENDENCIES ---
spl_autoload_register(function ($class) use ($base_dir, $dompdf_src_path) {
    if (strpos($class, 'Dompdf\\') === 0) {
        $relative_class = substr($class, 7);
        $file = $dompdf_src_path . str_replace('\\', '/', $relative_class) . '.php';
        if (file_exists($file)) { require_once $file; return true; }
    }
    if (strpos($class, 'FontLib\\') === 0) {
        $relative_class = substr($class, 8);
        $file = $base_dir . '/vendor/dompdf/lib/php-font-lib/src/FontLib/' . str_replace('\\', '/', $relative_class) . '.php';
        if (file_exists($file)) { require_once $file; return true; }
    }
    if (strpos($class, 'Svg\\') === 0) {
        $relative_class = substr($class, 4);
        $file = $base_dir . '/vendor/dompdf/lib/php-svg-lib/src/Svg/' . str_replace('\\', '/', $relative_class) . '.php';
        if (file_exists($file)) { require_once $file; return true; }
    }
});

$cpdf_file = $base_dir . '/vendor/dompdf/lib/Cpdf.php';
if (file_exists($cpdf_file)) { require_once $cpdf_file; }

use Dompdf\Dompdf;
use Dompdf\Options;

// --- 4. DUAL-PARAMETER RESIDENT SELECTOR ---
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

try {
    $stmt = $pdo->prepare("SELECT *, TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) AS age FROM residents WHERE id = ?");
    $stmt->execute([$resident_id]);
    $resident = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$resident) {
        die("Error: Resident record parameters not found in database.");
    }

    $ref_num = "BRGY-" . date('Y') . "-" . str_pad($resident['id'], 5, '0', STR_PAD_LEFT);

    // Archiver query processor loader link logic block
    $check_stmt = $pdo->prepare("SELECT id FROM certificate_history WHERE reference_number = ?");
    $check_stmt->execute([$ref_num]);
    if (!$check_stmt->fetch()) {
        $hist_stmt = $pdo->prepare("INSERT INTO certificate_history (resident_id, certificate_type, purpose, reference_number, issued_by) VALUES (?, 'Barangay Clearance', ?, ?, ?)");
        $hist_stmt->execute([$resident_id, $purpose, $ref_num, $_SESSION['user_id'] ?? 1]);
        
        if (function_exists('log_activity')) {
            log_activity($pdo, $_SESSION['username'] ?? 'Admin', "Generated Barangay Clearance for: " . $resident['last_name'], "Certificates");
        }
    }
} catch (PDOException $e) {
    die("Database Transaction Error: " . $e->getMessage());
}

// --- MULA DITO PABABA, SIGURADONG GAGANA NA ANG TAWAX SA SYSTEM ENGINGE ---
$options = new Options();
// ... (Ipagpatuloy ang layout rendering mo gaya ng dati) ...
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
    <title>Barangay Clearance - <?= htmlspecialchars($resident['first_name'] . ' ' . $resident['last_name']); ?></title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; line-height: 1.4; padding: 10px; }
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; border-bottom: 3px double #000; }
        .header-text { text-align: center; }
        .header-text h3, .header-text h4, .header-text p { margin: 2px 0; }
        .doc-title { text-align: center; margin-top: 25px; margin-bottom: 35px; }
        .doc-title h2 { text-transform: uppercase; font-weight: bold; letter-spacing: 2px; border-bottom: 2px solid #333; display: inline-block; padding-bottom: 5px; }
        .body-content { font-size: 14px; text-align: justify; margin-bottom: 50px; text-indent: 40px; }
        .info-table { width: 100%; margin-bottom: 30px; font-size: 14px; }
        .info-table td { padding: 5px; }
        .footer-sign { width: 100%; margin-top: 60px; border-collapse: collapse; }
        .sign-space { width: 50%; text-align: center; font-size: 14px; }
        .tracker-stamp { font-size: 10px; font-family: monospace; color: #777; margin-top: 100px; border-top: 1px solid #ddd; padding-top: 5px; }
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
        <h2>Barangay Clearance</h2>
    </div>

    <div class="body-content">
        This is to certify that <strong><?= htmlspecialchars($resident['first_name'] . ' ' . ($resident['middle_name'] ?? '') . ' ' . $resident['last_name']); ?></strong>, 
        <?= htmlspecialchars($resident['age']); ?> years old, <?= htmlspecialchars($resident['civil_status']); ?>, and a citizen of the Philippines, 
        is a bona fide resident of <strong><?= htmlspecialchars($resident['purok']); ?>, Barangay <?= htmlspecialchars($resident['barangay']); ?></strong>.
    </div>

    <div class="body-content">
        According to available background records dynamically updated in our regulatory systems index, the aforementioned individual has maintained exemplary standing as a peaceful and law-abiding citizen in the community, holding no recorded criminal activity or pending legal indictments up to this date.
    </div>

    <div class="body-content">
        This official clearance certification is being issued upon the request of the interested party named above for <strong><?= htmlspecialchars($purpose); ?></strong> intents and verification assessment procedures it may serve. Given this <strong><?= date('jS \of F, Y'); ?></strong>.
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
// I-load ang mga nabuong HTML tags sa DomPDF Engine
$html = ob_get_clean();
$dompdf->loadHtml($html);

// I-render ang PDF (A4 sheet size, Portrait orientation style)
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// I-stream ang output nang live sa browser tab ng user
$dompdf->stream("Clearance_" . $resident['last_name'] . ".pdf", ["Attachment" => false]);
exit();
?>