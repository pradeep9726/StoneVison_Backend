<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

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

if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(["status" => false, "message" => "Image upload failed"]);
        exit;
    }

    $tmpPath = $_FILES['photo']['tmp_name'];

    // Validate actual image
    $imgInfo = @getimagesize($tmpPath);
    if ($imgInfo === false) {
        echo json_encode(["status" => false, "message" => "Uploaded file is not a valid image"]);
        exit;
    }

    $mime = $imgInfo['mime'];
    $allowed = [
        "image/jpeg" => "jpg",
        "image/png"  => "png",
        "image/webp" => "webp"
    ];

    if (!isset($allowed[$mime])) {
        echo json_encode(["status" => false, "message" => "Only JPG, PNG, WEBP images allowed"]);
        exit;
    }

    // Folder: /visionstone/uploads/inventory/
    $uploadDir = "/Applications/XAMPP/htdocs/visionstone/uploads/inventory/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $ext = $allowed[$mime];
    $photoFileName = "inv_" . time() . "_" . mt_rand(1000, 9999) . "." . $ext;
    $destPath = $uploadDir . $photoFileName;

    if (!move_uploaded_file($tmpPath, $destPath)) {
        echo json_encode(["status" => false, "message" => "Failed to save image on server"]);
        exit;
    }
}

try {
    // ✅ NOW your table has `photo`, so insert it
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
} catch (PDOException $e) {
    echo json_encode(["status" => false, "message" => $e->getMessage()]);
}
