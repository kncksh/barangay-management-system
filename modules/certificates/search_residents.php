<?php
require_once '../../config/database.php';
header('Content-Type: application/json');

// Kuhanin ang tinype ng user mula sa AJAX request
$search = isset($_GET['q']) ? trim($_GET['q']) : '';

try {
    if (!empty($search)) {
        // Maghanap sa database base sa First Name o Last Name
        $stmt = $pdo->prepare("SELECT id, first_name, last_name FROM residents 
                               WHERE first_name LIKE :search OR last_name LIKE :search 
                               LIMIT 10");
        $stmt->execute(['search' => "%$search%"]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        // Kung walang tinype, magpakita ng 5 pinakabagong residente bilang default pointer
        $stmt = $pdo->query("SELECT id, first_name, last_name FROM residents ORDER BY id DESC LIMIT 5");
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // I-format ang response para madaling basahin ng JavaScript
    $output = [];
    foreach ($results as $row) {
        $output[] = [
            'id' => $row['id'],
            'name' => htmlspecialchars($row['last_name'] . ', ' . $row['first_name'])
        ];
    }

    echo json_encode($output);

} catch (PDOException $e) {
    echo json_encode(['error' => true, 'message' => $e->getMessage()]);
}
?>