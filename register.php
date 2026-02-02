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

// รับข้อมูลจาก Nuxt
$data = json_decode(file_get_contents("php://input"), true);

$name = $data['name'] ?? '';
$phone = $data['phone'] ?? '';
$password = $data['password'] ?? '';
$role = $data['role'] ?? 'customer';

// เช็กข้อมูลว่าง
if ($name == '' || $phone == '' || $password == '') {
    echo json_encode([
        "status" => "error",
        "message" => "กรุณากรอกข้อมูลให้ครบ"
    ]);
    exit;
}

// เข้ารหัสรหัสผ่าน
$hashPassword = password_hash($password, PASSWORD_DEFAULT);

// บันทึกข้อมูล
$sql = "INSERT INTO users (name, phone, password, role)
        VALUES (:name, :phone, :password, :role)";

$stmt = $conn->prepare($sql);
$stmt->execute([
    ":name" => $name,
    ":phone" => $phone,
    ":password" => $hashPassword,
    ":role" => $role
]);

echo json_encode([
    "status" => "success",
    "message" => "สมัครสมาชิกสำเร็จ"
]);
