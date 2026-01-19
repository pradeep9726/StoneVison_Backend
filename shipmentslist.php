<?php
header('Content-Type: application/json; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', 0);

require_once "config.php";

try {

    // ============================
    // FETCH PENDING SHIPMENTS
    // ============================
    $pendingStmt = $conn->prepare("
        SELECT 
            id,
            shipment_id,
            customer_name,
            delivery_location,
            status
        FROM shipments
        WHERE status != 'Completed'
        ORDER BY id DESC
    ");
    $pendingStmt->execute();
    $pending = $pendingStmt->fetchAll(PDO::FETCH_ASSOC);

    // ============================
    // FETCH COMPLETED SHIPMENTS
    // ============================
    $completedStmt = $conn->prepare("
        SELECT 
            id,
            shipment_id,
            customer_name,
            delivery_location,
            status
        FROM shipments
        WHERE status = 'Completed'
        ORDER BY id DESC
    ");
    $completedStmt->execute();
    $completed = $completedStmt->fetchAll(PDO::FETCH_ASSOC);

    // ============================
    // RESPONSE
    // ============================
    echo json_encode([
        "success"   => true,
        "pending"   => $pending,
        "completed" => $completed
    ]);

} catch (PDOException $e) {

    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Database error: " . $e->getMessage()
    ]);
}
