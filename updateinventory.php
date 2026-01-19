<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require __DIR__ . "/config.php";

// ---------- REQUIRED ----------
$inventoryId = trim($_POST['inventory_id'] ?? '');
$stoneType   = trim($_POST['stone_type'] ?? '');
$size        = trim($_POST['size'] ?? '');
$quantity    = trim($_POST['quantity'] ?? '');
$location    = trim($_POST['location'] ?? '');

// ---------- VALIDATION ----------
if ($inventoryId === '' || !ctype_digit($inventoryId)) {
    echo json_encode(["status" => false, "message" => "Invalid inventory ID"]);
    exit;
}

if ($stoneType === '' || $quantity === '') {
    echo json_encode(["status" => false, "message" => "Required fields missing"]);
    exit;
}

if (!ctype_digit($quantity)) {
    echo json_encode(["status" => false, "message" => "Quantity must be a number"]);
    exit;
}

// ---------- FETCH EXISTING PHOTO ----------
try {
    $stmt = $conn->prepare("SELECT photo FROM inventories WHERE id = ?");
    $stmt->execute([(int)$inventoryId]);
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$existing) {
        echo json_encode(["status" => false, "message" => "Inventory not found"]);
        exit;
    }

    $photoFileName = $existing['photo'];
} catch (PDOException $e) {
    echo json_encode(["status" => false, "message" => $e->getMessage()]);
    exit;
}

// ---------- IMAGE UPLOAD (OPTIONAL) ----------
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
    $newPhoto = "inv_" . time() . "_" . mt_rand(1000, 9999) . "." . $ext;
    $destPath = $uploadDir . $newPhoto;

    if (!move_uploaded_file($tmpPath, $destPath)) {
        echo json_encode(["status" => false, "message" => "Failed to save image on server"]);
        exit;
    }

    // Delete old photo (if exists)
    if (!empty($photoFileName)) {
        $oldPath = $uploadDir . $photoFileName;
        if (file_exists($oldPath)) {
            @unlink($oldPath);
        }
    }

    $photoFileName = $newPhoto;
}

// ---------- UPDATE INVENTORY ----------
try {
    $stmt = $conn->prepare(
        "UPDATE inventories
         SET stone_type = ?,
             size = ?,
             quantity = ?,
             location = ?,
             photo = ?
         WHERE id = ?"
    );

    $stmt->execute([
        $stoneType,
        ($size === '' ? null : $size),
        (int)$quantity,
        ($location === '' ? null : $location),
        $photoFileName,
        (int)$inventoryId
    ]);

    echo json_encode([
        "status" => true,
        "message" => "Inventory updated successfully",
        "photo" => $photoFileName
    ]);
} catch (PDOException $e) {
    echo json_encode(["status" => false, "message" => $e->getMessage()]);
}
