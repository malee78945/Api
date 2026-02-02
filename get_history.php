<?php
// 1. ตั้งค่า Header เพื่อให้ Vue.js (Axios) เข้าถึงไฟล์นี้ได้
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

// 2. ข้อมูลการเชื่อมต่อฐานข้อมูล (ปรับให้ตรงกับเครื่องของคุณ)
$servername = "localhost";
$username = "root";      // ปกติ XAMPP คือ root
$password = "";          // ปกติ XAMPP คือค่าว่าง
$dbname = "your_database_name"; // ใส่ชื่อฐานข้อมูลของคุณที่นี่

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);

// เช็กการเชื่อมต่อ
if ($conn->connect_error) {
    echo json_encode(["error" => "Connection failed: " . $conn->connect_error]);
    exit;
}

// ตั้งค่าภาษาไทยให้รองรับการดึงข้อมูลจาก DB
$conn->set_charset("utf8");

// 3. คำสั่ง SQL ดึงข้อมูล (ตรวจสอบชื่อตาราง 'bookings' และชื่อ Column ให้ตรงกับใน DB)
// เราจะเรียงจาก ID ล่าสุดขึ้นก่อน เพื่อให้รายการจองใหม่ล่าสุดอยู่บนสุด
$sql = "SELECT service_name, date, time, price FROM bookings ORDER BY id DESC";
$result = $conn->query($sql);

$history = array();

if ($result->num_rows > 0) {
    // วนลูปนำข้อมูลใส่ในตัวแปร Array
    while($row = $result->fetch_assoc()) {
        // ตรวจสอบว่าชื่อ Column ใน $row ตรงกับที่เรียกในหน้า Vue (item.service_name เป็นต้น)
        $history[] = $row;
    }
}

// 4. ส่งข้อมูลกลับไปให้ Vue ในรูปแบบ JSON
echo json_encode($history);

$conn->close();
?>