<?php
header('Content-Type: application/json; charset=utf-8');
require_once "config.php";

$mobile = isset($_POST["mobile"]) ? trim($_POST["mobile"]) : "";

if ($mobile === "") {
    echo json_encode([
        "exists" => false,
        "message" => "Mobile number is required"
    ]);
    exit;
}

try {
    $stmt = $conn->prepare("SELECT id FROM users WHERE mobile = :mobile LIMIT 1");
    $stmt->execute([":mobile" => $mobile]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        echo json_encode([
            "exists" => true,
            "message" => "Mobile verified"
        ]);
    } else {
        echo json_encode([
            "exists" => false,
            "message" => "This mobile number is not registered yet"
        ]);
    }
} catch (PDOException $e) {
    echo json_encode([
        "exists" => false,
        "message" => "Server error"
    ]);
}
?>
