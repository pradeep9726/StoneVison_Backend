<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require __DIR__ . "/config.php";

$inventoryId = trim($_POST['inventory_id'] ?? '');

if ($inventoryId === '' || !ctype_digit($inventoryId)) {
    echo json_encode([
        "status" => false,
        "message" => "Invalid inventory ID"
    ]);
    exit;
}

try {
    $stmt = $conn->prepare("DELETE FROM inventories WHERE id = ?");
    $stmt->execute([(int)$inventoryId]);

    if ($stmt->rowCount() === 0) {
        echo json_encode([
            "status" => false,
            "message" => "Inventory not found"
        ]);
        exit;
    }

    echo json_encode([
        "status" => true,
        "message" => "Inventory deleted successfully"
    ]);
} catch (PDOException $e) {
    echo json_encode([
        "status" => false,
        "message" => $e->getMessage()
    ]);
}
