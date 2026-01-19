<?php
header('Content-Type: application/json; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', 0);

require_once "config.php";

// ============================================
// CHECK REQUEST METHOD
// ============================================
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(400);
    die(json_encode([
        "success" => false,
        "message" => "POST method required",
        "rowsAffected" => 0
    ]));
}

// ============================================
// GET AND VALIDATE INPUT
// ============================================
$site_id = isset($_POST["site_id"]) ? intval($_POST["site_id"]) : 0;
$site_name = trim($_POST["site_name"] ?? "");
$address = trim($_POST["address"] ?? "");
$supervisor_name = trim($_POST["supervisor_name"] ?? "");
$supervisor_phone = trim($_POST["supervisor_phone"] ?? "");

// Validate site_id
if ($site_id <= 0) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Valid site_id is required",
        "rowsAffected" => 0
    ]);
    exit;
}

// Validate site_name
if ($site_name === "") {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Site name is required",
        "rowsAffected" => 0
    ]);
    exit;
}

// ============================================
// UPDATE WORKSITE
// ============================================
try {
    $sql = "
        UPDATE work_sites
        SET site_name = :site_name,
            address = :address,
            supervisor_name = :supervisor_name,
            supervisor_phone = :supervisor_phone
        WHERE id = :id
    ";
    
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        http_response_code(500);
        die(json_encode([
            "success" => false,
            "message" => "Database error: " . $conn->error,
            "rowsAffected" => 0
        ]));
    }
    
    $stmt->execute([
        ":site_name" => $site_name,
        ":address" => $address,
        ":supervisor_name" => $supervisor_name,
        ":supervisor_phone" => $supervisor_phone,
        ":id" => $site_id
    ]);
    
    $rowsAffected = $stmt->rowCount();
    
    if ($rowsAffected > 0) {
        http_response_code(200);
        echo json_encode([
            "success" => true,
            "message" => "Worksite updated successfully",
            "rowsAffected" => $rowsAffected
        ]);
    } else {
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "message" => "Worksite not found or no changes made",
            "rowsAffected" => 0
        ]);
    }
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Database error: " . $e->getMessage(),
        "rowsAffected" => 0
    ]);
}
?>