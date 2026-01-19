<?php
require_once "config.php";
header('Content-Type: application/json; charset=utf-8');

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

$site_name = trim($data["site_name"] ?? "");
$address = trim($data["address"] ?? "");
$supervisor_name = trim($data["supervisor_name"] ?? "");
$supervisor_phone = trim($data["supervisor_phone"] ?? "");

if ($site_name === "") {
  echo json_encode(["success" => false, "message" => "site_name required"]);
  exit;
}

try {
  $stmt = $conn->prepare("
    INSERT INTO work_sites (site_name, address, supervisor_name, supervisor_phone)
    VALUES (:site_name, :address, :supervisor_name, :supervisor_phone)
  ");
  $stmt->execute([
    ":site_name" => $site_name,
    ":address" => $address,
    ":supervisor_name" => $supervisor_name,
    ":supervisor_phone" => $supervisor_phone
  ]);

  echo json_encode([
    "success" => true,
    "message" => "Site created",
    "id" => intval($conn->lastInsertId())
  ]);
} catch (PDOException $e) {
  echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>
