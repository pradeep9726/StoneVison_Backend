<?php
require "config.php";

$owner_id = $_GET['owner_id'] ?? null;

if (!$owner_id) {
    echo json_encode([
        "status" => false,
        "message" => "Owner ID required"
    ]);
    exit;
}

$stmt = $conn->prepare("
    SELECT COUNT(*) AS unread_count
    FROM notifications
    WHERE owner_id = ? AND is_read = 0
");

$stmt->execute([$owner_id]);
$result = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode([
    "status" => true,
    "count" => (int)$result['unread_count']
]);
