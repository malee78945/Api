<?php
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}
include "connect.php";

$sql = "SELECT * FROM services ORDER BY id ASC";
$stmt = $conn->prepare($sql);
$stmt->execute();

$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($services);
