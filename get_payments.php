<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include 'connect.php';

$stmt = $conn->prepare("
  SELECT * FROM payments
  ORDER BY created_at DESC
");
$stmt->execute();

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
