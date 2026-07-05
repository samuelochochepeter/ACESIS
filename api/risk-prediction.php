<?php
require_once '../config/database.php';

header('Content-Type: application/json');

$hotspots = $pdo->query("
    SELECT 
        w.ward_name,
        COUNT(i.id) AS total_reports,
        AVG(i.risk_score) AS avg_risk_score,
        SUM(CASE WHEN i.risk_level IN ('critical','high') THEN 1 ELSE 0 END) AS high_risk_reports
    FROM wards w
    LEFT JOIN incidents i ON w.id = i.ward_id
    GROUP BY w.id
    ORDER BY avg_risk_score DESC, total_reports DESC
")->fetchAll(PDO::FETCH_ASSOC);

foreach ($hotspots as &$row) {
    $avg = (int)($row['avg_risk_score'] ?? 0);

    if ($avg >= 80) {
        $row['threat_level'] = 'Critical';
    } elseif ($avg >= 60) {
        $row['threat_level'] = 'High';
    } elseif ($avg >= 40) {
        $row['threat_level'] = 'Medium';
    } else {
        $row['threat_level'] = 'Low';
    }
}

echo json_encode($hotspots);