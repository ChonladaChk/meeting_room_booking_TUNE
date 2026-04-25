<?php
session_start();

// ตรวจสอบว่าได้ล็อกอินแล้วหรือยัง (เช็ค Session) 
// การเช็ค Session ทุกครั้งที่มีการส่งข้อมูลแบบ POST สำคัญมาก เป็นการป้องกันระบบจากคนนอก
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    die("Access Denied: You do not have permission to perform this action.");
}

require_once '../server/connectDB.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'delete') {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        
        if ($id > 0) {
            $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                header('Location: admin_dashboard.php?msg=deleted');
                exit;
            } else {
                echo "Error deleting record: " . $conn->error;
            }
            $stmt->close();
        }
    }

    if ($action === 'update') {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $room_id = isset($_POST['room_id']) ? intval($_POST['room_id']) : 0;
        $date = isset($_POST['date']) ? $_POST['date'] : '';
        $start_time = isset($_POST['start_time']) ? $_POST['start_time'] : '';
        $end_time = isset($_POST['end_time']) ? $_POST['end_time'] : '';
        $purpose = isset($_POST['purpose']) ? trim($_POST['purpose']) : '';
        $booked_by = isset($_POST['booked_by']) ? trim($_POST['booked_by']) : '';
        $people = isset($_POST['people']) ? intval($_POST['people']) : 0;
        $tel = isset($_POST['tel']) ? trim($_POST['tel']) : '';
        $status = isset($_POST['status']) ? $_POST['status'] : 'confirmed';

        if ($id > 0 && $room_id > 0 && !empty($date) && !empty($start_time) && !empty($end_time) && !empty($booked_by)) {
            $stmt = $conn->prepare("UPDATE bookings SET room_id=?, booking_date=?, start_time=?, end_time=?, purpose=?, booked_by=?, people=?, tel=?, status=? WHERE id=?");
            $stmt->bind_param("isssssissi", $room_id, $date, $start_time, $end_time, $purpose, $booked_by, $people, $tel, $status, $id);
            
            if ($stmt->execute()) {
                header('Location: admin_dashboard.php?msg=updated');
                exit;
            } else {
                echo "Error updating record: " . $conn->error;
            }
            $stmt->close();
        }
    }
}

// ถ้าไม่ได้เข้าเงื่อนไขด้านบน ให้เด้งกลับหน้า Dashboard
header('Location: admin_dashboard.php');
exit;
?>
