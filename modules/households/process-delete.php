<?php
require_once '../../config/config.php';
require_once '../../config/database.php';

// Kuhanin ang ID mula sa GET request string
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM households WHERE id = ?");
        $executed = $stmt->execute([$id]);

        if ($executed) {
            header("Location: households.php?status=success_delete");
            exit();
        } else {
            header("Location: households.php?error=failed_delete");
            exit();
        }
    } catch (PDOException $e) {
        die("Database Fatal Error: " . $e->getMessage());
    }
} else {
    header("Location: households.php");
    exit();
}