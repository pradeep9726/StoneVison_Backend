<?php
header('Content-Type: application/json; charset=utf-8');
require_once "config.php";

$mobile = isset($_POST["mobile"]) ? trim($_POST["mobile"]) : "";
$new_password = isset($_POST["new_password"]) ? $_POST["new_password"] : "";

if ($mobile === "" || $new_password === "") {
    echo json_encode([
        "success" => false,
        "message" => "Mobile and new_password are required"
    ]);
    exit;
}

try {
    // Optional: verify mobile exists first (better message)
    $check = $conn->prepare("SELECT id FROM users WHERE mobile = :mobile LIMIT 1");
    $check->execute([":mobile" => $mobile]);
    $row = $check->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        echo json_encode([
            "success" => false,
            "message" => "This mobile number is not registered yet"
        ]);
        exit;
    }

    $stmt = $conn->prepare("UPDATE users SET password = :pwd WHERE mobile = :mobile");
    $stmt->execute([
        ":pwd" => $new_password,
        ":mobile" => $mobile
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Password updated successfully"
    ]);
} catch (PDOException $e) {
    echo json_encode([
        "success" => false,
        "message" => "Server error"
    ]);
}
?>
