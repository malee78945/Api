<?php
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}
include 'connect.php';

$data = json_decode(file_get_contents("php://input"), true);

$sql = "INSERT INTO bookings 
(user_id, service_id, booking_date, booking_time, price)
VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->execute([
  $data['user_id'],
  $data['service_id'],
  $data['booking_date'],
  $data['booking_time'],
  $data['price']
]);

echo json_encode([
  'status' => 'success'
]);

