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
    UPDATE notifications
    SET is_read = 1
    WHERE owner_id = ?
");

$stmt->execute([$owner_id]);

echo json_encode([
    "status" => true
]);
