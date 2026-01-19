<?php
header('Content-Type: application/json');

// Test if the connection works
try {
    // Replace with your actual database credentials
    $host = 'localhost';
    $db = 'your_database_name';
    $user = 'root';  // or your username
    $pass = '';      // or your password
    
    $conn = new mysqli($host, $user, $pass, $db);
    
    if ($conn->connect_error) {
        http_response_code(500);
        echo json_encode([
            'status' => false,
            'message' => 'Database connection failed: ' . $conn->connect_error
        ]);
        exit;
    }
    
    // Test query
    $sql = "SELECT * FROM work_sites LIMIT 5";
    $result = $conn->query($sql);
    
    if ($result) {
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        
        echo json_encode([
            'status' => true,
            'data' => $data,
            'message' => 'Success'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'status' => false,
            'message' => 'Query error: ' . $conn->error
        ]);
    }
    
    $conn->close();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => false,
        'message' => 'Exception: ' . $e->getMessage()
    ]);
}
?>
