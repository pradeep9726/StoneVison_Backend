<?php
//signup.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require __DIR__ . "/config.php";

/* Read FORM-DATA */
$fullName = $_POST['full_name'] ?? '';
$mobile   = $_POST['mobile'] ?? '';
$email    = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$role     = $_POST['role'] ?? '';

/* Validation */
if ($fullName === '' || $password === '' || $role === '') {
    echo json_encode([
        "status" => false,
        "message" => "Required fields missing"
    ]);
    exit;
}

if ($email === '' && $mobile === '') {
    echo json_encode([
        "status" => false,
        "message" => "Email or Mobile is required"
    ]);
    exit;
}

try {
    /* Check if email or mobile already exists */
    $check = $conn->prepare(
        "SELECT id FROM users WHERE email = ? OR mobile = ?"
    );
    $check->execute([$email, $mobile]);

    if ($check->rowCount() > 0) {
        echo json_encode([
            "status" => false,
            "message" => "Email or Mobile already registered"
        ]);
        exit;
    }

    /* Insert user (PLAIN TEXT PASSWORD) */
    $stmt = $conn->prepare(
        "INSERT INTO users (full_name, mobile, email, password, role)
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->execute([
        $fullName,
        $mobile,
        $email,
        $password,
        $role
    ]);

    echo json_encode([
        "status" => true,
        "message" => "Signup successful"
    ]);

} catch (PDOException $e) {
    echo json_encode([
        "status" => false,
        "message" => $e->getMessage()
    ]);
}
