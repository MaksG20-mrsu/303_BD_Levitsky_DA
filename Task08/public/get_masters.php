<?php
$db = new PDO('sqlite:' . __DIR__ . '/../data/sto.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$service_id = (int)($_GET['service_id'] ?? 0);

if ($service_id > 0) {
    $stmt = $db->prepare("
        SELECT m.master_id, m.full_name 
        FROM master m
        JOIN master_service ms ON m.master_id = ms.master_id
        WHERE ms.service_id = ? AND m.dismissal_date IS NULL
        ORDER BY m.full_name
    ");
    $stmt->execute([$service_id]);
    $masters = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $masters = [];
}

header('Content-Type: application/json');
echo json_encode($masters);