<?php
require_once '../../config/database.php';

header('Content-Type: application/json');

if (!isset($_GET['household_id'])) {
    echo json_encode(['success' => false, 'message' => 'Parameter reference key missing.']);
    exit;
}

$household_id = intval($_GET['household_id']);

try {
    // Kuhanin ang mga miyembro na naka-link sa household na ito
    $stmt = $pdo->prepare("SELECT id, first_name, last_name, resident_number, birth_date, gender, civil_status 
                           FROM residents 
                           WHERE household_id = ? 
                           ORDER BY last_name ASC");
    $stmt->execute([$household_id]);
    $members = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'data' => $members]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database operation error tracker thrown.']);
}
exit;