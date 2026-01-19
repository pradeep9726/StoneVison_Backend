<?php
require_once "config.php";

$shipment_id = $_POST['shipment_id'] ?? '';
$customer_name = $_POST['customer_name'] ?? '';
$delivery_location = $_POST['delivery_location'] ?? '';
$status = $_POST['status'] ?? '';

if (
    empty($shipment_id) ||
    empty($customer_name) ||
    empty($delivery_location) ||
    empty($status)
) {
    echo json_encode([
        "success" => false,
        "message" => "All fields are required"
    ]);
    exit;
}

try {
    $stmt = $conn->prepare(
        "INSERT INTO shipments 
        (shipment_id, customer_name, delivery_location, status)
        VALUES (:shipment_id, :customer_name, :delivery_location, :status)"
    );

    $stmt->execute([
        ":shipment_id" => $shipment_id,
        ":customer_name" => $customer_name,
        ":delivery_location" => $delivery_location,
        ":status" => $status
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Shipment created successfully"
    ]);

} catch (PDOException $e) {
    echo json_encode([
        "success" => false,
        "message" => "Failed to create shipment"
    ]);
}
?>
