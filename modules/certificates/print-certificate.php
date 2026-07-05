<?php
// Umakyat ng dalawang folder para makuha ang system configurations at database
require_once '../../config/config.php';
// Siguraduhing may session tracker at authenticated ang user
if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access. Please log in.");
}

// Kuhanin ang ID ng certificate mula sa URL query string
$cert_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($cert_id === 0) {
    die("Invalid Certificate ID Specified.");
}

// Kuhanin ang kumpletong detalye ng Certificate at ng Resident mula sa database
try {
    // Siguraduhing ang $pdo variable mo ay accessible mula sa config/database include
    require_once '../../config/database.php'; 
    
    $stmt = $pdo->prepare("SELECT c.*, r.first_name, r.middle_name, r.last_name, r.civil_status, r.citizenship, r.birth_date, r.purok, r.voter_status 
                           FROM certificates c 
                           JOIN residents r ON c.resident_id = r.id 
                           WHERE c.id = ?");
    $stmt->execute([$cert_id]);
    $cert = $stmt->fetch();

    if (!$cert) {
        die("Error: Certificate record not found in the archival system.");
    }

    // Kalkulahin ang edad ng residente
    $birthDate = new DateTime($cert->birth_date);
    $today = new DateTime('2026-06-29'); // Kasalukuyang System Date
    $age = $today->diff($birthDate)->y;

} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print - <?= htmlspecialchars($cert->certificate_type); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* 🖨️ PRINT DESIGN ENGINE RULES */
        * { box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #ffffff;
            color: #000000;
            margin: 0;
            padding: 0;
        }
        
        .cert-container {
            width: 8.5in;
            height: 11in;
            padding: 0.5in;
            margin: 0 auto;
            position: relative;
            background: #fff;
        }

        /* Border frame para sa pormalidad ng certificate */
        .cert-border {
            border: 4px double #0F4C81;
            height: 100%;
            padding: 25px;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        /* Header Layout: Logo at Pangalan ng Barangay */
        .cert-header {
            text-align: center;
            border-bottom: 2px solid #0F4C81;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        .cert-header h5 {
            margin: 0;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 500;
        }
        .cert-header h4 {
            margin: 3px 0;
            font-size: 1.15rem;
            font-weight: 700;
            color: #0F4C81;
        }
        .cert-header h2 {
            font-family: 'Cinzel', serif;
            margin: 15px 0 5px 0;
            font-size: 2rem;
            color: #0A365C;
            letter-spacing: 2px;
        }

        /* Workspace Grid Split: Kaliwa (Officials) | Kanan (Content Area) */
        .cert-body-layout {
            display: flex;
            flex-grow: 1;
        }

        /* Kaliwang Column para sa listahan ng mga Opisyal */
        .sidebar-officials {
            width: 30%;
            border-right: 1px solid #E2E8F0;
            padding-right: 15px;
            font-size: 0.8rem;
        }
        .official-title {
            font-weight: 700;
            color: #0F4C81;
            text-transform: uppercase;
            margin-top: 15px;
            margin-bottom: 2px;
        }
        .official-name {
            font-weight: 500;
            color: #2D3748;
            margin-bottom: 10px;
        }

        /* Kanang Column para sa mismong nilalaman ng Dokumento */
        .main-cert-content {
            width: 70%;
            padding-left: 30px;
            display: flex;
            flex-direction: column;
        }
        .cert-title-display {
            text-align: center;
            font-family: 'Cinzel', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: #0A365C;
            margin-bottom: 35px;
            margin-top: 10px;
            text-transform: uppercase;
            text-decoration: underline;
        }
        .cert-text-paragraph {
            font-size: 1rem;
            line-height: 1.8;
            text-align: justify;
            text-indent: 0.5in;
            margin-bottom: 25px;
        }
        
        /* Clear Highlight Fields */
        .highlight-field {
            font-weight: 700;
            text-transform: uppercase;
            color: #000;
            border-bottom: 1px solid #000;
            padding: 0 4px;
        }

        /* Footer Metadata Tracker and Signatures */
        .cert-footer-meta {
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            font-size: 0.85rem;
        }
        .meta-details {
            line-height: 1.6;
        }
        .signature-box {
            text-align: center;
            width: 220px;
        }
        .signature-line {
            border-top: 1px solid #000;
            margin-top: 45px;
            padding-top: 5px;
            font-weight: 700;
            text-transform: uppercase;
        }

        /* Hide controllers during physical printing */
        @media print {
            .no-print-zone { display: none !important; }
            body { margin: 0; padding: 0; }
            .cert-container { padding: 0; margin: 0; }
        }
    </style>
</head>
<body>

<div class="no-print-zone text-center py-3 bg-dark d-flex justify-content-center gap-2" style="position: sticky; top:0; z-index:9999;">
    <button onclick="window.print();" class="btn btn-sm btn-success px-4 text-white fw-bold" style="background:#2ECC71; border:none; padding: 8px 16px; border-radius:5px; cursor:pointer;">
        <i class="fa-solid fa-print me-1"></i> Trigger Print Setup
    </button>
    <button onclick="window.close();" class="btn btn-sm btn-secondary px-3 text-white" style="background:#718096; border:none; padding: 8px 16px; border-radius:5px; cursor:pointer;">
        Close Window
    </button>
</div>

<div class="cert-container">
    <div class="cert-border">
        
        <div class="cert-header">
            <h5>Republic of the Philippines</h5>
            <h5>Province of Metro Manila</h5>
            <h4>CITY OF CALOOCAN</h4>
            <h2>BARANGAY MANAGEMENT OFFICE</h2>
        </div>

        <div class="cert-body-layout">
            
            <div class="sidebar-officials">
                <div style="text-align:center; font-weight:700; border-bottom:1px solid #0F4C81; padding-bottom:5px; margin-bottom:10px; color:#0A365C;">BARANGAY COUNCIL</div>
                
                <div class="official-title">Barangay Captain</div>
                <div class="official-name">Hon. Juan Dela Cruz Jr.</div>

                <div class="official-title">Kagawad Councilors</div>
                <div class="official-name">Hon. Maria A. Santos</div>
                <div class="official-name">Hon. Pedro S. Mendoza</div>
                <div class="official-name">Hon. Ricardo G. Reyes</div>
                <div class="official-name">Hon. Elena V. Diaz</div>
                <div class="official-name">Hon. Antonio T. Ramos</div>
                <div class="official-name">Hon. Sofia L. Castro</div>

                <div class="official-title">SK Chairperson</div>
                <div class="official-name">Hon. Christian D. Villanueva</div>

                <div class="official-title">Secretary</div>
                <div class="official-name">John Doe, EnP</div>

                <div class="official-title">Treasurer</div>
                <div class="official-name">Jane Smith, CPA</div>
            </div>

            <div class="main-cert-content">
                <div class="cert-title-display">
                    <?= htmlspecialchars($cert->certificate_type); ?>
                </div>

                <div class="cert-text-paragraph">
                    TO WHOM IT MAY CONCERN:
                </div>

                <div class="cert-text-paragraph">
                    This is to certify that <span class="highlight-field"><?= htmlspecialchars($cert->first_name . ' ' . $cert->middle_name . ' ' . $cert->last_name); ?></span>, 
                    <span class="highlight-field"><?= $age; ?></span> years old, with civil status <span class="highlight-field"><?= htmlspecialchars($cert->civil_status); ?></span>, 
                    and a citizen of <span class="highlight-field"><?= htmlspecialchars($cert->citizenship); ?></span>, is a bona fide resident of 
                    <span class="highlight-field">Purok <?= htmlspecialchars($cert->purok); ?></span>, Barangay Caloocan City.
                </div>

                <div class="cert-text-paragraph">
                    According to records available in this office, the aforementioned individual has an exemplary moral standing in the community and has no derogatory or pending criminal cases filed against them as of this date.
                </div>

                <div class="cert-text-paragraph">
                    This clearance/certification is being issued upon the request of the interested party for the purpose of: <span class="highlight-field" style="text-transform:none;"><?= htmlspecialchars($cert->purpose); ?></span>.
                </div>

                <div class="cert-text-paragraph">
                    Given this <span class="highlight-field"><?= date('jS'); ?></span> day of <span class="highlight-field"><?= date('F, Y'); ?></span> at the Office of the Barangay Chairman.
                </div>

                <div class="cert-footer-meta">
                    <div class="meta-details">
                        <strong>Control No:</strong> <?= htmlspecialchars($cert->certificate_no); ?><br>
                        <strong>O.R. Number:</strong> <?= htmlspecialchars($cert->or_number); ?><br>
                        <strong>Amount Paid:</strong> ₱<?= number_format($cert->amount_paid, 2); ?><br>
                        <strong>Issued By:</strong> <?= htmlspecialchars($cert->issued_by); ?>
                    </div>
                    
                    <div class="signature-box">
                        <div class="signature-line">
                            Hon. Juan Dela Cruz Jr.
                            <span style="display:block; font-size:0.75rem; font-weight:400; color:#718096; margin-top:2px; text-transform:none;">Barangay Chairman</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<script>
    // Awtomatikong buksan ang windows system print screen pagka-load ng page
    window.onload = function() {
        setTimeout(function() {
            window.print();
        }, 500);
    };
</script>
</body>
</html>