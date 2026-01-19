<?php
require "config.php";

// --------------------
// Input validation
// --------------------
$task_id   = $_POST['task_id']   ?? null;
$worker_id = $_POST['worker_id'] ?? null;
$owner_id  = $_POST['owner_id']  ?? null;
$remarks   = $_POST['remarks']   ?? null;

if (!$task_id || !$worker_id || !$owner_id || !$remarks) {
    echo json_encode([
        "status" => false,
        "message" => "Missing required fields"
    ]);
    exit;
}

// --------------------
// Image upload
// --------------------
$imageName = null;

if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {

    $imageName = "update_" . time() . ".jpg";

    // ✅ ABSOLUTE PATH
    $uploadDir = __DIR__ . "/uploads/work_updates/";

    // ✅ Ensure directory exists
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $destination = $uploadDir . $imageName;

    if (!move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
        echo json_encode([
            "status" => false,
            "message" => "Image upload failed"
        ]);
        exit;
    }
}

// --------------------
// 1️⃣ Save work update
// --------------------
$stmt = $conn->prepare("
    INSERT INTO work_updates (task_id, worker_id, owner_id, remarks, image_path)
    VALUES (?, ?, ?, ?, ?)
");

$stmt->execute([
    $task_id,
    $worker_id,
    $owner_id,
    $remarks,
    $imageName
]);

// --------------------
// 2️⃣ Update task status
// --------------------
$updateTask = $conn->prepare("
    UPDATE tasks
    SET status = 'Completed'
    WHERE id = ?
");
$updateTask->execute([$task_id]);

// --------------------
// 3️⃣ Fetch worker name (CRITICAL FIX)
// --------------------
$workerName = "Worker"; // ✅ fallback

$getWorker = $conn->prepare("
    SELECT full_name
    FROM users
    WHERE id = ?
    LIMIT 1
");
$getWorker->execute([$worker_id]);

$workerData = $getWorker->fetch(PDO::FETCH_ASSOC);

if ($workerData && !empty($workerData['full_name'])) {
    $workerName = $workerData['full_name'];
}

// --------------------
// 4️⃣ Create notification for owner
// --------------------
$title = "New Work Update";
$message = $workerName . " submitted update: " . $remarks;

$stmt2 = $conn->prepare("
    INSERT INTO notifications (owner_id, title, message, image_path)
    VALUES (?, ?, ?, ?)
");

$stmt2->execute([
    $owner_id,
    $title,
    $message,
    $imageName
]);

// --------------------
// Response
// --------------------
echo json_encode([
    "status" => true,
    "message" => "Update submitted successfully"
]);
