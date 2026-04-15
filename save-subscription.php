<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['endpoint'], $data['keys']['p256dh'], $data['keys']['auth'])) {
    http_response_code(400);
    exit;
}

$endpoint = $data['endpoint'];
$p256dh = $data['keys']['p256dh'];
$auth = $data['keys']['auth'];
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

try {
    $stmt = $pdo->prepare("
        INSERT INTO push_subscriptions (user_id, role, endpoint, p256dh, auth)
        VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE 
            p256dh = VALUES(p256dh),
            auth = VALUES(auth),
            endpoint = VALUES(endpoint)
    ");
    $stmt->execute([$user_id, $role, $endpoint, $p256dh, $auth]);

    http_response_code(200);
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    error_log("Push подписка: " . $e->getMessage());
    http_response_code(500);
}
?>