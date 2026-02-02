<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include 'connect.php';

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'] ?? 0;
$status = $data['status'] ?? '';

if (!$id || !$status) {
    echo json_encode(['status' => 'error']);
    exit;
}

$stmt = $conn->prepare("
  UPDATE payments
  SET payment_status = ?
  WHERE id = ?
");
$stmt->execute([$status, $id]);

echo json_encode(['status' => 'success']);
