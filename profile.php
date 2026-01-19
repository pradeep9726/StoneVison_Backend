<?php
// profile.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Allow-Headers: Content-Type");

require __DIR__ . "/config.php";

$mode = $_POST['mode'] ?? ($_GET['mode'] ?? '');

try {

    // ==================================================
    // GET PROFILE (by email)
    // ==================================================
    if ($mode === 'get') {

        $email = $_POST['email'] ?? ($_GET['email'] ?? '');

        if ($email === '') {
            echo json_encode([
                "status" => false,
                "message" => "email is required"
            ]);
            exit;
        }

        $stmt = $conn->prepare(
            "SELECT id, full_name, mobile, email, role, created_at
             FROM users
             WHERE email = :email
             LIMIT 1"
        );
        $stmt->execute([":email" => $email]);

        if ($stmt->rowCount() === 0) {
            echo json_encode([
                "status" => false,
                "message" => "User not found"
            ]);
            exit;
        }

        echo json_encode([
            "status"  => true,
            "message" => "Profile fetched",
            "data"    => $stmt->fetch(PDO::FETCH_ASSOC)
        ]);
        exit;
    }

  // ==================================================
// UPDATE PROFILE (by email) ✅ FIXED
// ==================================================
if ($mode === 'update') {

    $email    = $_POST['email'] ?? '';
    $fullName = $_POST['full_name'] ?? '';
    $mobile   = $_POST['mobile'] ?? '';

    if ($email === '' || $fullName === '' || $mobile === '') {
        echo json_encode([
            "status" => false,
            "message" => "email, full_name and mobile are required"
        ]);
        exit;
    }

    // 🔍 Check duplicate mobile (exclude same email)
    $check = $conn->prepare(
        "SELECT id FROM users
         WHERE mobile = :mobile
           AND email != :email"
    );
    $check->execute([
        ":mobile" => $mobile,
        ":email"  => $email
    ]);

    if ($check->rowCount() > 0) {
        echo json_encode([
            "status" => false,
            "message" => "Mobile already in use"
        ]);
        exit;
    }

    // ✅ Update profile by email
    $update = $conn->prepare(
        "UPDATE users
         SET full_name = :full_name,
             mobile    = :mobile
         WHERE email = :email"
    );

    $update->execute([
        ":full_name" => $fullName,
        ":mobile"    => $mobile,
        ":email"     => $email
    ]);

    echo json_encode([
        "status" => true,
        "message" => "Profile updated successfully"
    ]);
    exit;
}


    echo json_encode([
        "status" => false,
        "message" => "Invalid mode"
    ]);

} catch (PDOException $e) {
    echo json_encode([
        "status" => false,
        "message" => $e->getMessage()
    ]);
}
