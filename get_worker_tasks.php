<?php
header("Content-Type: application/json");
require __DIR__ . "/config.php";

$worker_id = $_GET['worker_id'] ?? '';

if ($worker_id === '') {
    echo json_encode([
        "status" => false,
        "message" => "Worker ID required"
    ]);
    exit;
}

try {
    $sql = "
        SELECT
            id,
            title,
            site_location,
            status,
            assigned_date,
            owner_id
        FROM tasks
        WHERE worker_id = :worker_id
          AND status = 'Pending'
        ORDER BY assigned_date DESC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':worker_id' => $worker_id
    ]);

    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => true,
        "data" => $tasks
    ]);

} catch (PDOException $e) {
    echo json_encode([
        "status" => false,
        "message" => $e->getMessage()
    ]);
}
