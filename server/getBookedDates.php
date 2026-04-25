<?php
// ============================================
// getBookedDates.php - ดึงวันที่ที่มีการจองของห้องนั้นๆ
// ใช้สำหรับแสดงจุดบนปฏิทิน
// ============================================
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once 'connectDB.php';

// รับค่า POST
$room_id = isset($_POST['room_id']) ? intval($_POST['room_id']) : 0;
$month = isset($_POST['month']) ? intval($_POST['month']) : 0;
$year = isset($_POST['year']) ? intval($_POST['year']) : 0;

// Validate
if ($room_id <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'กรุณาระบุ room_id',
        'dates' => []
    ]);
    exit;
}

// ถ้าไม่ระบุเดือน/ปี ให้ใช้เดือนปัจจุบัน
if ($month <= 0 || $month > 12) $month = (int)date('m');
if ($year <= 0) $year = (int)date('Y');

// Query: ดึงวันที่ที่มีการจอง (ไม่ซ้ำ) ของห้องนั้นในเดือนที่กำหนด
$stmt = $conn->prepare("
    SELECT DISTINCT booking_date
    FROM bookings
    WHERE room_id = ?
      AND MONTH(booking_date) = ?
      AND YEAR(booking_date) = ?
      AND status = 'confirmed'
    ORDER BY booking_date ASC
");

$stmt->bind_param("iii", $room_id, $month, $year);
$stmt->execute();
$result = $stmt->get_result();

$dates = [];
while ($row = $result->fetch_assoc()) {
    $dates[] = $row['booking_date'];
}

$stmt->close();
$conn->close();

echo json_encode([
    'success' => true,
    'dates' => $dates,
    'count' => count($dates)
]);
