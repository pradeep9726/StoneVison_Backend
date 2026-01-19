<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require __DIR__ . "/config.php";

try {
    $stmt = $conn->prepare(
    "SELECT id, stone_type, size, quantity, location, photo, created_at
     FROM inventories
     ORDER BY id DESC"
);

    $stmt->execute();

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => true,
        "data" => $data
    ]);
} catch (PDOException $e) {
    echo json_encode([
        "status" => false,
        "data" => [],
        "message" => $e->getMessage()
    ]);
}
