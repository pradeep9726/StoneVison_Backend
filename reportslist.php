<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Database configuration
$host = 'localhost';
$db = 'visionstone';
$user = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$db", $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode([
        "success" => false,
        "data" => [],
        "message" => "Database connection failed"
    ]);
    exit;
}

// Get user ID
$user_id = $_GET['user_id'] ?? $_POST['user_id'] ?? 1;

try {
    $stmt = $conn->prepare("
        SELECT stone_name, finish_type, origin, rating, worker_name, report_date, image_path
        FROM ai_reports
        WHERE user_id = ?
        ORDER BY created_at DESC
    ");
    
    $stmt->execute([$user_id]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $reports = [];
    foreach ($rows as $row) {
        $reports[] = [
            "stone_name" => $row["stone_name"],
            "finish_type" => $row["finish_type"],
            "origin" => $row["origin"],
            "rating" => (float)$row["rating"],
            "worker_name" => $row["worker_name"],
            "report_date" => $row["report_date"],
            "image_path" => $row["image_path"] ?: null
        ];
    }
    
    echo json_encode([
        "success" => true,
        "data" => $reports,
        "count" => count($reports)
    ]);
} catch (PDOException $e) {
    echo json_encode([
        "success" => false,
        "data" => [],
        "message" => "Error retrieving reports"
    ]);
}
?>