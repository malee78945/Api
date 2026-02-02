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

// รับข้อมูลจาก frontend
$data = json_decode(file_get_contents("php://input"), true);

$phone = $data['phone'] ?? '';
$password = $data['password'] ?? '';

// ตรวจสอบข้อมูล
if ($phone == '' || $password == '') {
    echo json_encode([
        "status" => "error",
        "message" => "กรุณากรอกเบอร์โทรและรหัสผ่าน"
    ]);
    exit;
}

// ค้นหาผู้ใช้จากเบอร์โทร
$sql = "SELECT id, name, phone, password, role
        FROM users
        WHERE phone = :phone
        LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->execute([
    ":phone" => $phone
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

// ไม่พบผู้ใช้
if (!$user) {
    echo json_encode([
        "status" => "error",
        "message" => "ไม่พบบัญชีผู้ใช้งาน"
    ]);
    exit;
}

// ตรวจสอบรหัสผ่าน
if (!password_verify($password, $user['password'])) {
    echo json_encode([
        "status" => "error",
        "message" => "รหัสผ่านไม่ถูกต้อง"
    ]);
    exit;
}

// Login สำเร็จ
echo json_encode([
    "status" => "success",
    "message" => "เข้าสู่ระบบสำเร็จ",
    "user" => [
        "id" => $user['id'],
        "name" => $user['name'],
        "phone" => $user['phone'],
        "role" => $user['role']
    ]
]);
