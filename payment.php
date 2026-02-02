<?php
// 1. อนุญาตให้ Vue (Port 3000) เข้าถึงไฟล์นี้ได้ (แก้ปัญหา CORS)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// 2. จัดการคำขอประเภท OPTIONS (Preflight)
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit;
}

// 3. เชื่อมต่อฐานข้อมูล (เลียนแบบไฟล์ที่มีอยู่ของคุณ)
require 'connect.php'; //

// 4. รับข้อมูลที่ส่งมาจาก Vue
$data = json_decode(file_get_contents("php://input"), true); //

if($data) {
    // แก้ไขคำสั่ง SQL ให้ตรงกับตารางที่คุณมี (เช่น ตาราง bookings)
    $sql = "INSERT INTO bookings (service_id, payment_method, amount, booking_date, booking_time) 
            VALUES (?, ?, ?, ?, ?)"; //
    
    $stmt = $conn->prepare($sql);
    $result = $stmt->execute([
        $data['service_id'],
        $data['payment_method'],
        $data['amount'],
        $data['date'],
        $data['time']
    ]);

    if($result) {
        echo json_encode(['status' => 'success']); //
    } else {
        echo json_encode(['status' => 'error', 'message' => 'บันทึกข้อมูลไม่สำเร็จ']);
    }
}
?>