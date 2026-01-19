<?php
require "config.php";

$owner_id = $_GET['owner_id'] ?? null;

if (!$owner_id) {
    echo json_encode([
        "status" => false,
        "data" => []
    ]);
    exit;
}

// -----------------------------
// 1️⃣ DELETE notifications older than 4 days
// -----------------------------
$cleanup = $conn->prepare("
    DELETE FROM notifications
    WHERE created_at < NOW() - INTERVAL 4 DAY
");
$cleanup->execute();

// -----------------------------
// 2️⃣ FETCH remaining notifications (sorted)
// -----------------------------
$stmt = $conn->prepare("
    SELECT *
    FROM notifications
    WHERE owner_id = ?
    ORDER BY created_at DESC
");
$stmt->execute([$owner_id]);

echo json_encode([
    "status" => true,
    "data" => $stmt->fetchAll(PDO::FETCH_ASSOC)
]);
