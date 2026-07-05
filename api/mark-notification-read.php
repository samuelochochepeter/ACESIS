<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

require_login();

header('Content-Type: application/json');

$input = json_decode(file_get_contents("php://input"), true);

$notification_id = isset($input['id']) ? (int)$input['id'] : 0;

if (!$notification_id) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid notification ID.'
    ]);
    exit;
}

$stmt = $pdo->prepare("
    UPDATE notifications
    SET is_read = 1
    WHERE id = ?
    AND user_id = ?
");

$stmt->execute([$notification_id, $_SESSION['user_id']]);

echo json_encode([
    'success' => true,
    'message' => 'Notification marked as read.'
]);