<?php
require_once '../../config/config.php';
require_once '../../config/database.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    try {
        // DIRECT SQL TOGGLE: 
        // Kung ano man ang nakasulat (Active o active), gagawin itong Inactive/inactive.
        // Kung hindi naman, ibabalik ito sa Active/active.
        $sql = "UPDATE officials 
                SET status = IF(status LIKE 'Active%', 'Inactive', 'Active') 
                WHERE id = ?";
        
        $stmt = $pdo->prepare($sql);
        $executed = $stmt->execute([$id]);

        // DOUBLE-CHECK SAFETY NET:
        // Kung strict lowercase ENUM ('active','inactive') ang database mo at walang nabago sa itaas,
        // gagamit tayo ng pangalawang subok na purong lowercase naman.
        if ($stmt->rowCount() === 0) {
            $sql_lowercase = "UPDATE officials 
                              SET status = IF(status LIKE 'active%', 'inactive', 'active') 
                              WHERE id = ?";
            $stmt_lowercase = $pdo->prepare($sql_lowercase);
            $stmt_lowercase->execute([$id]);
        }

        header("Location: officials.php?status=success_update");
        exit();

    } catch (PDOException $e) {
        die("Database Fatal Error: " . $e->getMessage());
    }
} else {
    header("Location: officials.php");
    exit();
}