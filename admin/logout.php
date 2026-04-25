<?php
session_start();
// ล้างข้อมูล Session ทั้งหมด
$_SESSION = array();
session_destroy();

// เด้งกลับไปหน้าล็อกอิน
header('Location: admin_login.php');
exit;
?>
