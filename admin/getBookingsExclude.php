<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { die(json_encode(['success'=>false])); }

header('Content-Type: application/json; charset=utf-8');
require_once '../server/connectDB.php';

$room_id = intval($_POST['room_id'] ?? 0);
$date = $_POST['date'] ?? '';
$exclude_id = intval($_POST['exclude_id'] ?? 0);

if ($room_id <= 0 || empty($date)) {
    echo json_encode(['success'=>false,'bookings'=>[]]);
    exit;
}

$stmt = $conn->prepare("SELECT b.id, TIME_FORMAT(b.start_time,'%H:%i') AS start_time, TIME_FORMAT(b.end_time,'%H:%i') AS end_time,
    (HOUR(b.start_time)+MINUTE(b.start_time)/60) AS start_hour, (HOUR(b.end_time)+MINUTE(b.end_time)/60) AS end_hour
    FROM bookings b WHERE b.room_id=? AND b.booking_date=? AND b.status='confirmed' AND b.id!=? ORDER BY b.start_time");
$stmt->bind_param("isi", $room_id, $date, $exclude_id);
$stmt->execute();
$result = $stmt->get_result();
$bookings = [];
while ($row = $result->fetch_assoc()) {
    $bookings[] = ['start_hour'=>(float)$row['start_hour'],'end_hour'=>(float)$row['end_hour'],'start_time'=>$row['start_time'],'end_time'=>$row['end_time']];
}
$stmt->close();
echo json_encode(['success'=>true,'bookings'=>$bookings]);
