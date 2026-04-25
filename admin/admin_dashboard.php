<?php
session_start();

// ตรวจสอบว่าได้ล็อกอินแล้วหรือยัง (เช็ค Session)
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // ถ้ายังไม่ได้ล็อกอิน ให้เด้งกลับไปหน้าล็อกอิน
    header('Location: admin_login.php');
    exit;
}

// นำเข้าไฟล์เชื่อมต่อฐานข้อมูล
require_once '../server/connectDB.php';

// ดึงข้อมูลการจองทั้งหมดมาแสดง
$sql = "SELECT b.*, r.name as room_name 
        FROM bookings b 
        JOIN rooms r ON b.room_id = r.id 
        ORDER BY b.booking_date DESC, b.start_time DESC";
$result = $conn->query($sql);
$bookings = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจัดการหลังบ้าน (Admin)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Prompt', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-pink-800 text-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <span class="text-2xl">⚙️</span>
                <span class="font-bold text-lg">ระบบจัดการห้องประชุม (Admin)</span>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-sm text-pink-200">เข้าสู่ระบบโดย: <?php echo htmlspecialchars($_SESSION['admin_user']); ?></span>
                <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">ออกจากระบบ</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto p-4 max-w-7xl mt-6">

        <?php if (isset($_GET['msg'])): ?>
            <?php if ($_GET['msg'] === 'deleted'): ?>
                <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm font-medium">✅ ลบข้อมูลการจองเรียบร้อยแล้ว</div>
            <?php elseif ($_GET['msg'] === 'updated'): ?>
                <div class="bg-green-50 border border-green-300 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm font-medium">✅ แก้ไขข้อมูลการจองเรียบร้อยแล้ว</div>
            <?php endif; ?>
        <?php endif; ?>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-5 border-b border-gray-200 flex justify-between items-center bg-gray-50">
                <h2 class="text-xl font-bold text-gray-800">📋 รายการจองทั้งหมด</h2>
                <a href="../index.html" target="_blank" class="text-sm text-pink-600 hover:text-pink-800 font-medium">ดูหน้าเว็บปกติ ↗</a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-gray-600 text-sm border-b">
                            <th class="p-3 font-semibold">ID</th>
                            <th class="p-3 font-semibold">วันที่จอง</th>
                            <th class="p-3 font-semibold">เวลา</th>
                            <th class="p-3 font-semibold">ห้องประชุม</th>
                            <th class="p-3 font-semibold">ผู้จอง (เบอร์โทร)</th>
                            <th class="p-3 font-semibold">วัตถุประสงค์</th>
                            <th class="p-3 font-semibold text-center">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($bookings) > 0): ?>
                            <?php foreach ($bookings as $b): ?>
                            <tr class="border-b hover:bg-gray-50 transition text-sm">
                                <td class="p-3 text-gray-500">#<?php echo $b['id']; ?></td>
                                <td class="p-3 font-medium text-gray-800"><?php echo date('d/m/Y', strtotime($b['booking_date'])); ?></td>
                                <td class="p-3 text-pink-700 font-medium">
                                    <?php echo date('H:i', strtotime($b['start_time'])); ?> - <?php echo date('H:i', strtotime($b['end_time'])); ?>
                                </td>
                                <td class="p-3 text-gray-700"><?php echo htmlspecialchars($b['room_name']); ?></td>
                                <td class="p-3 text-gray-700">
                                    👤 <?php echo htmlspecialchars($b['booked_by']); ?>
                                    <br>📞 <span class="text-xs text-gray-500"><?php echo htmlspecialchars($b['tel']); ?></span>
                                </td>
                                <td class="p-3 text-gray-700"><?php echo htmlspecialchars($b['purpose']); ?></td>
                                <td class="p-3 text-center space-x-1 whitespace-nowrap">
                                    <a href="admin_edit.php?id=<?php echo $b['id']; ?>" 
                                        class="inline-block bg-blue-100 text-blue-700 hover:bg-blue-200 px-3 py-1 rounded-md text-xs font-medium transition">
                                        ✏️ แก้ไข
                                    </a>
                                    <button onclick="deleteBooking(<?php echo $b['id']; ?>)" 
                                        class="bg-red-100 text-red-700 hover:bg-red-200 px-3 py-1 rounded-md text-xs font-medium transition">
                                        🗑️ ลบ
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="p-8 text-center text-gray-500">ยังไม่มีข้อมูลการจองในระบบ</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script>
        function deleteBooking(id) {
            if(confirm('⚠️ คุณแน่ใจหรือไม่ที่จะลบการจอง ID: ' + id + ' ?\nเมื่อลบแล้วจะไม่สามารถกู้คืนได้')) {
                
                // สร้างฟอร์มซ่อนและส่งค่าแบบ POST เพื่อความปลอดภัย
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'admin_action.php';
                
                const actionInput = document.createElement('input');
                actionInput.type = 'hidden';
                actionInput.name = 'action';
                actionInput.value = 'delete';
                form.appendChild(actionInput);
                
                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'id';
                idInput.value = id;
                form.appendChild(idInput);
                
                document.body.appendChild(form);
                form.submit();
            }
        }

        // ป้องกัน BFCache (เบราว์เซอร์จำหน้าเว็บตอนกด Back)
        window.addEventListener("pageshow", function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
</body>
</html>
