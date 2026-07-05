<?php
require_once '../config/database.php';

header('Content-Type: application/json');

$stmt = $pdo->query("
    SELECT i.*, c.category_name, w.ward_name, v.village_name
    FROM incidents i
    LEFT JOIN incident_categories c ON i.category_id = c.id
    LEFT JOIN wards w ON i.ward_id = w.id
    LEFT JOIN villages v ON i.village_id = v.id
    WHERE i.latitude IS NOT NULL AND i.longitude IS NOT NULL
    ORDER BY i.created_at DESC
");

echo json_encode($stmt->fetchAll());