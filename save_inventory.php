<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

ini_set('display_errors', 0);
error_reporting(E_ALL);

require __DIR__ . "/config.php";

$stoneType = trim($_POST['stone_type'] ?? '');
$size      = trim($_POST['size'] ?? '');
$quantity  = trim($_POST['quantity'] ?? '');
$location  = trim($_POST['location'] ?? '');

if ($stoneType === '' || $quantity === '') {
    echo json_encode(["status" => false, "message" => "Required fields missing"]);
    exit;
}

if (!ctype_digit($quantity)) {
    echo json_encode(["status" => false, "message" => "Quantity must be a number"]);
    exit;
}

// ---------- IMAGE UPLOAD (optional) ----------
$photoFileName = null;

if (!empty($_FILES)) {

    $fileKey = array_key_first($_FILES);

    if ($_FILES[$fileKey]['error'] === UPLOAD_ERR_OK) {

        $tmpPath = $_FILES[$fileKey]['tmp_name'];

        $imgInfo = @getimagesize($tmpPath);
        if ($imgInfo === false) {
            echo json_encode(["status" => false, "message" => "Invalid image"]);
            exit;
        }

        $mime = $imgInfo['mime'];
        $allowed = [
            "image/jpeg" => "jpg",
            "image/png"  => "png",
            "image/webp" => "webp"
        ];

        if (!isset($allowed[$mime])) {
            echo json_encode(["status" => false, "message" => "Unsupported image format"]);
            exit;
        }

        $uploadDir = __DIR__ . "/uploads/inventory/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $photoFileName = "inv_" . uniqid() . "." . $allowed[$mime];
        $destPath = $uploadDir . $photoFileName;

        if (!move_uploaded_file($tmpPath, $destPath)) {
            echo json_encode(["status" => false, "message" => "Image save failed"]);
            exit;
        }
    }
}

try {
    $stmt = $conn->prepare(
        "INSERT INTO inventories (stone_type, size, quantity, location, photo)
         VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        $stoneType,
        ($size === '' ? null : $size),
        (int)$quantity,
        ($location === '' ? null : $location),
        $photoFileName
    ]);

    echo json_encode([
        "status" => true,
        "message" => "Inventory saved",
        "id" => (int)$conn->lastInsertId(),
        "photo" => $photoFileName
    ]);
    exit;

} catch (PDOException $e) {
    error_log("Inventory DB error: " . $e->getMessage());
    echo json_encode([
        "status" => false,
        "message" => "Database error"
    ]);
    exit;
}
