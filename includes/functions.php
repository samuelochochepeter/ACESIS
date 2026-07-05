<?php
function clean_input($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function generate_tracking_code() {
    return 'ACESIS-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid()), 0, 6));
}

function risk_badge($risk) {
    switch ($risk) {
        case 'critical':
            return '<span class="badge bg-danger">Critical</span>';
        case 'high':
            return '<span class="badge bg-warning text-dark">High</span>';
        case 'medium':
            return '<span class="badge bg-info text-dark">Medium</span>';
        case 'low':
            return '<span class="badge bg-success">Low</span>';
        default:
            return '<span class="badge bg-secondary">Unknown</span>';
    }
}

function status_badge($status) {
    switch ($status) {
        case 'pending':
            return '<span class="badge bg-secondary">Pending</span>';
        case 'verified':
            return '<span class="badge bg-primary">Verified</span>';
        case 'investigating':
            return '<span class="badge bg-warning text-dark">Investigating</span>';
        case 'resolved':
            return '<span class="badge bg-success">Resolved</span>';
        case 'false_alarm':
            return '<span class="badge bg-dark">False Alarm</span>';
        default:
            return '<span class="badge bg-light text-dark">Unknown</span>';
    }
}

function log_action($pdo, $user_id, $action) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

    $stmt = $pdo->prepare("
        INSERT INTO audit_logs (user_id, action, ip_address, user_agent)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->execute([$user_id, $action, $ip, $agent]);
}

function redirect($path) {
    header("Location: $path");
    exit;
}

function create_notification($pdo, $user_id, $incident_id, $title, $message) {
    $stmt = $pdo->prepare("
        INSERT INTO notifications (user_id, incident_id, title, message)
        VALUES (?, ?, ?, ?)
    ");
    return $stmt->execute([$user_id, $incident_id, $title, $message]);
}

function notify_admins_and_security($pdo, $incident_id, $title, $message) {
    $stmt = $pdo->query("
        SELECT id FROM users
        WHERE role IN ('admin', 'security')
        AND status = 'active'
    ");

    $users = $stmt->fetchAll();

    foreach ($users as $user) {
        create_notification($pdo, $user['id'], $incident_id, $title, $message);
    }
}

function get_unread_notification_count($pdo, $user_id) {
    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM notifications
        WHERE user_id = ?
        AND is_read = 0
    ");
    $stmt->execute([$user_id]);
    return $stmt->fetchColumn();
}

function calculate_risk_score($category_risk, $incident_time = null, $ward_report_count = 0) {
    $score = 0;

    if ($category_risk === 'critical') {
        $score += 80;
    } elseif ($category_risk === 'high') {
        $score += 65;
    } elseif ($category_risk === 'medium') {
        $score += 45;
    } else {
        $score += 25;
    }

    if (!empty($incident_time)) {
        $hour = (int)date('H', strtotime($incident_time));

        if ($hour >= 18 || $hour <= 5) {
            $score += 10;
        }
    }

    if ($ward_report_count >= 5) {
        $score += 10;
    } elseif ($ward_report_count >= 3) {
        $score += 5;
    }

    return min($score, 100);
}

function risk_level_from_score($score) {
    if ($score >= 80) {
        return 'critical';
    } elseif ($score >= 60) {
        return 'high';
    } elseif ($score >= 40) {
        return 'medium';
    } else {
        return 'low';
    }
}

function generate_security_recommendation($category_name, $risk_level) {
    $category = strtolower($category_name);

    if (strpos($category, 'gunshot') !== false || strpos($category, 'kidnapping') !== false || strpos($category, 'armed') !== false) {
        return "Immediate escalation required. Notify police, vigilante leadership, and community emergency contacts. Advise residents nearby to remain indoors and avoid movement until verified safe.";
    }

    if (strpos($category, 'suspicious') !== false || strpos($category, 'herd') !== false || strpos($category, 'road block') !== false) {
        return "Verify report immediately through local responders. Increase patrol presence around the reported location and monitor for repeated reports within the same ward.";
    }

    if (strpos($category, 'missing') !== false) {
        return "Confirm identity and last known location. Notify community leaders and begin coordinated search while recording witness information.";
    }

    if (strpos($category, 'fire') !== false) {
        return "Notify emergency responders and nearby residents. Evacuate vulnerable persons and prevent crowding around the incident scene.";
    }

    return "Review the report, verify the information, assign a responder, and continue monitoring the area for additional reports.";
}