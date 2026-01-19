<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Log all requests
error_log("=" . str_repeat("=", 50));
error_log("📥 NEW REPORT UPLOAD REQUEST");
error_log("=" . str_repeat("=", 50));
error_log("POST: " . print_r($_POST, true));
error_log("FILES: " . print_r($_FILES, true));

// --------------------
// DATABASE CONFIG
// --------------------
$host = 'localhost';
$db   = 'visionstone';
$user = 'root';
$password = '';

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
    error_log("✅ Database connected");
} catch (PDOException $e) {
    error_log("❌ Database connection failed: " . $e->getMessage());
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed"
    ]);
    exit;
}

// --------------------
// INPUT DATA
// --------------------
$user_id     = $_POST['user_id'] ?? $_GET['user_id'] ?? null;
$stone_name  = $_POST['stone_name'] ?? null;
$finish_type = $_POST['finish_type'] ?? null;
$origin      = $_POST['origin'] ?? null;
$rating      = $_POST['rating'] ?? null;
$worker_name = $_POST['worker_name'] ?? 'Unknown';
$report_date = $_POST['report_date'] ?? date('Y-m-d');

error_log("📋 Data received:");
error_log("   user_id: $user_id");
error_log("   stone_name: $stone_name");
error_log("   finish_type: $finish_type");
error_log("   origin: $origin");
error_log("   rating: $rating");
error_log("   worker_name: $worker_name");

// --------------------
// BASIC VALIDATION
// --------------------
if (!$user_id) {
    error_log("❌ User not authenticated");
    echo json_encode([
        "success" => false,
        "message" => "User not authenticated"
    ]);
    exit;
}

if (!$stone_name || !$rating) {
    error_log("❌ Missing required data");
    echo json_encode([
        "success" => false,
        "message" => "Missing required data"
    ]);
    exit;
}

// --------------------
// IMAGE UPLOAD (FIXED)
// --------------------
$image_path = null;

if (!empty($_FILES)) {
    error_log("📁 Processing uploaded files...");
    
    // Get the first file key
    $fileKey = array_key_first($_FILES);
    error_log("   File key: $fileKey");
    
    if (isset($_FILES[$fileKey])) {
        $file = $_FILES[$fileKey];
        error_log("   Filename: " . $file['name']);
        error_log("   Error code: " . $file['error']);
        error_log("   Size: " . $file['size'] . " bytes");
        error_log("   Type: " . $file['type']);
        
        if ($file['error'] === UPLOAD_ERR_OK) {
            
            $uploadDir = "/Applications/XAMPP/htdocs/visionstone/uploads/";
            error_log("   Upload dir: $uploadDir");
            
            // Create directory if it doesn't exist
            if (!is_dir($uploadDir)) {
                if (!mkdir($uploadDir, 0777, true)) {
                    error_log("❌ Failed to create upload directory");
                    echo json_encode([
                        "success" => false,
                        "message" => "Failed to create upload directory"
                    ]);
                    exit;
                }
                error_log("✅ Created upload directory");
            }
            
            // Verify directory is writable
            if (!is_writable($uploadDir)) {
                error_log("❌ Upload directory is not writable");
                echo json_encode([
                    "success" => false,
                    "message" => "Upload directory is not writable"
                ]);
                exit;
            }
            
            $tmpPath = $file['tmp_name'];
            $originalName = $file['name'];
            
            // Generate unique filename
            $ext = pathinfo($originalName, PATHINFO_EXTENSION);
            if (!$ext) {
                $ext = "jpg";
            }
            
            $fileName = "stone_" . uniqid() . "." . $ext;
            $targetPath = $uploadDir . $fileName;
            
            error_log("   Tmp path: $tmpPath");
            error_log("   Target path: $targetPath");
            
            // ✅ FIXED: Use move_uploaded_file correctly
            if (move_uploaded_file($tmpPath, $targetPath)) {
                $image_path = "uploads/" . $fileName;
                error_log("✅ Image uploaded successfully: $image_path");
                error_log("   File size after upload: " . filesize($targetPath) . " bytes");
            } else {
                error_log("❌ move_uploaded_file failed");
                error_log("   Tmp file exists: " . (file_exists($tmpPath) ? "yes" : "no"));
                error_log("   Tmp is uploaded file: " . (is_uploaded_file($tmpPath) ? "yes" : "no"));
            }
            
        } else {
            $errorCodes = [
                UPLOAD_ERR_INI_SIZE => "File exceeds upload_max_filesize",
                UPLOAD_ERR_FORM_SIZE => "File exceeds MAX_FILE_SIZE",
                UPLOAD_ERR_PARTIAL => "File was only partially uploaded",
                UPLOAD_ERR_NO_FILE => "No file was uploaded",
                UPLOAD_ERR_NO_TMP_DIR => "Missing temp directory",
                UPLOAD_ERR_CANT_WRITE => "Failed to write file to disk",
                UPLOAD_ERR_EXTENSION => "Upload stopped by extension"
            ];
            $errorMsg = $errorCodes[$file['error']] ?? "Unknown error";
            error_log("⚠️  Upload error: $errorMsg (code: " . $file['error'] . ")");
        }
    } else {
        error_log("⚠️  File key not found in \$_FILES");
    }
} else {
    error_log("⚠️  No files in \$_FILES (empty)");
}

// --------------------
// INSERT INTO DATABASE
// --------------------
try {
    error_log("💾 Inserting into database...");
    
    $stmt = $conn->prepare("
        INSERT INTO ai_reports
        (user_id, stone_name, finish_type, origin, rating, worker_name, report_date, image_path, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");

    $stmt->execute([
        $user_id,
        $stone_name,
        $finish_type,
        $origin,
        (float)$rating,
        $worker_name,
        $report_date,
        $image_path
    ]);

    $insertId = $conn->lastInsertId();
    error_log("✅ Database insert successful (ID: $insertId)");

    if ($image_path === null) {
        error_log("⚠️  Report saved WITHOUT image");
    } else {
        error_log("✅ Report saved WITH image: $image_path");
    }

    echo json_encode([
        "success" => true,
        "message" => "Report saved successfully",
        "id" => $insertId,
        "image_path" => $image_path
    ]);

} catch (PDOException $e) {
    error_log("❌ Database error: " . $e->getMessage());
    echo json_encode([
        "success" => false,
        "message" => "Database error: " . $e->getMessage()
    ]);
}

error_log("=" . str_repeat("=", 50));
?>