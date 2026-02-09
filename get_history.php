<?php
// ==========================
// 🔥 CORS SETTINGS
// ==========================
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// 🔥 รองรับ Preflight Request (สำคัญมาก)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// ==========================
// 🔌 DATABASE CONNECTION
// ==========================
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname = "projcetlee-system-main";

$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    echo json_encode([
        "status" => "error",
        "message" => "Connection failed: " . $conn->connect_error
    ]);
    exit();
}

// ตั้งค่า charset รองรับภาษาไทย
$conn->set_charset("utf8");

// ==========================
// 📥 FETCH DATA
// ==========================
$sql = "SELECT 
            b.id,
            s.name AS service_name,
            b.booking_date,
            b.booking_time,
            b.price,
            b.status
        FROM bookings b
        JOIN services s ON b.service_id = s.id
        ORDER BY b.id DESC";


$result = $conn->query($sql);

$history = array();

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $history[] = $row;
    }
}

// ==========================
// 📤 RETURN JSON
// ==========================
echo json_encode($history);

$conn->close();
?>
