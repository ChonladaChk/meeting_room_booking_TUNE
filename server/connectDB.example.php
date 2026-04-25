<?php
// ============================================
// Database Connection - Meeting Booking System
// ============================================

$db_host = "localhost";
$db_user = "your_db_username";
$db_pass = "your_db_password";
$db_name = "meeting_room_db";

// สร้าง connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// ตรวจสอบ connection
if ($conn->connect_error) {
    http_response_code(500);
    die(json_encode([
        'success' => false,
        'message' => 'Database connection failed: ' . $conn->connect_error
    ]));
}

// ตั้งค่า charset เป็น utf8mb4 เพื่อรองรับภาษาไทย
$conn->set_charset("utf8mb4");
?>
