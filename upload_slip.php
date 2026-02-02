<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include 'config.php';

if (!isset($_FILES['slip'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'ไม่พบไฟล์'
    ]);
    exit;
}

$booking_id = $_POST['booking_id'] ?? 0;

$uploadDir = 'uploads/slips/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$filename = time() . '_' . $_FILES['slip']['name'];
$targetPath = $uploadDir . $filename;

if (move_uploaded_file($_FILES['slip']['tmp_name'], $targetPath)) {

    $stmt = $conn->prepare("
        INSERT INTO payments (booking_id, slip_image)
        VALUES (?, ?)
    ");
    $stmt->execute([$booking_id, $filename]);

    echo json_encode([
        'status' => 'success',
        'message' => 'อัปโหลดสลิปสำเร็จ'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'อัปโหลดไฟล์ไม่สำเร็จ'
    ]);
}
