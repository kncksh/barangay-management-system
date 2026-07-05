<?php
require_once '../../config/config.php';
require_once '../../config/database.php';

// Ensure that the request is coming via the POST method
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. Retrieve and sanitize inputs to prevent malicious scripts
    $first_name   = trim($_POST['first_name']);
    $middle_name  = trim($_POST['middle_name']);
    $last_name    = trim($_POST['last_name']);
    $birth_date   = trim($_POST['birth_date']);
    $gender       = trim($_POST['gender']);
    $civil_status = trim($_POST['civil_status']);
    $voter_status = trim($_POST['voter_status']);
    $barangay     = trim($_POST['barangay']); // Barangay name retrieved from the API
    $purok        = trim($_POST['purok']);
    $citizenship  = trim($_POST['citizenship']);
    
    // Mga Bagong Sektor Fields para sa Dashboard Counters
    $pwd_status   = trim($_POST['pwd_status'] ?? 'No');
    $solo_parent  = trim($_POST['solo_parent'] ?? 'No');

    // 2. Validation Check: Ensure required fields are not empty
    if (empty($first_name) || empty($last_name) || empty($birth_date) || empty($gender) || empty($civil_status) || empty($barangay) || empty($purok)) {
        header("Location: add-resident.php?error=empty_fields");
        exit();
    }

    try {
        // 3. AUTO-GENERATE RESIDENT NUMBER SYSTEM (Iwas sa Duplicate Entry error)
        $current_year = date('Y');
        
        // Kuhanin ang huling primary key ID mula sa talahanayan
        $stmt_check = $pdo->query("SELECT id FROM residents ORDER BY id DESC LIMIT 1");
        $last_id = $stmt_check->fetchColumn() ?: 0;
        $next_id = $last_id + 1;
        
        // Pormat: RES-2026-0001
        $resident_number = "RES-" . $current_year . "-" . str_pad($next_id, 4, '0', STR_PAD_LEFT);

        // 4. Prepare the SQL Statement with all Special Sector elements included
        $sql = "INSERT INTO residents (resident_number, first_name, middle_name, last_name, birth_date, gender, civil_status, voter_status, barangay, purok, citizenship, pwd_status, solo_parent, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Active')";
        
        $stmt = $pdo->prepare($sql);
        $executed = $stmt->execute([
            $resident_number,
            $first_name,
            $middle_name,
            $last_name,
            $birth_date,
            $gender,
            $civil_status,
            $voter_status,
            $barangay,
            $purok,
            $citizenship,
            $pwd_status,
            $solo_parent
        ]);

        if ($executed) {
            // Success! Redirect back to the main list view
            header("Location: residents.php?status=success_add");
            exit();
        } else {
            header("Location: add-resident.php?error=failed_insert");
            exit();
        }

    } catch (PDOException $e) {
        // If a database error occurs, it will be caught here beautifully
        die("Database Fatal Error: " . $e->getMessage());
    }

} else {
    // If someone tries to access this file directly via the URL, redirect them back to the form
    header("Location: add-resident.php");
    exit();
}