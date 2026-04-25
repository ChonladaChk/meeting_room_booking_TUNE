<?php
// ============================================
// getBookings.php - ดึงข้อมูลการจองตามห้อง + วันที่
// ============================================
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once 'connectDB.php';

// รับค่า POST
$room_id = isset($_POST['room_id']) ? intval($_POST['room_id']) : 0;
$date = isset($_POST['date']) ? $_POST['date'] : '';

// Validate
if ($room_id <= 0 || empty($date)) {
    echo json_encode([
        'success' => false,
        'message' => 'กรุณาระบุ room_id และ date',
        'bookings' => []
    ]);
    exit;
}

// Validate date format (YYYY-MM-DD)
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    echo json_encode([
        'success' => false,
        'message' => 'รูปแบบวันที่ไม่ถูกต้อง (ใช้ YYYY-MM-DD)',
        'bookings' => []
    ]);
    exit;
}

// Query bookings
$stmt = $conn->prepare("
    SELECT 
        b.id,
        b.room_id,
        r.name AS room_name,
        b.booking_date,
        TIME_FORMAT(b.start_time, '%H:%i') AS start_time_str,
        TIME_FORMAT(b.end_time, '%H:%i') AS end_time_str,
        (HOUR(b.start_time) + MINUTE(b.start_time)/60) AS start_hour,
        (HOUR(b.end_time) + MINUTE(b.end_time)/60) AS end_hour,
        b.purpose,
        b.booked_by,
        b.people,
        b.tel,
        b.status
    FROM bookings b
    JOIN rooms r ON b.room_id = r.id
    WHERE b.room_id = ? 
      AND b.booking_date = ?
      AND b.status = 'confirmed'
    ORDER BY b.start_time ASC
");

$stmt->bind_param("is", $room_id, $date);
$stmt->execute();
$result = $stmt->get_result();

$bookings = [];
while ($row = $result->fetch_assoc()) {
    $bookings[] = [
        'id' => (int)$row['id'],
        'room_id' => (int)$row['room_id'],
        'room_name' => $row['room_name'],
        'booking_date' => $row['booking_date'],
        'start_time' => $row['start_time_str'],
        'end_time' => $row['end_time_str'],
        'start_hour' => (float)$row['start_hour'],
        'end_hour' => (float)$row['end_hour'],
        'time_string' => $row['start_time_str'] . ' - ' . $row['end_time_str'],
        'purpose' => $row['purpose'],
        'booked_by' => $row['booked_by'],
        'people' => (int)$row['people'],
        'tel' => $row['tel'],
        'status' => $row['status']
    ];
}

$stmt->close();
$conn->close();

echo json_encode([
    'success' => true,
    'bookings' => $bookings,
    'count' => count($bookings)
]);
