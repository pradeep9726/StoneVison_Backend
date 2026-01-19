<?php
header('Content-Type: application/json; charset=utf-8');

$host = "localhost";
$dbname = "visionstone";
$user = "root";
$pass = "";

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    echo json_encode([
        "exists" => false,
        "success" => false,
        "message" => "Database connection failed"
    ]);
    exit;
}
?>
