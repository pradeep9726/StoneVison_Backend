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

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode([
        'status' => false,
        'message' => 'Database connection failed: ' . $conn->connect_error,
        'data' => null
    ]);
    exit;
}

$conn->set_charset('utf8mb4');

// ============================================
// FETCH WORKSITES LIST
// ============================================
$sql = "SELECT id, site_name, address, created_at FROM work_sites ORDER BY created_at DESC";
$result = $conn->query($sql);

if (!$result) {
    echo json_encode([
        'status' => false,
        'message' => 'Query failed: ' . $conn->error,
        'data' => null
    ]);
    exit;
}

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// ============================================
// RESPONSE
// ============================================
echo json_encode([
    'status' => true,
    'message' => 'Success',
    'data' => $data
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

$conn->close();
?>