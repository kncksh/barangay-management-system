<?php
require_once '../../config/config.php';
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $id     = intval($_POST['blotter_id']);
    $status = trim($_POST['status']);

    // Siguraduhing valid ang status at may ID na kasama
    if ($id <= 0 || empty($status)) {
        header("Location: blotters.php?error=invalid_action");
        exit();
    }

    try {
        // I-update ang status ng Blotter record gamit ang Prepared Statement
        $sql = "UPDATE blotters SET status = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $executed = $stmt->execute([$status, $id]);

        if ($executed) {
            header("Location: blotters.php?status=success_update");
            exit();
        } else {
            header("Location: blotters.php?error=failed_update");
            exit();
        }

    } catch (PDOException $e) {
        die("Database Fatal Error: " . $e->getMessage());
    }

} else {
    header("Location: blotters.php");
    exit();
}