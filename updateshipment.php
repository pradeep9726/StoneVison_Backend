<?php
header('Content-Type: application/json; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', 0);

require_once "config.php";

// ============================================
// CHECK REQUEST METHOD
// ============================================
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "success" => false,
        "message" => "POST method required"
    ]);
    exit;
}

// ============================================
// INPUT
// ============================================
$id = intval($_POST["id"] ?? 0);
$shipment_id = trim($_POST["shipment_id"] ?? "");
$customer_name = trim($_POST["customer_name"] ?? "");
$delivery_location = trim($_POST["delivery_location"] ?? "");
$status = trim($_POST["status"] ?? "");

// ============================================
// VALIDATION
// ============================================
if ($id <= 0) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid shipment ID"
    ]);
    exit;
}

if ($shipment_id === "" || $customer_name === "" || $delivery_location === "" || $status === "") {
    echo json_encode([
        "success" => false,
        "message" => "All fields are required"
    ]);
    exit;
}

// ============================================
// UPDATE SHIPMENT
// ============================================
try {
    $sql = "
        UPDATE shipments
        SET shipment_id = :shipment_id,
            customer_name = :customer_name,
            delivery_location = :delivery_location,
            status = :status
        WHERE id = :id
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ":shipment_id" => $shipment_id,
        ":customer_name" => $customer_name,
        ":delivery_location" => $delivery_location,
        ":status" => $status,
        ":id" => $id
    ]);

    // IMPORTANT: rowCount can be 0 and still be SUCCESS
    echo json_encode([
        "success" => true,
        "message" => "Shipment updated successfully",
        "rowsAffected" => $stmt->rowCount()
    ]);

} catch (PDOException $e) {
    echo json_encode([
        "success" => false,
        "message" => "Database error: " . $e->getMessage()
    ]);
}
    