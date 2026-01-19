<?php
header('Content-Type: application/json; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', 0);

// ============================================
// DATABASE CONFIG
// ============================================
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'visionstone';

try {
    // ✅ FIXED: Variable names match
    $conn = new mysqli($host, $user, $password, $dbname);
    
    if ($conn->connect_error) {
        http_response_code(500);
        die(json_encode([
            'success' => false,
            'message' => 'Database connection failed: ' . $conn->connect_error,
            'site' => null
        ]));
    }
    
    $conn->set_charset('utf8mb4');
    
    // ============================================
    // GET SITE ID FROM REQUEST
    // ============================================
    $site_id = isset($_GET['site_id']) ? (int)$_GET['site_id'] : 0;
    
    if ($site_id <= 0) {
        http_response_code(400);
        die(json_encode([
            'success' => false,
            'message' => 'Invalid site_id parameter',
            'site' => null
        ]));
    }
    
    // ============================================
    // FETCH SITE DETAILS
    // ============================================
    // ✅ FIXED: Use prepared statement to prevent SQL injection
    $sql = "SELECT * FROM work_sites WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        http_response_code(500);
        die(json_encode([
            'success' => false,
            'message' => 'Query preparation failed: ' . $conn->error,
            'site' => null
        ]));
    }
    
    $stmt->bind_param("i", $site_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if (!$result) {
        http_response_code(500);
        die(json_encode([
            'success' => false,
            'message' => 'Query execution failed: ' . $stmt->error,
            'site' => null
        ]));
    }
    
    // ============================================
    // CHECK IF SITE EXISTS
    // ============================================
    if ($result->num_rows === 0) {
        http_response_code(404);
        die(json_encode([
            'success' => false,
            'message' => 'Work site not found',
            'site' => null
        ]));
    }
    
    $row = $result->fetch_assoc();
    
    // ============================================
    // FORMAT RESPONSE
    // ============================================
    // ✅ FIXED: Match the exact keys from Swift model
    $siteData = [
        'id' => (int)$row['id'],
        'name' => $row['site_name'] ?? '',
        'placeShort' => $row['place_short'] ?? '',
        'fullAddress' => $row['address'] ?? '',
        'supervisorName' => $row['supervisor_name'] ?? 'N/A',
        'supervisorPhone' => $row['supervisor_phone'] ?? 'N/A',
        'workersCount' => (int)($row['workers_count'] ?? 0),
        'activeCount' => (int)($row['active_count'] ?? 0),
        'doneCount' => (int)($row['done_count'] ?? 0),
        'workers' => $row['workers'] ? json_decode($row['workers'], true) : []
    ];
    
    // ============================================
    // SUCCESS RESPONSE
    // ============================================
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Site details loaded successfully',
        'site' => $siteData
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    
    $result->free();
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage(),
        'site' => null
    ]);
}
?>