<?php
header("Content-Type: application/json");
require __DIR__ . "/config.php";

$title        = $_POST['title'] ?? '';
$description  = $_POST['description'] ?? '';
$site         = $_POST['site_location'] ?? '';
$worker_id    = $_POST['worker_id'] ?? '';
$owner_id     = $_POST['owner_id'] ?? '';

if (
    $title === '' ||
    $worker_id === '' ||
    $owner_id === ''
) {
    echo json_encode([
        "status" => false,
        "message" => "Missing required fields"
    ]);
    exit;
}

try {
    $sql = "INSERT INTO tasks
            (title, description, site_location, worker_id, owner_id)
            VALUES
            (:title, :description, :site, :worker_id, :owner_id)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':title'       => $title,
        ':description' => $description,
        ':site'        => $site,
        ':worker_id'   => $worker_id,
        ':owner_id'    => $owner_id
    ]);

    echo json_encode([
        "status" => true,
        "message" => "Work assigned successfully"
    ]);

} catch (PDOException $e) {
    echo json_encode([
        "status" => false,
        "message" => $e->getMessage()
    ]);
}
