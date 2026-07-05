<?php
require_once '../../config/config.php';
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Grab individual elements and clean trailing spaces
    $id           = intval($_POST['id']);
    $first_name   = trim($_POST['first_name']);
    $middle_name  = trim($_POST['middle_name']);
    $last_name    = trim($_POST['last_name']);
    $birth_date   = trim($_POST['birth_date']);
    $gender       = trim($_POST['gender']);
    $civil_status = trim($_POST['civil_status']);
    $voter_status = trim($_POST['voter_status']);
    $purok        = trim($_POST['purok']);
    $citizenship  = trim($_POST['citizenship']);

    // Address logic check: If user didn't pick a new barangay from the dropdown engine, use the old one
    $barangay = !empty($_POST['barangay']) ? trim($_POST['barangay']) : trim($_POST['old_barangay']);

    // Ensure strict validation checks
    if ($id <= 0 || empty($first_name) || empty($last_name) || empty($birth_date) || empty($gender) || empty($civil_status) || empty($barangay) || empty($purok)) {
        header("Location: edit-resident.php?id={$id}&error=empty_fields");
        exit();
    }

    try {
        // Execute the UPDATE execution sequence via Prepared SQL
        $sql = "UPDATE residents 
                SET first_name = ?, middle_name = ?, last_name = ?, birth_date = ?, gender = ?, civil_status = ?, voter_status = ?, barangay = ?, purok = ?, citizenship = ? 
                WHERE id = ?";
        
        $stmt = $pdo->prepare($sql);
        $executed = $stmt->execute([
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
            $id
        ]);

        if ($executed) {
            header("Location: residents.php?status=success_update");
            exit();
        } else {
            header("Location: edit-resident.php?id={$id}&error=failed_update");
            exit();
        }

    } catch (PDOException $e) {
        die("Database Execution Error: " . $e->getMessage());
    }

} else {
    header("Location: residents.php");
    exit();
}