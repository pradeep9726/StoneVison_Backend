<?php
require "config.php";

$task_id = $_GET['task_id'] ?? null;

if (!$task_id) {
    echo json_encode([
        "status" => false,
        "message" => "Task ID required"
    ]);
    exit;
}

$sql = "
    SELECT 
        w.site_name,
        w.address
    FROM tasks t
    JOIN work_sites w ON t.site_location = w.id
    WHERE t.id = ?
";

$stmt = $conn->prepare($sql);
$stmt->execute([$task_id]);

$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    echo json_encode([
        "status" => false,
        "message" => "Task not found"
    ]);
    exit;
}

echo json_encode([
    "status" => true,
    "data" => $task
]);
