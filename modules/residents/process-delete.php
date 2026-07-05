<?php
require_once '../../config/config.php';
require_once '../../config/database.php';

// Siguraduhing may valid ID na ipinasa sa URL query string
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    try {
        // Ihanda ang pagbura gamit ang safe parameters
        $stmt = $pdo->prepare("DELETE FROM residents WHERE id = ?");
        $deleted = $stmt->execute([$id]);

        if ($deleted) {
            header("Location: residents.php?status=success_delete");
            exit();
        } else {
            header("Location: residents.php?error=failed_delete");
            exit();
        }

    } catch (PDOException $e) {
        die("Database Fatal Error on Delete Action: " . $e->getMessage());
    }
} else {
    header("Location: residents.php");
    exit();
}