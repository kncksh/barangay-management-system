<?php
require_once '../../config/config.php';
require_once '../../config/database.php';

// Siguraduhing nanggaling sa POST method ang request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. Kuhanin at linisin ang mga inputs gamit ang eksaktong database columns mo
    $household_number = trim($_POST['household_number']);
    $head_id          = intval($_POST['head_id']);
    $address          = trim($_POST['address']);
    $purok            = trim($_POST['purok']);
    $income           = floatval($_POST['income']);
    $house_type       = trim($_POST['house_type']);
    $water_source     = trim($_POST['water_source']);
    $electricity      = trim($_POST['electricity']);
    $remarks          = trim($_POST['remarks']);

    // 2. Validation Check: Siguraduhing may laman ang mga required fields
    if (empty($household_number) || $head_id <= 0 || empty($address) || empty($purok) || empty($house_type) || empty($water_source) || empty($electricity)) {
        header("Location: add-household.php?error=empty_fields");
        exit();
    }

    try {
        // 3. Ihanda ang SQL Statement gamit ang iyong mga bagong columns
        $sql = "INSERT INTO households (household_number, head_id, address, purok, income, house_type, water_source, electricity, remarks) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        $executed = $stmt->execute([
            $household_number,
            $head_id,
            $address,
            $purok,
            $income,
            $house_type,
            $water_source,
            $electricity,
            $remarks
        ]);

        if ($executed) {
            // Success! Ibalik sa main household list
            header("Location: households.php?status=success_add");
            exit();
        } else {
            header("Location: add-household.php?error=failed_insert");
            exit();
        }

    } catch (PDOException $e) {
        // Sakaling may isyu sa database architecture, ipapakita ang error
        die("Database Fatal Error: " . $e->getMessage());
    }

} else {
    // Kapag sinubukang i-access nang direkta sa URL
    header("Location: add-household.php");
    exit();
}