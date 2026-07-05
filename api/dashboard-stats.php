<?php
require_once '../config/database.php';

header('Content-Type: application/json');

$data = [];

$data['categories'] = $pdo->query("
    SELECT c.category_name AS label, COUNT(i.id) AS total
    FROM incident_categories c
    LEFT JOIN incidents i ON c.id = i.category_id
    GROUP BY c.id
")->fetchAll();

$data['risk_levels'] = $pdo->query("
    SELECT risk_level AS label, COUNT(*) AS total
    FROM incidents
    GROUP BY risk_level
")->fetchAll();

$data['statuses'] = $pdo->query("
    SELECT status AS label, COUNT(*) AS total
    FROM incidents
    GROUP BY status
")->fetchAll();

$data['wards'] = $pdo->query("
    SELECT w.ward_name AS label, COUNT(i.id) AS total
    FROM wards w
    LEFT JOIN incidents i ON w.id = i.ward_id
    GROUP BY w.id
")->fetchAll();

echo json_encode($data);