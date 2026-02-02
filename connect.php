<?php
header("Content-Type: application/json; charset=UTF-8");

$host = "localhost";
$dbname = "projcetlee-system-main";
$username = "root";
$password = "";

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    // ตั้งค่าให้ PDO โยน error เมื่อมีปัญหา
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => "เชื่อมต่อฐานข้อมูลไม่สำเร็จ",
        "error" => $e->getMessage()
    ]);
    exit;
}
