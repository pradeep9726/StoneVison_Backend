<?php
// login.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require __DIR__ . "/config.php";   // must define $conn (PDO)

// Read form-data / x-www-form-urlencoded
$identifier = $_POST['identifier'] ?? '';   // email or mobile
$password  = $_POST['password'] ?? '';
$role      = $_POST['role'] ?? '';          // "Worker" or "Owner"

if ($identifier === '' || $password === '' || $role === '') {
    echo json_encode([
        "status"  => false,
        "message" => "Required fields missing"
    ]);
    exit;
}

try {
    // Login by email OR mobile + role
    $sql = "SELECT id, full_name, mobile, email, password, role
            FROM users
            WHERE (email = :ident OR mobile = :ident)
              AND role = :role
            LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':ident' => $identifier,
        ':role'  => $role
    ]);

    if ($stmt->rowCount() === 0) {
        echo json_encode([
            "status"  => false,
            "message" => "User not found"
        ]);
        exit;
    }

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // NOTE: currently password is plain text (same as signup.php)
    if ($user['password'] !== $password) {
        echo json_encode([
            "status"  => false,
            "message" => "Invalid password"
        ]);
        exit;
    }

    // Success
    echo json_encode([
        "status"  => true,
        "message" => "Login successful",
        "data"    => [
            "id"        => $user['id'],
            "full_name" => $user['full_name'],
            "mobile"    => $user['mobile'],
            "email"     => $user['email'],
            "role"      => $user['role']
        ]
    ]);

} catch (PDOException $e) {
    echo json_encode([
        "status"  => false,
        "message" => $e->getMessage()
    ]);
}
