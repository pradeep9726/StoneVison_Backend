<?php
// workers_list.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");

require __DIR__ . "/config.php";

try {
    // Fetch only workers (change role value if you store it differently)
    $stmt = $conn->prepare("SELECT id, full_name, mobile FROM users WHERE role = ? ORDER BY id DESC");
    $stmt->execute(["Worker"]);

    $workers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => true,
        "data" => $workers
    ]);
} catch (PDOException $e) {
    echo json_encode([
        "status" => false,
        "message" => $e->getMessage()
    ]);
}
