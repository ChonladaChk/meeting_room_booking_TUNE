<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'connectDB.php';

$room_id = isset($_POST['room_id']) ? intval($_POST['room_id']) : 0;
$date = isset($_POST['date']) ? $_POST['date'] : '';
$start_time = isset($_POST['start_time']) ? $_POST['start_time'] : '';
$end_time = isset($_POST['end_time']) ? $_POST['end_time'] : '';
$purpose = isset($_POST['purpose']) ? trim($_POST['purpose']) : '';
$booked_by = isset($_POST['booked_by']) ? trim($_POST['booked_by']) : '';
$people = isset($_POST['people']) ? intval($_POST['people']) : 0;
$tel = isset($_POST['tel']) ? trim($_POST['tel']) : '';

// Validate (protected null or empty values) 
if ($room_id <= 0 || empty($date) || empty($start_time) || empty($end_time) || empty($booked_by) || $people <= 0) {
    echo json_encode(['success' => false, 'message' => 'กรุณากรอกข้อมูลให้ครบถ้วน']);
    exit;
}

// Check time conflict
$stmt = $conn->prepare("
    SELECT COUNT(*) as cnt FROM bookings 
    WHERE room_id = ? AND booking_date = ? AND status = 'confirmed'
    AND ((start_time < ? AND end_time > ?) OR (start_time < ? AND end_time > ?) OR (start_time >= ? AND end_time <= ?))
");
$stmt->bind_param("isssssss", $room_id, $date, $end_time, $start_time, $end_time, $start_time, $start_time, $end_time);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();
if ($result['cnt'] > 0) {
    echo json_encode(['success' => false, 'message' => 'ช่วงเวลานี้ถูกจองแล้ว']);
    exit;
}
$stmt->close();

// Insert
$stmt = $conn->prepare("INSERT INTO bookings (room_id, booking_date, start_time, end_time, purpose, booked_by, people, tel, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'confirmed')");
$stmt->bind_param("isssssis", $room_id, $date, $start_time, $end_time, $purpose, $booked_by, $people, $tel);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'จองห้องประชุมสำเร็จ', 'id' => $stmt->insert_id]);
} else {
    echo json_encode(['success' => false, 'message' => 'เกิดข้อผิดพลาด: ' . $stmt->error]);
}
$stmt->close();
$conn->close();
